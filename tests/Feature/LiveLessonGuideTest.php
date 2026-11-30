<?php

namespace Tests\Feature;

use App\Models\LiveLesson;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * The public Live Lessons guide (/live-lessons-guide): one page of copy for
 * everybody, plus the real start form for a premium host — which is why the
 * CRM card and sidebar point here instead of straight at a new room.
 */
class LiveLessonGuideTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.derslik.url' => 'https://meeting.test',
            'services.derslik.api_key' => 'dk_test_key',
        ]);

        Http::preventStrayRequests();
    }

    private function teacher(string $tier = TeacherProfile::TIER_PREMIUM, string $entity = 'teacher'): User
    {
        $user = User::factory()->create(['role' => 'user', 'locale' => 'en']);
        TeacherProfile::create([
            'user_id' => $user->id,
            'slug' => 'teacher-'.$user->id,
            'tier' => $tier,
            'entity_type' => $entity,
            'status' => TeacherProfile::STATUS_APPROVED,
            'approved_at' => now(),
        ]);

        return $user->fresh();
    }

    private function lessonFor(User $teacher): LiveLesson
    {
        return LiveLesson::create([
            'teacher_id' => $teacher->id,
            'title' => 'Piano lesson',
            'derslik_room_id' => 'room1',
            'teacher_url' => 'https://meeting.test/r/room1?t=TEACHERKEY',
            'student_url' => 'https://meeting.test/r/room1',
            'share_token' => LiveLesson::newShareToken(),
        ]);
    }

    public function test_the_guide_is_public_and_explains_the_feature(): void
    {
        $this->get('/live-lessons-guide')
            ->assertOk()
            ->assertSee('How to Use Live Lessons for Music Education')
            ->assertSee(__('pages.live_lessons_guide.phone_title'))
            ->assertSee(__('pages.live_lessons_guide.faq_title'))
            // 50 hours a month and the top-up pack are both stated
            ->assertSee('50 lesson hours a month')
            ->assertSee('50 extra hours for $5')
            // a visitor without an account is offered the teacher account, not a form
            ->assertSee(__('pages.live_lessons_guide.host_guest_cta'))
            ->assertDontSee('name="title"', false);
    }

    public function test_it_carries_the_faq_and_article_structured_data(): void
    {
        $this->get('/live-lessons-guide')
            ->assertOk()
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"@type":"Article"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_it_is_registered_as_a_localized_public_page(): void
    {
        $this->assertSame(
            'pages.live-lessons-guide',
            config('locales.public_pages')['/live-lessons-guide'] ?? null
        );
        $this->assertSame(
            'live_lessons_guide',
            config('locales.page_sections')['/live-lessons-guide'] ?? null
        );

        // The localized URL runs the same controller, and canonicalises to the
        // English page for as long as the section is English-only.
        $this->get('/tr/live-lessons-guide')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.url('/live-lessons-guide').'">', false);
    }

    public function test_a_premium_teacher_gets_the_start_form(): void
    {
        $this->actingAs($this->teacher())
            ->get('/live-lessons-guide')
            ->assertOk()
            ->assertSee(__('pages.live_lessons_guide.host_ready_title'))
            ->assertSee(route('teacher.live-lessons.store'), false)
            ->assertSee('name="title"', false);
    }

    public function test_a_premium_school_posts_to_its_own_namespace(): void
    {
        $response = $this->actingAs($this->teacher(TeacherProfile::TIER_PREMIUM, 'school'))
            ->get('/live-lessons-guide')
            ->assertOk()
            ->assertSee(route('school.live-lessons.store'), false);

        $this->assertStringNotContainsString(route('teacher.live-lessons.store'), $response->getContent());
    }

    public function test_a_free_teacher_is_sent_to_the_upgrade(): void
    {
        $this->actingAs($this->teacher(TeacherProfile::TIER_BASIC))
            ->get('/live-lessons-guide')
            ->assertOk()
            ->assertSee(__('pages.live_lessons_guide.host_locked_title'))
            ->assertSee(route('checkout.show'), false)
            ->assertDontSee('name="title"', false);
    }

    public function test_a_student_is_told_their_teacher_opens_the_room(): void
    {
        $student = User::factory()->create(['locale' => 'en']);

        $this->actingAs($student)
            ->get('/live-lessons-guide')
            ->assertOk()
            ->assertSee(__('pages.live_lessons_guide.host_student_title'))
            ->assertDontSee('name="title"', false);
    }

    public function test_the_guide_hides_the_start_form_when_derslik_is_not_configured(): void
    {
        config(['services.derslik.api_key' => '']);

        $this->actingAs($this->teacher())
            ->get('/live-lessons-guide')
            ->assertOk()
            ->assertSee('How to Use Live Lessons for Music Education')
            ->assertDontSee('name="title"', false);
    }

    public function test_the_dashboard_card_still_starts_the_lesson_directly(): void
    {
        // The guide never stands between a teacher and the room: the card keeps
        // its own start form, and the guide shows up inside the room instead.
        $this->actingAs($this->teacher())
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('action="'.route('teacher.live-lessons.store').'"', false);
    }

    public function test_a_locked_card_links_to_the_guide(): void
    {
        $this->actingAs($this->teacher(TeacherProfile::TIER_BASIC))
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee(url('/live-lessons-guide'), false);
    }

    public function test_the_first_lesson_room_carries_the_whole_guide_and_then_collapses_it(): void
    {
        $teacher = $this->teacher();
        $lesson = $this->lessonFor($teacher);

        // First room: the guide in full, under the lesson.
        $this->actingAs($teacher)
            ->get($lesson->roomUrl())
            ->assertOk()
            ->assertSee(__('pages.live_lessons_guide.phone_title'))
            ->assertSee(__('pages.live_lessons_guide.faq_title'));

        $this->assertNotNull($teacher->fresh()->live_lesson_guide_seen_at);

        // Every room after that: a heading, a paragraph and a link.
        $this->actingAs($teacher->fresh())
            ->get($lesson->roomUrl())
            ->assertOk()
            ->assertSee(__('teacher.live_lessons.guide_heading'))
            ->assertSee(url('/live-lessons-guide'), false)
            ->assertDontSee(__('pages.live_lessons_guide.phone_title'));
    }

    public function test_the_student_side_of_the_room_carries_no_guide(): void
    {
        $lesson = $this->lessonFor($this->teacher());

        $this->get('/live/'.$lesson->share_token)
            ->assertOk()
            ->assertDontSee(__('pages.live_lessons_guide.phone_title'))
            ->assertDontSee(__('teacher.live_lessons.guide_heading'));
    }

    public function test_the_lesson_list_page_carries_the_short_summary(): void
    {
        $this->actingAs($this->teacher())
            ->get(route('teacher.live-lessons.index'))
            ->assertOk()
            ->assertSee(__('teacher.live_lessons.guide_heading'))
            ->assertSee(__('teacher.live_lessons.guide_cta'))
            ->assertSee(url('/live-lessons-guide'), false)
            // the host already pays for it: a summary, not the whole explainer
            ->assertDontSee(__('pages.live_lessons_guide.phone_body'));
    }

    public function test_the_footer_links_to_the_guide(): void
    {
        $this->get('/live-lessons-guide')
            ->assertOk()
            ->assertSee(__('app.footer.live_lessons_guide'));
    }
}
