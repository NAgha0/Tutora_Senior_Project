@extends('layouts.app')

@section('title', 'Student – Request a session')

@section('content')
@php
    use Illuminate\Support\Str;

    $courseLabel = trim(($course->code ?? '') . (! empty($course->code) && ! empty($course->title) ? ' · ' : '') . ($course->title ?? ''));
    $whyBio = trim((string) ($tutor->bio ?? ''));
@endphp

@once('student-tutor-schedule-mini-profile-css')
    <style>
        /* Mirrors profile card shell when profile.show has not been visited yet this session */
        .schedule-mini-profile.profile-card-tutora {
            position: relative;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            box-shadow:
                0 8px 30px -32px rgba(15, 23, 42, .28),
                inset 0 2px 0 0 rgba(37, 99, 235, .32);
            padding: 20px;
        }

        .schedule-mini-profile.profile-card-tutora .profile-avatar-lg {
            width: 80px;
            height: 80px;
            min-width: 80px;
            border-radius: 999px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            border: 3px solid #f1f5f9;
            box-shadow: 0 8px 24px -18px rgba(37, 99, 235, .35);
            font-size: 1.125rem;
            font-weight: 600;
            color: #3b82f6;
        }

        .schedule-mini-profile.profile-card-tutora .profile-avatar-lg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Single viewport: no page scroll; only the slots list scrolls inside the form card. */
        .student-tutor-schedule.tu-page-shell {
            position: fixed;
            inset: 0;
            z-index: 0;
            display: flex;
            flex-direction: column;
            height: 100dvh;
            max-height: 100dvh;
            overflow: hidden;
            background: #f3f4f6;
        }

        .student-tutor-schedule .tu-main-shell {
            flex: 1 1 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .student-tutor-schedule .tu-header-group {
            background: transparent !important;
        }

        body:has(.student-tutor-schedule) {
            overflow: hidden;
            height: 100dvh;
        }
    </style>
@endonce

<div class="tu-page-shell student-tutor-schedule bg-slate-100">
    @include('student.partials.sidebar')

    <main class="tu-main-shell flex min-h-0 flex-1 flex-col overflow-hidden rounded-2xl bg-slate-100 text-slate-900">
        <div class="tu-topbar tu-in tu-d-1 shrink-0">
            <div class="tu-header-group min-w-0">
                <button id="tu-drawer-open"
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-slate-200 bg-white text-[var(--color-sidebar-navy)] shadow-sm transition hover:border-slate-300 hover:bg-slate-50"
                        type="button"
                        aria-label="Open menu">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="tu-title truncate">Book with {{ $tutor->display_name }}</h1>
                    <p class="tu-subtitle">
                        @if ($courseLabel !== '')
                            {{ $courseLabel }}
                        @else
                            Tutoring session request
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <a href="{{ route('student.courses.tutors', $course) }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2.5 text-xs font-semibold">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft inline-flex items-center gap-1.5 rounded-xl border border-blue-700 bg-blue-600 px-3.5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    <i data-lucide="log-out" class="h-3.5 w-3.5"></i> Logout
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="tu-inline-alerts shrink-0 px-4 pt-4 lg:px-6">
                <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-medium text-blue-900">
                    <ul class="mb-0 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="tu-in tu-d-2 flex min-h-0 flex-1 flex-col gap-6 overflow-y-auto p-4 pb-4 lg:flex-row lg:items-stretch lg:gap-8 lg:overflow-hidden lg:p-6">
            {{-- Mini tutor profile --}}
            <aside class="w-full shrink-0 overflow-y-auto lg:w-[min(100%,380px)] lg:max-h-full lg:max-w-[380px] lg:min-h-0">
                <div class="schedule-mini-profile profile-card-tutora relative z-0 mb-0">
                    @if ($tutor->isTutor())
                        @include('profile.partials.avatar-frame-rings')
                    @endif

                    <div class="relative z-[1] flex flex-col gap-4 sm:flex-row sm:items-start">
                        <div class="profile-avatar-lg {{ $equippedAvatarFrameClass ? e($equippedAvatarFrameClass) : '' }}">
                            @include('profile.partials.avatar-face', ['user' => $tutor])
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-500">
                                Tutor
                            </p>
                            <h2 class="mt-1 text-lg font-semibold tracking-tight text-slate-800">
                                {{ $tutor->display_name }}
                            </h2>
                            <p class="mt-2 text-sm font-medium text-blue-600">
                                Available for {{ $course->code ?? 'this course' }}
                                @if (! empty($course->title))
                                    <span class="font-medium text-slate-600"> — {{ $course->title }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <dl class="relative z-[1] mt-5 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-blue-100/80 bg-blue-50/50 px-3 py-2.5">
                            <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-500">XP</dt>
                            <dd class="text-base font-semibold text-blue-600">{{ number_format($tutorXp) }}</dd>
                        </div>
                        <div class="rounded-2xl border border-slate-200/90 bg-slate-50/90 px-3 py-2.5">
                            <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Level</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $tutorLevel }}</dd>
                        </div>
                        @if ($tutorAverageRating !== null)
                            <div class="rounded-2xl border border-slate-200/90 bg-white px-3 py-2.5">
                                <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Avg. rating</dt>
                                <dd class="text-base font-semibold text-slate-800">{{ number_format($tutorAverageRating, 1) }}<span class="text-sm font-medium text-amber-500"> / 5</span></dd>
                            </div>
                        @endif
                        @if ($tutorReviewCount > 0)
                            <div class="rounded-2xl border border-slate-200/90 bg-white px-3 py-2.5">
                                <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Reviews</dt>
                                <dd class="text-base font-semibold text-slate-800">{{ number_format($tutorReviewCount) }}</dd>
                            </div>
                        @endif
                        <div class="col-span-2 rounded-2xl border border-slate-200/90 bg-white px-3 py-2.5">
                            <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Sessions completed</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ number_format($completedSessionsCount) }}</dd>
                        </div>
                    </dl>

                    <div class="relative z-[1] mt-5 rounded-2xl border border-slate-100 bg-slate-50/90 px-4 py-3">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-500">Why this tutor?</p>
                        @if ($whyBio !== '')
                            <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ Str::limit($whyBio, 280) }}</p>
                        @else
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                                This tutor is approved for this course. Pick a time that fits your schedule and send a short note if you’d like to share context.
                            </p>
                        @endif
                    </div>

                    <div class="relative z-[1] mt-5">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-500">Badges on profile</p>
                        @if ($profileBadges->isNotEmpty())
                            <ul class="mt-3 flex flex-wrap gap-2" aria-label="Tutor badges">
                                @foreach ($profileBadges as $tb)
                                    @php $b = $tb->badge; @endphp
                                    @if ($b)
                                        <li class="inline-flex max-w-full items-center gap-2 rounded-full border border-slate-200/90 bg-white py-1.5 pl-1.5 pr-3 text-xs font-medium text-slate-700 shadow-sm">
                                            <span class="shrink-0">
                                                <x-badge-icon :badge="$b" :locked="false" size="sm" plain />
                                            </span>
                                            <span class="min-w-0 truncate">{{ $b->name }}</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-2 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-3 py-3 text-sm text-slate-500">
                                This tutor has not selected badges to display yet.
                            </p>
                        @endif
                    </div>
                </div>
            </aside>

            {{-- Availability & form --}}
            <section class="flex min-h-0 min-w-0 flex-1 flex-col">
                @if (empty($availableSlots))
                    <div class="rounded-3xl border border-slate-200/90 bg-white p-6 shadow-[0_12px_30px_-18px_rgba(15,23,42,.12)]">
                        <div class="flex flex-col items-center py-10 text-center">
                            <span class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50">
                                <i data-lucide="calendar-x-2" class="h-6 w-6 text-blue-600"></i>
                            </span>
                            <h2 class="text-lg font-bold text-slate-900">No open slots</h2>
                            <p class="mt-2 max-w-md text-sm font-medium text-slate-500">
                                No availability slots are currently set for this tutor. Check back later or contact them through your course workspace if you already work together.
                            </p>
                        </div>
                    </div>
                @else
                    <div class="flex min-h-0 min-w-0 flex-1 flex-col overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-5 shadow-[0_12px_30px_-18px_rgba(15,23,42,.12)] sm:p-6">
                        <form action="{{ route('student.tutoringRequests.store') }}" method="POST" class="flex min-h-0 flex-1 flex-col gap-0">
                            @csrf

                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                            <input type="hidden" name="tutor_user_id" value="{{ $tutor->id }}">

                            <div class="shrink-0 flex flex-col gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
                                <div class="flex min-w-0 flex-1 items-start gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-blue-50">
                                        <i data-lucide="calendar-clock" class="h-5 w-5 text-blue-600"></i>
                                    </span>
                                    <div>
                                        <h2 class="text-lg font-black tracking-tight text-slate-900">Available time slots</h2>
                                        <p class="text-sm font-medium text-slate-500">Pick a time below, then add an optional message.</p>
                                    </div>
                                </div>

                                <div class="flex w-full shrink-0 flex-col items-end sm:ml-auto sm:w-auto sm:text-right">
                                    @if ($teachingMode === 'online_only')
                                        <input type="hidden" name="session_mode" value="online">
                                        <p class="max-w-[260px] text-right text-sm font-semibold text-slate-600">Online only for this tutor on this course.</p>
                                    @elseif ($teachingMode === 'in_person_only')
                                        <input type="hidden" name="session_mode" value="in_person">
                                        <p class="max-w-[260px] text-right text-sm font-semibold text-slate-600">In person only for this tutor on this course.</p>
                                    @else
                                        <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100 p-1 shadow-inner">
                                            <label class="relative">
                                                <input type="radio" name="session_mode" value="online" required
                                                       class="peer sr-only"
                                                       @checked(old('session_mode', 'online') === 'online')>
                                                <span class="block rounded-lg px-4 py-2 text-sm font-bold text-slate-600 transition peer-checked:bg-white peer-checked:text-blue-700 peer-checked:shadow-sm">
                                                    Online
                                                </span>
                                            </label>
                                            <label class="relative">
                                                <input type="radio" name="session_mode" value="in_person"
                                                       class="peer sr-only"
                                                       @checked(old('session_mode') === 'in_person')>
                                                <span class="block rounded-lg px-4 py-2 text-sm font-bold text-slate-600 transition peer-checked:bg-white peer-checked:text-blue-700 peer-checked:shadow-sm">
                                                    In person
                                                </span>
                                            </label>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @php $preferredRequiredAssigned = false; @endphp
                            <div class="tu-scroll min-h-0 flex-1 space-y-5 overflow-y-auto overscroll-y-contain pr-1 pt-5">
                                @foreach ($availableSlots as $dateKey => $slots)
                                    <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                                        <h3 class="mb-3 text-sm font-black text-slate-900">
                                            {{ \Carbon\Carbon::parse($dateKey)->format('l, M j') }}
                                        </h3>
                                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                                            @foreach ($slots as $slot)
                                                @php
                                                    $isPending = ($slot['status'] ?? 'available') === 'pending';
                                                    $slotNeedsRequired = ! $isPending && ! $preferredRequiredAssigned;
                                                    if ($slotNeedsRequired) {
                                                        $preferredRequiredAssigned = true;
                                                    }
                                                @endphp

                                                <label class="{{ $isPending ? 'cursor-not-allowed opacity-70' : 'cursor-pointer' }}">
                                                    <input type="radio"
                                                           name="preferred_time"
                                                           value="{{ $slot['value'] }}"
                                                           class="peer sr-only"
                                                           @if ($isPending) disabled @endif
                                                           @if ($slotNeedsRequired) required @endif
                                                           @checked(old('preferred_time') === $slot['value'])>
                                                    <span class="flex min-h-[2.75rem] flex-col items-center justify-center rounded-xl border border-blue-100 bg-white px-2 py-2 text-center text-xs font-bold text-blue-600 shadow-sm transition peer-checked:border-blue-600 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:shadow-md peer-focus-visible:ring-2 peer-focus-visible:ring-blue-400 peer-disabled:border-slate-200 peer-disabled:bg-slate-100 peer-disabled:text-slate-400 peer-disabled:shadow-none">
                                                        <span>{{ $slot['label'] }}</span>
                                                        @if ($isPending)
                                                            <span class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-400">Pending</span>
                                                        @endif
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="shrink-0 space-y-6 border-t border-slate-100 bg-white pt-6">
                                <div>
                                    <label for="session-message" class="mb-2 block text-[11px] font-extrabold uppercase tracking-[0.08em] text-slate-500">Message <span class="font-semibold normal-case text-slate-400">(optional)</span></label>
                                    <textarea id="session-message"
                                              name="message"
                                              rows="3"
                                              class="w-full rounded-2xl border border-blue-100 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-300 focus:ring-4 focus:ring-blue-500/10"
                                              placeholder="Share topic, chapter, or goals…">{{ old('message') }}</textarea>
                                </div>

                                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                                    <button type="submit"
                                            class="inline-flex min-h-[2.75rem] w-full items-center justify-center gap-2 rounded-full border border-blue-700 bg-blue-600 px-6 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md sm:w-auto">
                                        <span>Request session</span>
                                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </section>
        </div>
    </main>
</div>
@endsection
