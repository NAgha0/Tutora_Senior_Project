@extends('layouts.app')

@section('title', $pageTitle)

@section('content')
@php
    $chatTitle = 'Tutora Chat';

    $nav = [
        ['icon'=>'layout-grid','label'=>'Dashboard','route'=>route('student.dashboard'),'active'=>request()->routeIs('student.dashboard'),'badge'=>null],
        ['icon'=>'search','label'=>'Openings','route'=>route('student.tutorOpenings.index'),'active'=>request()->routeIs('student.tutorOpenings.*'),'badge'=>$data['tutorOpeningsCount'] ?? 0],
        ['icon'=>'book-open','label'=>'Courses','route'=>route('student.courses.index'),'active'=>request()->routeIs('student.courses.*'),'badge'=>null],
        ['icon'=>'folder-open','label'=>'Sessions','route'=>route('student.workspace.courses.index'),'active'=>request()->routeIs('student.workspace.courses.*'),'badge'=>null],
        ['icon'=>'list-checks','label'=>'Requests','route'=>route('student.tutoringRequests.index'),'active'=>request()->routeIs('student.tutoringRequests.*'),'badge'=>$data['myRequestsCount'] ?? 0],
        ['icon'=>'users','label'=>'Tutors','route'=>route('student.workspace.tutors.index'),'active'=>request()->routeIs('student.workspace.tutors.*'),'badge'=>null],
        ['icon'=>'messages-square','label'=>'Messages','route'=>route('messages.index'),'active'=>request()->routeIs('messages.*'),'badge'=>null],
        ['icon'=>'star','label'=>'Evaluations','route'=>route('student.tutor-evaluations.index'),'active'=>request()->routeIs('student.tutor-evaluations.*'),'badge'=>$data['pendingEvaluations'] ?? 0],
        ['icon'=>'sparkles','label'=>'Tutora AI','route'=>route('ai.exams.create', ['ctx' => request()->query('role') === 'tutor' ? 'tutor' : 'student']),'active'=>request()->routeIs('ai.exams.*'),'badge'=>null],
    ];
@endphp

