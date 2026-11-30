<?php

namespace Tests\Feature;

use App\Models\LiveLesson;
use App\Models\TeacherMedia;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * "My Documents & Notes" — the archive's own page. The files it lists are the
 * same TeacherMedia documents the My Content tab shows and assignments attach,
 * so these tests also pin down that nothing here forks that library.
 */
class TeacherDocumentsTest extends TestCase
{
    use RefreshDatabase;

    private const DERSLIK = 'https://meeting.test';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.derslik.url' => self::DERSLIK,
            'services.derslik.api_key' => 'dk_test_key',
            'services.derslik.lesson_hours' => 12,
        ]);
    }

    private function teacher(string $role = 'user'): User
    {
        $user = User::factory()->create(['role' => $role, 'plan' => 'premium', 'locale' => 'en']);
        TeacherProfile::create([
            'user_id' => $user->id,
            'slug' => 'teacher-'.$user->id,
            'tier' => TeacherProfile::TIER_PREMIUM,
            'status' => TeacherProfile::STATUS_APPROVED,
            'approved_at' => now(),
        ]);

        return $user->fresh();
    }

    private function document(User $teacher, string $category, string $name = 'etude.pdf'): TeacherMedia
    {
        Storage::fake('local');
        $path = 'teacher-documents/'.$teacher->teacherProfile->id.'/'.$name;
        Storage::disk('local')->put($path, '%PDF-1.4 fake');

        return $teacher->teacherProfile->media()->create([
            'kind' => TeacherMedia::KIND_DOCUMENT,
            'category' => $category,
            'disk' => 'local',
            'path' => $path,
            'original_name' => $name,
            'mime_type' => 'application/pdf',
            'size' => 1024,
            'title' => 'Czerny Op. 599',
            'visibility' => TeacherMedia::VISIBILITY_PRIVATE,
        ]);
    }

    private function openLesson(User $teacher): LiveLesson
    {
        return LiveLesson::create([
            'teacher_id' => $teacher->id,
            'title' => 'Piano lesson',
            'derslik_room_id' => 'room1',
            'teacher_url' => self::DERSLIK.'/r/room1?t=KEY',
            'student_url' => self::DERSLIK.'/r/room1',
            'share_token' => str_repeat('a', 24),
        ]);
    }

    // ── The page ─────────────────────────────────────────────────────────────

    public function test_the_page_lists_the_teachers_documents(): void
    {
        $teacher = $this->teacher();
        $this->document($teacher, TeacherMedia::CATEGORY_NOTES);

        $this->actingAs($teacher)
            ->get(route('teacher.documents.index'))
            ->assertOk()
            ->assertSee(__('teacher.documents.title'))
            ->assertSee(__('teacher.documents.add_new'))
            ->assertSee('Czerny Op. 599');
    }

    public function test_the_category_filter_narrows_the_list(): void
    {
        $teacher = $this->teacher();
        $this->document($teacher, TeacherMedia::CATEGORY_NOTES, 'sheet.pdf');
        $teacher->teacherProfile->media()->create([
            'kind' => TeacherMedia::KIND_DOCUMENT,
            'category' => TeacherMedia::CATEGORY_MATERIAL,
            'disk' => 'local', 'path' => 'teacher-documents/x/worksheet.pdf',
            'original_name' => 'worksheet.pdf', 'mime_type' => 'application/pdf',
            'size' => 2048, 'title' => 'Rhythm worksheet',
            'visibility' => TeacherMedia::VISIBILITY_PRIVATE,
        ]);

        $this->actingAs($teacher)
            ->get(route('teacher.documents.index', ['category' => TeacherMedia::CATEGORY_MATERIAL]))
            ->assertOk()
            ->assertSee('Rhythm worksheet')
            ->assertDontSee('Czerny Op. 599');
    }

    public function test_a_document_uploaded_here_keeps_its_category(): void
    {
        $teacher = $this->teacher();
        Storage::fake('local');

        $this->actingAs($teacher)
            ->post(route('teacher.media.store'), [
                'kind' => 'document',
                'category' => TeacherMedia::CATEGORY_NOTES,
                'visibility' => TeacherMedia::VISIBILITY_PRIVATE,
                'title' => 'Hanon 1',
                'file' => UploadedFile::fake()->create('hanon.pdf', 20, 'application/pdf'),
            ])
            ->assertSessionHasNoErrors();

        $media = TeacherMedia::firstOrFail();
        $this->assertSame(TeacherMedia::CATEGORY_NOTES, $media->category);
        $this->assertSame(TeacherMedia::KIND_DOCUMENT, $media->kind);
    }

    public function test_a_photo_never_gets_a_category(): void
    {
        $teacher = $this->teacher();
        Storage::fake('local');

        $this->actingAs($teacher)->post(route('teacher.media.store'), [
            'kind' => 'photo',
            'category' => TeacherMedia::CATEGORY_NOTES,
            'file' => UploadedFile::fake()->image('diploma.jpg'),
        ])->assertSessionHasNoErrors();

        $media = TeacherMedia::firstOrFail();
        $this->assertNull($media->category);

        // store() writes photos with public_path(), which Storage::fake cannot
        // intercept — so this one really lands in public/images/teacher/media
        // and has to be swept up, or every run litters the live public folder.
        @unlink(public_path($media->path));
    }

    public function test_the_school_panel_runs_the_same_page(): void
    {
        $school = $this->teacher('school');
        $this->document($school, TeacherMedia::CATEGORY_MATERIAL);

        $this->actingAs($school)
            ->get(route('school.documents.index'))
            ->assertOk()
            ->assertSee('Czerny Op. 599');
    }

    // ── Sending a PDF into a running lesson ──────────────────────────────────

    public function test_sending_a_pdf_uploads_it_to_the_derslik_room(): void
    {
        Http::fake([self::DERSLIK.'/api/v1/rooms/room1/sheets*' => Http::response([
            'id' => 'sheet1', 'name' => 'Czerny Op. 599', 'size' => 1024,
            'createdAt' => now()->toIso8601String(), 'url' => self::DERSLIK.'/s/sheet1.pdf',
        ], 201)]);

        $teacher = $this->teacher();
        $media = $this->document($teacher, TeacherMedia::CATEGORY_NOTES);
        $lesson = $this->openLesson($teacher);

        $this->actingAs($teacher)
            ->post(route('teacher.documents.send-to-lesson', $media), ['live_lesson_id' => $lesson->id])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'sent-to-lesson');

        Http::assertSent(fn (Request $r) => $r->method() === 'POST'
            && str_contains($r->url(), '/rooms/room1/sheets')
            && str_contains($r->url(), 'name=Czerny')
            && $r->header('Content-Type')[0] === 'application/pdf'
            && str_contains($r->body(), '%PDF'));
    }

    public function test_a_non_pdf_is_refused(): void
    {
        Http::preventStrayRequests();

        $teacher = $this->teacher();
        $media = $this->document($teacher, TeacherMedia::CATEGORY_MATERIAL, 'scan.png');
        $media->update(['mime_type' => 'image/png']);
        $lesson = $this->openLesson($teacher);

        $this->actingAs($teacher)
            ->post(route('teacher.documents.send-to-lesson', $media), ['live_lesson_id' => $lesson->id])
            ->assertSessionHasErrors('file');
    }

    public function test_an_ended_lesson_is_refused(): void
    {
        Http::preventStrayRequests();

        $teacher = $this->teacher();
        $media = $this->document($teacher, TeacherMedia::CATEGORY_NOTES);
        $lesson = $this->openLesson($teacher);
        $lesson->update(['ended_at' => now()]);

        $this->actingAs($teacher)
            ->post(route('teacher.documents.send-to-lesson', $media), ['live_lesson_id' => $lesson->id])
            ->assertSessionHasErrors('live_lesson_id');
    }

    public function test_another_teachers_document_cannot_be_sent(): void
    {
        Http::preventStrayRequests();

        $owner = $this->teacher();
        $media = $this->document($owner, TeacherMedia::CATEGORY_NOTES);

        $other = $this->teacher();
        $lesson = $this->openLesson($other);

        $this->actingAs($other)
            ->post(route('teacher.documents.send-to-lesson', $media), ['live_lesson_id' => $lesson->id])
            ->assertNotFound();
    }

    public function test_a_derslik_outage_leaves_the_document_alone(): void
    {
        Http::fake([self::DERSLIK.'/api/v1/rooms/room1/sheets*' => Http::response(null, 503)]);

        $teacher = $this->teacher();
        $media = $this->document($teacher, TeacherMedia::CATEGORY_NOTES);
        $lesson = $this->openLesson($teacher);

        $this->actingAs($teacher)
            ->post(route('teacher.documents.send-to-lesson', $media), ['live_lesson_id' => $lesson->id])
            ->assertSessionHasErrors('live_lesson_id');

        $this->assertDatabaseHas('teacher_media', ['id' => $media->id]);
    }
}
