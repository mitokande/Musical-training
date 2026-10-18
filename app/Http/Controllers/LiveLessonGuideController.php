<?php

namespace App\Http\Controllers;

use App\Models\LiveLesson;
use App\Services\Derslik\DerslikClient;
use App\Services\Derslik\LiveLessonService;
use App\Services\Teacher\TeacherCapabilityService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The public Live Lessons guide (/live-lessons-guide).
 *
 * It is a marketing page first — indexable, localized like the rest of
 * config('locales.public_pages'), reachable without an account — and the
 * teacher's way into a lesson second: a premium host gets the real start form
 * at the top of it, which is why the CRM card and the sidebar point here
 * instead of straight at the room. Everybody else gets the matching call to
 * action (upgrade, sign up, or ask their own teacher).
 *
 * Route names must be resolved through User::crmRouteName(): crm_route() reads
 * the *current* route name to pick its namespace, and on this page that is
 * page.live-lessons-guide, so a school account would be handed teacher.* URLs.
 */
class LiveLessonGuideController extends Controller
{
    public function __construct(
        private TeacherCapabilityService $capabilities,
        private DerslikClient $derslik,
    ) {}

    public function show(Request $request): View
    {
        $user = $request->user();
        $hasTeacherAccount = (bool) $user?->hasTeacherAccount();
        $canHost = $hasTeacherAccount && $this->derslik->configured()
            && $this->capabilities->canHostLiveLessons($user);

        return view('pages.live-lessons-guide', [
            'hasTeacherAccount' => $hasTeacherAccount,
            'canHost' => $canHost,
            'openLessonCount' => $canHost
                ? LiveLesson::open()->where('teacher_id', $user->id)->count()
                : 0,
            'maxOpenLessons' => LiveLessonService::MAX_OPEN_PER_TEACHER,
            'lessonHours' => LiveLesson::lessonHours(),
            // Published allowance, not a metered quota — see config/plans.php.
            'monthlyHours' => (int) config('plans.live_lessons.monthly_hours'),
            'topUpHours' => (int) config('plans.live_lessons.topup_hours'),
            'topUpPrice' => (int) config('plans.live_lessons.topup_price_usd'),
        ]);
    }
}
