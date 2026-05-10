@once('user-avatar-round-styles')
    <style>
        .user-avatar-round {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 999px;
            background: #ffffff;
            color: #2563eb;
            font-weight: 900;
            letter-spacing: -0.03em;
            line-height: 1;
        }

        .user-avatar-round:has(> img) {
            line-height: 0;
            background: #f3f4f6;
        }

        .user-avatar-round > img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
    </style>
@endonce

@php
    use App\Models\User;

    $avatarPhotoUrl = $user instanceof User
        ? $user->profile_photo_url
        : ($user->profile_photo_url ?? null);

    if ($user instanceof User) {
        $avatarInitials = $user->profile_initials;
    } else {
        $first = mb_substr(trim((string) ($user->name ?? '')) ?: 'U', 0, 1);

        $lastSource = trim((string) ($user->last_name ?? '')) !== ''
            ? $user->last_name
            : ($user->father_name ?? '');

        $last = mb_substr(trim((string) $lastSource) ?: ' ', 0, 1);

        $avatarInitials = mb_strtoupper($first . $last);
    }
@endphp

@if ($avatarPhotoUrl)
    <img src="{{ $avatarPhotoUrl }}" alt="{{ $avatarInitials }}">
@else
    {{ $avatarInitials }}
@endif