<div class="tu-page-shell student-chat-page">
    <div id="tu-drawer-backdrop" class="tu-sidebar-backdrop"></div>

    <aside id="tu-drawer" class="tu-sidebar">
        <div class="flex items-center justify-between mb-5">
            <a href="{{ route('student.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-14 h-14 rounded-lg flex items-center justify-center">
                    <img src="{{ asset('images/logo.svg') }}" alt="Tutora" class="w-14 h-14">
                </div>
                <span class="text-white font-semibold">Tutora</span>
            </a>

            <button id="tu-drawer-close" type="button"
                    class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition"
                    aria-label="Close menu">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <nav class="flex flex-col gap-1">
            @foreach($nav as $i => $item)
                <a href="{{ $item['route'] }}"
                   class="tu-sidebar-nav tu-in tu-d-{{ $i+1 }} relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ $item['active'] ? 'bg-white/10 text-white' : 'text-slate-400' }}">
                    @if($item['active'])
                        <span class="tu-nav-rail absolute left-0 top-1/2 -translate-y-1/2 h-5 w-1 rounded-r-full tu-bg-blue"></span>
                    @endif
                    <i data-lucide="{{ $item['icon'] }}" class="tu-nav-icon w-4 h-4"></i>
                    <span class="flex-1">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </aside>

    <main class="tu-main-shell">
        <div class="tu-topbar tu-in tu-d-1">
            <div class="tu-header-group">
                <button id="tu-drawer-open"
                        class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0"
                        aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="tu-title">{{ $chatTitle }}</h1>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ $backRoute }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        <div class="tu-chat-wrap">
            <section class="tu-card tu-chat-shell tu-in tu-d-2">
                <div class="tu-chat-head">
                    <div>
                        <h2 class="text-base font-extrabold text-[var(--ink)]">{{ $chatTitle }}</h2>
                        <p class="text-xs font-semibold text-slate-500 mt-1">{{ $subtitle }}</p>
                    </div>

                    <span class="tu-thread-chip">
                        <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                        Student–tutor thread
                    </span>
                </div>

                @if (session('success'))
                    <div class="mt-3 rounded-xl px-4 py-2.5 text-sm font-medium tu-alert-blue">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-3 rounded-xl px-4 py-2.5 text-sm font-medium tu-alert-error">
                        @foreach ($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                <div class="tu-chat-body" id="chatBody">
                    @php
                        $calTz = config('app.timezone');
                        $calendarSessionEditable = $calendarSessionEditable ?? false;
                        $calendarSessionUpdateBase = $calendarSessionUpdateBase ?? '';
                        $calendarModalCounterpartyLabel = $calendarModalCounterpartyLabel ?? 'Tutor';
                    @endphp

                    @forelse ($messages as $message)
                        @if ($message->message_type === \App\Models\Message::TYPE_SESSION_CANCELLATION && $message->tutoringSession)
                            @php
                                $sess = $message->tutoringSession;
                                $pending = $message->cancellation_status === \App\Models\Message::CANCELLATION_PENDING;
                                $isRequester = (int) auth()->id() === (int) $message->cancellation_requested_by_user_id;
                                $canRespond = $pending && !$isRequester;
                                $startsCal = $sess->starts_at->timezone($calTz);
                                $endsCal = $sess->ends_at->timezone($calTz);
                                $modeRaw = (string) ($sess->session_mode ?? '');
                                $modeLabel =
                                    $modeRaw === 'in_person'
                                        ? 'In person'
                                        : ($modeRaw === 'online'
                                            ? 'Online'
                                            : ($modeRaw !== ''
                                                ? $modeRaw
                                                : '—'));
                                $st = $sess->effectiveStatus();
                                $statusLabel = $st !== '' ? str_replace('_', ' ', ucfirst($st)) : '—';
                                $calPartyName = $calendarModalCounterpartyLabel === 'Student'
                                    ? ($sess->student?->name ?? '—')
                                    : ($sess->tutor?->name ?? '—');
                                $descRaw = (string) ($sess->description ?? '');
                                $descAttr = str_replace(["\r\n", "\r", "\n"], '&#10;', e($descRaw));
                            @endphp

                            <div class="chat-cancel-card">
                                <div class="chat-cancel-card-title">Session cancellation</div>
                                <div class="chat-cancel-card-session">
                                    {{ $sess->course?->code ?? '—' }} — {{ $sess->course?->title ?? '—' }}
                                </div>
                                <div class="chat-cancel-card-when">
                                    {{ $startsCal->format('l, M j, Y') }} ·
                                    {{ $startsCal->format('g:i A') }} – {{ $endsCal->format('g:i A') }}
                                </div>

                                <div class="chat-cancel-card-actions">
                                    <button type="button" class="btn btn-sm btn-outline-secondary cal-tg-block"
                                        data-bs-toggle="modal" data-bs-target="#calSessionModal"
                                        data-session-id="{{ $sess->id }}"
                                        data-course-code="{{ e($sess->course->code ?? '') }}"
                                        data-course-title="{{ e($sess->course->title ?? '') }}"
                                        data-counterparty-name="{{ e($calPartyName) }}"
                                        data-session-date="{{ e($startsCal->format('l, M j, Y')) }}"
                                        data-start-time="{{ e($startsCal->format('g:i A')) }}"
                                        data-end-time="{{ e($endsCal->format('g:i A')) }}"
                                        data-session-mode="{{ e($modeLabel) }}"
                                        data-session-mode-raw="{{ e($modeRaw) }}"
                                        data-status="{{ e($statusLabel) }}"
                                        data-meeting-link="{{ e($sess->meeting_link ?? '') }}"
                                        data-description="{{ $descAttr }}"
                                        data-location="{{ e($sess->location ?? '') }}">
                                    </button>

                                    @if ($canRespond)
                                        <form method="POST" action="{{ route('messages.cancellation.accept', $message) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="chat-cancel-action-btn chat-cancel-accept-btn">Accept</button>
                                        </form>

                                        <form method="POST" action="{{ route('messages.cancellation.dismiss', $message) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="chat-cancel-action-btn chat-cancel-dismiss-btn">Dismiss</button>
                                        </form>
                                    @elseif ($pending && $isRequester)
                                        <span class="chat-cancel-wait">Waiting for response…</span>
                                    @else
                                        @if ($message->cancellation_status === \App\Models\Message::CANCELLATION_CONFIRMED)
                                            <span class="chat-cancel-wait">Session cancelled.</span>
                                        @elseif ($message->cancellation_status === \App\Models\Message::CANCELLATION_DISMISSED)
                                            <span class="chat-cancel-wait">Cancellation dismissed.</span>
                                        @endif
                                    @endif
                                </div>

                                <div class="bubble-time mt-2 text-end">
                                    {{ $message->created_at->format('M d, Y · h:i A') }}
                                </div>
                            </div>
                        @else
                            @php
                                $isMine = (int) $message->sender_user_id === (int) auth()->id();
                                $bubbleUser = $isMine ? auth()->user() : $message->sender;
                            @endphp

                            <div class="message-row {{ $isMine ? 'mine' : '' }}">
                                <div class="avatar user-avatar-round">
                                    @if ($bubbleUser)
                                        @include('profile.partials.avatar-face', ['user' => $bubbleUser])
                                    @else
                                        ?
                                    @endif
                                </div>

                                <div class="bubble-wrap">
                                    <div class="bubble {{ $isMine ? 'mine' : 'theirs' }}">
                                        <div class="bubble-name">
                                            {{ $isMine ? 'You' : ($message->sender?->display_name ?? 'User') }}
                                        </div>

                                        <div class="bubble-body">{{ $message->body }}</div>

                                        <div class="bubble-foot">
                                            <div class="bubble-time">
                                                {{ $message->created_at->format('M d, Y · h:i A') }}
                                            </div>

                                            @if ($isMine)
                                                <div class="bubble-check">✓✓</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="empty-chat">
                            <div class="empty-chat-card">
                                <div class="empty-chat-icon">
                                    <i data-lucide="message-square" class="w-6 h-6"></i>
                                </div>
                                <div class="empty-chat-title">No messages yet</div>
                                <p class="empty-chat-text">
                                    Start the conversation here. This is one shared thread for you and your tutor.
                                </p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="tu-chat-foot">
                    <form method="POST" action="{{ $storeRoute }}">
                        @csrf

                        <div class="composer-shell">
                            <div class="composer-label">New message</div>

                            <div class="composer-row">
                                <div>
                                    <textarea name="body" id="body" rows="2"
                                        class="message-input @error('body') is-invalid @enderror"
                                        placeholder="Type your message here..."
                                        required>{{ old('body') }}</textarea>

                                    @error('body')
                                        <div class="text-[12px] font-semibold text-blue-700 mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div>
                                    <button type="submit" class="btn-send">
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                        Send
                                    </button>
                                    <div class="composer-tip">
                                        Mention a course when it helps.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const chatBody = document.getElementById('chatBody');
    if (chatBody) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }
</script>
@endsection
