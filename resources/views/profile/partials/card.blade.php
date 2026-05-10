@php
    $canEdit = $canEdit ?? false;
    $profileBadges = $profileBadges ?? collect();
    $equippedAvatarFrameClass = $equippedAvatarFrameClass ?? null;
@endphp

@if ($user->isTutor())
    @include('profile.partials.avatar-frame-rings')
@endif

@once
    <style>
        .profile-card-tutora {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at top right, rgba(37, 99, 235, .14), transparent 30%),
                linear-gradient(135deg, #ffffff 0%, #f3f4f6 100%);
            border: 1px solid #dbeafe;
            border-radius: 26px;
            box-shadow: 0 24px 55px -42px rgba(15, 23, 42, .55);
            padding: 24px;
        }

        .profile-card-tutora::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            border-top: 4px solid #2563eb;
        }

        .profile-card-tutora .profile-avatar-lg {
            width: 96px;
            height: 96px;
            min-width: 96px;
            border-radius: 999px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            border: 4px solid #ffffff;
            box-shadow: 0 16px 32px -22px rgba(37, 99, 235, .65);
            font-size: 1.45rem;
            font-weight: 900;
            color: #2563eb;
        }

        .profile-card-tutora .profile-avatar-lg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .profile-card-tutora .profile-display-name {
            font-size: 22px;
            font-weight: 900;
            letter-spacing: -0.04em;
            color: #0f172a;
            margin: 0 0 6px;
            line-height: 1.15;
        }

        .profile-card-tutora .profile-role-pill {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            font-size: 11px;
            font-weight: 850;
            color: #1d4ed8;
            background: #ffffff;
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .profile-card-tutora .profile-email {
            font-size: 13px;
            color: #64748b;
            font-weight: 650;
            margin-bottom: 12px;
            word-break: break-word;
        }

        .profile-card-tutora .profile-bio,
        .profile-card-tutora .profile-bio-empty {
            font-size: 13px;
            line-height: 1.65;
            margin: 0;
        }

        .profile-card-tutora .profile-bio {
            color: #0f172a;
            white-space: pre-wrap;
        }

        .profile-card-tutora .profile-bio-empty {
            color: #64748b;
            font-style: italic;
        }

        .profile-card-tutora .profile-optional-note {
            color: #94a3b8;
            font-size: 12px;
            font-weight: 650;
            margin: 6px 0 0;
        }

        .profile-card-tutora .profile-edit-btn {
            min-height: 40px;
            border-radius: 999px;
            padding: 0 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #2563eb;
            border: 1px solid #1d4ed8;
            color: #fff;
            font-size: 12px;
            font-weight: 850;
            text-decoration: none;
            transition: transform .18s ease, box-shadow .22s ease, background-color .22s ease;
        }

        .profile-card-tutora .profile-edit-btn:hover {
            background: #1d4ed8;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 14px 26px -20px rgba(37, 99, 235, .7);
        }

        .profile-card-tutora .profile-awards-slot {
            position: absolute;
            top: 18px;
            right: 18px;
            z-index: 2;
            min-height: 34px;
            padding: 0 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 850;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            background: #ffffff;
            user-select: none;
        }

        .profile-card-tutora .profile-awards-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .18s ease, border-color .18s ease, color .18s ease, transform .18s ease;
        }

        .profile-card-tutora .profile-awards-link:hover {
            background: #dbeafe;
            border-color: #93c5fd;
            color: #1d4ed8;
            transform: translateY(-1px);
        }

        .profile-card-tutora .profile-hed-badge-stack {
            position: absolute;
            top: 18px;
            right: 18px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
            z-index: 2;
        }

        .profile-card-tutora .profile-hed-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            font-size: 1.05rem;
            border-radius: 16px;
            text-decoration: none;
            background: #ffffff;
            border: 1px solid #dbeafe;
            color: #1d4ed8;
            box-shadow: 0 14px 26px -22px rgba(15, 23, 42, .45);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease, background-color .18s ease;
        }

        .profile-card-tutora .profile-hed-badge:hover {
            border-color: #93c5fd;
            background: #ffffff;
            transform: translateY(-1px);
        }

        @media (max-width: 640px) {
            .profile-card-tutora {
                padding: 20px;
            }

            .profile-card-tutora .profile-hed-badge-stack,
            .profile-card-tutora .profile-awards-slot {
                position: static;
                margin-bottom: 14px;
                justify-content: flex-start;
            }

            .profile-card-tutora .profile-avatar-lg {
                width: 86px;
                height: 86px;
                min-width: 86px;
            }
        }
    </style>
@endonce

<div class="profile-card-tutora mb-4">
    @if ($user->isTutor())
        @if ($profileBadges->isNotEmpty())
            <div class="profile-hed-badge-stack" aria-label="Featured achievements">
                @foreach ($profileBadges->take(3) as $tb)
                    @php
                        $b = $tb->badge;
                    @endphp

                    @if ($canEdit)
                        <a href="{{ route('profile.awards') }}"
                           class="profile-hed-badge"
                           title="{{ $b->name }}">
                            <x-badge-icon :badge="$b" :locked="false" size="sm" plain/>
                        </a>
                    @else
                        <span class="profile-hed-badge" title="{{ $b->name }}">
                            <x-badge-icon :badge="$b" :locked="false" size="sm" plain/>
                        </span>
                    @endif
                @endforeach
            </div>
        @elseif ($canEdit)
            <a href="{{ route('profile.awards') }}" class="profile-awards-slot profile-awards-link">
                Awards
            </a>
        @endif
    @endif

    <div class="d-flex flex-column flex-sm-row align-items-start gap-3 pe-sm-5">
        <div class="profile-avatar-lg {{ $equippedAvatarFrameClass ? e($equippedAvatarFrameClass) : '' }}">
            @include('profile.partials.avatar-face', ['user' => $user])
        </div>

        <div class="flex-grow-1 min-w-0">
            <h1 class="profile-display-name">{{ $user->display_name }}</h1>
            <div class="profile-role-pill">{{ $user->profile_role_label }}</div>
            <div class="profile-email">{{ $user->email }}</div>

            @if (trim((string) ($user->bio ?? '')) !== '')
                <p class="profile-bio">{{ $user->bio }}</p>
            @else
                <p class="profile-bio-empty">No bio added yet.</p>

                @if ($canEdit)
                    <p class="profile-optional-note">Optional — you can add one from Edit profile.</p>
                @endif
            @endif

            @if ($canEdit)
                <div class="mt-3">
                    <a href="{{ route('profile.edit') }}" class="profile-edit-btn">
                        Edit profile
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>