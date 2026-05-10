<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\TutorBadge;
use App\Services\BadgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ProfileAwardsController extends Controller
{
    public function __construct(
        private BadgeService $badges,
    ) {}

    public function show()
    {
        $user = Auth::user();
        if (! $user || ! $user->isTutor()) {
            return redirect()
                ->route('profile.show')
                ->with('error', 'Awards are available for tutors only.');
        }

        $catalog = Badge::query()->active()->orderBy('sort_order')->get();

        $earned = TutorBadge::query()
            ->where('user_id', $user->id)
            ->with('badge')
            ->get()
            ->keyBy('badge_id');

        return view('profile.awards', [
            'user' => $user,
            'catalog' => $catalog,
            'earnedByBadgeId' => $earned,
        ]);
    }

    public function toggleFeatured(Request $request, TutorBadge $tutorBadge)
    {
        $user = Auth::user();
        if (! $user || ! $user->isTutor()) {
            abort(403);
        }

        if ((int) $tutorBadge->user_id !== (int) $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'featured' => ['required', 'boolean'],
        ]);

        try {
            $this->badges->setFeatured($tutorBadge, $user, $validated['featured']);
        } catch (ValidationException $e) {
            return redirect()
                ->route('profile.awards')
                ->withErrors($e->errors())
                ->withInput();
        }

        return redirect()
            ->route('profile.awards')
            ->with('success', $validated['featured'] ? 'Badge featured on your profile.' : 'Badge removed from featured.');
    }
}
