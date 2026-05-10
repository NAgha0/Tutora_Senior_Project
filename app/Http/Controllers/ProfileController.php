<?php

namespace App\Http\Controllers;

use App\Models\ProfileFrame;
use App\Models\User;
use App\Services\BadgeService;
use App\Services\ChestService;
use App\Services\GamificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct(
        private GamificationService $gamification,
        private BadgeService $badges,
        private ChestService $chests,
    ) {}

    public function show()
    {
        $user = Auth::user();
        $tutorGamification = null;

        if ($user && $user->isTutor()) {
            $this->gamification->rewardDailyOpen($user);
            $user->load([
                'tutorProfile.equippedProfileFrame',
                'tutorXpLogs' => static fn ($q) => $q->latest()->limit(5),
            ]);

            $profile = $user->tutorProfile;
            if ($profile) {
                $level = $this->gamification->calculateLevelFromXp($profile->xp);
                $spanToNext = $this->gamification->xpRequiredForLevel($level + 1)
                    - $this->gamification->xpRequiredForLevel($level);

                $tutorGamification = [
                    'profile' => $profile,
                    'logs' => $user->tutorXpLogs,
                    'level' => $level,
                    'xp_into' => $this->gamification->xpIntoCurrentLevel($profile->xp),
                    'xp_needed' => $this->gamification->xpNeededForNextLevel($profile->xp),
                    'progress_pct' => $this->gamification->progressPercentage($profile->xp),
                    'span_to_next' => max(1, $spanToNext),
                ];
            }
        }

        $badgePreview = null;
        if ($user && $user->isTutor()) {
            $badgePreview = $this->badges->buildProfilePreview($user);
        }

        $equippedAvatarFrameClass = null;
        $chestReveal = null;
        $tutorCollectibles = null;

        if ($user && $user->isTutor()) {
            $equippedAvatarFrameClass = $user->tutorProfile?->equippedProfileFrame?->avatar_wrapper_class;
            $chestReveal = $this->chests->pullPendingChestReveal((int) $user->id);

            $cardStacks = $user->tutorCollectibleStacks()
                ->with('card')
                ->orderByDesc('quantity')
                ->get();

            $ownedFrames = $user->tutorOwnedProfileFrames()->get();
            $catalogFrames = ProfileFrame::query()->active()->orderBy('sort_order')->get();

            $tutorCollectibles = [
                'cardStacks' => $cardStacks,
                'catalogFrames' => $catalogFrames,
                'ownedFrames' => $ownedFrames,
                'equippedFrameId' => $user->tutorProfile?->equipped_profile_frame_id,
            ];
        }

        return view('profile.show', [
            'user' => $user,
            'tutorGamification' => $tutorGamification,
            'badgePreview' => $badgePreview,
            'equippedAvatarFrameClass' => $equippedAvatarFrameClass,
            'chestReveal' => $chestReveal,
            'tutorCollectibles' => $tutorCollectibles,
        ]);
    }

    public function equipProfileFrame(Request $request)
    {
        $user = Auth::user();
        if (! $user || ! $user->isTutor()) {
            abort(403);
        }

        $validated = $request->validate([
            'profile_frame_id' => ['nullable', 'integer', 'exists:profile_frames,id'],
        ]);

        try {
            $this->chests->equipProfileFrame($user, $validated['profile_frame_id'] ?? null);
        } catch (\InvalidArgumentException $e) {
            return redirect()
                ->route('profile.show')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('profile.show')
            ->with('success', $validated['profile_frame_id'] ? 'Profile frame updated.' : 'Frame cleared.');
    }

    public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'bio' => ['nullable', 'string', 'max:2000'],
            'profile_photo' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('profile_photo')) {
            $this->deleteStoredProfilePhoto($user);
            $user->profile_photo_path = $request->file('profile_photo')->store('avatars', 'public');
        } elseif ($request->boolean('remove_profile_photo')) {
            $this->deleteStoredProfilePhoto($user);
            $user->profile_photo_path = null;
        }

        $bio = isset($validated['bio']) ? trim($validated['bio']) : '';
        $user->bio = $bio !== '' ? $bio : null;

        $user->save();

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profile updated.');
    }

    private function deleteStoredProfilePhoto(User $user): void
    {
        if (! $user->profile_photo_path) {
            return;
        }

        if (Storage::disk('public')->exists($user->profile_photo_path)) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }
    }
}
