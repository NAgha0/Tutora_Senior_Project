@extends('layouts.app')

@section('title', 'My Profile — Tutora')

@section('content')
@php
    $profileDashboardUrl = match (true) {
        $user->isChair() => route('chair.dashboard'),
        $user->isTutor() => route('tutor.dashboard'),
        default => route('student.dashboard'),
    };

    $profileBadges = ($user->isTutor() && ! empty($badgePreview))
        ? collect($badgePreview['items'] ?? [])->take(3)
        : collect();
@endphp

<style>
    html, body { background: #f3f4f6 !important; }

    .profile-page.tu-page-shell {
        min-height: 100vh;
        background: #f3f4f6;
    }

    .profile-page .tu-main-shell {
        --ink: var(--color-sidebar-navy, #0f172a);
        --ink-2: rgba(15, 23, 42, .72);
        --ink-3: rgba(15, 23, 42, .52);
        color: var(--ink);
        background: #f3f4f6;
        border-radius: 16px;
    }

    .profile-page .profile-stack {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .profile-page .profile-alert {
        border-radius: 16px;
        padding: 12px 14px;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .profile-page .profile-alert-success {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .profile-page .profile-alert-error {
        background: #fee2e2;
        color: #9f1239;
        border: 1px solid #fecdd3;
    }

    .tu-btn-soft-logout-blue {
        background: #2563eb;
        color: #ffffff;
        border: 1px solid #1d4ed8;
    }

    .tu-btn-soft-logout-blue:hover {
        background: #1d4ed8;
        color: #fff;
        box-shadow: 0 8px 18px -12px rgba(30, 58, 138, .45);
    }
</style>

<div class="tu-page-shell profile-page">
    <main class="tu-main-shell">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <a href="{{ $profileDashboardUrl }}"
                   class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>

                <div class="min-w-0">
                    <h1 class="tu-title">My Profile</h1>
                    <p class="tu-subtitle">Manage your Tutora profile, badges, and rewards.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ $profileDashboardUrl }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        <div class="profile-stack">
            @if (session('success'))
                <div class="profile-alert profile-alert-success">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="profile-alert profile-alert-error">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if (! empty($chestReveal))
                @include('profile.partials.chest-reveal', ['reveal' => $chestReveal])
            @endif

            @include('profile.partials.card', [
                'user' => $user,
                'canEdit' => true,
                'profileBadges' => $profileBadges,
                'equippedAvatarFrameClass' => $equippedAvatarFrameClass ?? null,
            ])

            @if ($tutorGamification)
                @include('profile.partials.gamification', ['g' => $tutorGamification])
            @endif

            @if ($user->isTutor() && ! empty($tutorCollectibles))
                @include('profile.partials.tutor-collectibles', $tutorCollectibles)
            @endif

            @if ($user->isTutor() && ! empty($badgePreview))
                @include('profile.partials.badge-preview', [
                    'badgePreview' => $badgePreview,
                    'profileBadges' => $profileBadges,
                ])
            @endif
        </div>
    </main>
</div>
@endsection