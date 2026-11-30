<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\LiveLesson;
use App\Models\TeacherMedia;
use App\Models\TeacherStudentRelationship;
use App\Models\User;
use App\Services\Derslik\DerslikClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * "My Documents & Notes" — the teacher's (or school's) own page for the private
 * document archive: sheet music and lesson material in one place.
 *
 * It is the same archive the My Content documents tab shows and the assignment
 * editor attaches from (`TeacherMedia` with kind=document, files under
 * storage/app/teacher-documents/{profileId}); this page is a second, fuller
 * way into it, not a second library. Uploads, student sharing, download and
 * delete all go through TeacherMediaController's existing routes, so there is
 * exactly one place where a file is written, shared or removed.
 *
 * What this page adds on top of the tab: the notes/material split, a card grid,
 * and sending a PDF straight into a running Derslik lesson.
 */
class TeacherDocumentController extends Controller
{
    public function __construct(private DerslikClient $derslik) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $profile = $user->teacherProfile;

        $category = $request->query('category');
        if (! in_array($category, TeacherMedia::CATEGORIES, true)) {
            $category = null;
        }

        $all = $profile
            ? $profile->media()->documents()->with('sharedStudents:id,name,surname')->orderByDesc('created_at')->get()
            : collect();

        return view('teacher.documents.index', [
            'documents' => $category ? $all->where('category', $category)->values() : $all,
            'category' => $category,
            'counts' => [
                'all' => $all->count(),
                TeacherMedia::CATEGORY_NOTES => $all->where('category', TeacherMedia::CATEGORY_NOTES)->count(),
                TeacherMedia::CATEGORY_MATERIAL => $all->where('category', TeacherMedia::CATEGORY_MATERIAL)->count(),
            ],
            'students' => $this->activeStudents($user),
            'hasProfile' => (bool) $profile,
            // Only offered while a lesson is actually running — Derslik has no
            // room to put the sheet in otherwise.
            'openLiveLessons' => $this->derslik->configured()
                ? LiveLesson::open()->where('teacher_id', $user->id)->latest()->get()
                : collect(),
        ]);
    }

    /**
     * Put a PDF on the lesson screen: it lands in the Derslik room's sheet list,
     * where the teacher opens it for everyone and can draw on it.
     */
    public function sendToLesson(Request $request, TeacherMedia $media): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->teacherProfile;

        abort_unless($profile && $media->teacher_profile_id === $profile->id, 404);
        abort_unless($this->derslik->configured(), 404);

        $validated = $request->validate(['live_lesson_id' => ['required', 'integer']]);

        $lesson = LiveLesson::open()->where('teacher_id', $user->id)
            ->whereKey($validated['live_lesson_id'])->first();

        if (! $lesson) {
            return back()->withErrors(['live_lesson_id' => __('teacher.documents.lesson_gone')]);
        }

        if (! $media->isPdf()) {
            return back()->withErrors(['file' => __('teacher.documents.pdf_only')]);
        }

        $pdf = $this->contents($media);
        if ($pdf === null) {
            return back()->withErrors(['file' => __('teacher.documents.file_missing')]);
        }

        try {
            $this->derslik->uploadSheet($lesson->derslik_room_id, $pdf, $media->title ?: $media->original_name);
        } catch (\Throwable $e) {
            // The room, not the archive, is what failed — say so and keep the file.
            Log::warning('Derslik sheet upload failed', ['lesson' => $lesson->id, 'media' => $media->id, 'error' => $e->getMessage()]);

            return back()->withErrors(['live_lesson_id' => __('teacher.documents.send_failed')]);
        }

        return back()->with('status', 'sent-to-lesson');
    }

    /** Raw file bytes, whichever disk the upload landed on. */
    private function contents(TeacherMedia $media): ?string
    {
        if ($media->disk === 'public_dir') {
            $path = public_path($media->path);

            return is_file($path) ? (file_get_contents($path) ?: null) : null;
        }

        return Storage::disk($media->disk)->exists($media->path)
            ? Storage::disk($media->disk)->get($media->path)
            : null;
    }

    /** @return Collection<int, User> */
    private function activeStudents(User $teacher)
    {
        return TeacherStudentRelationship::query()
            ->active()
            ->where('teacher_id', $teacher->id)
            ->with('student:id,name,surname')
            ->get()
            ->map(fn ($rel) => $rel->student)
            ->filter()
            ->values();
    }
}
