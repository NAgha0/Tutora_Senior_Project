@extends('layouts.app')

@section('title', 'Messages')

@section('content')
@php
    $isStudent = ($messagingRole ?? 'student') === 'student';
@endphp

<style>
    .tu-messages-shell { height: 100dvh; background: #f3f4f6; overflow: hidden; }
    .tu-messages-main { --ink: #0f172a; height: 100dvh; display: flex; flex-direction: column; min-height: 0; overflow: hidden; }
    .tu-btn-soft-logout-blue { background: #2563eb; color: #ffffff; border: 1px solid #1d4ed8; }
    .tu-btn-soft-logout-blue:hover { background: #1d4ed8; color: #fff; box-shadow: 0 8px 18px -12px rgba(30,58,138,.45); }
    .tu-inbox-shell { display: grid; grid-template-columns: 340px minmax(0, 1fr); gap: 14px; flex: 1; min-height: 0; overflow: hidden; }
    .tu-panel { background: #fff; border: 1px solid #dbeafe; border-radius: 22px; box-shadow: 0 14px 32px -28px rgba(15,23,42,.4); }
    .tu-convo-list { flex: 1; min-height: 0; }
    .tu-convo-row { display: block; border: 1px solid #f3f4f6; border-radius: 16px; padding: 11px 12px; transition: all .2s ease; }
    .tu-convo-row:hover { border-color: #93c5fd; background: #f3f4f6; transform: translateY(-1px); }
    .tu-convo-row.active { background: #dbeafe; border-color: #60a5fa; box-shadow: 0 1px 2px rgba(15,23,42,.08); }
    .tu-thread { display: flex; flex-direction: column; min-height: 0; height: 100%; }
    .tu-thread-body { flex: 1; min-height: 0; overflow-y: auto; padding: 14px; background: linear-gradient(180deg, #f3f4f6 0%, #f3f4f6 100%); border-top: 1px solid #f3f4f6; border-bottom: 1px solid #f3f4f6; }
    .tu-msg-row { display: flex; margin-bottom: 10px; }
    .tu-msg-row.mine { justify-content: flex-end; }
    .tu-msg-bubble { max-width: min(72%, 620px); border-radius: 16px; padding: 9px 11px; border: 1px solid #cbd5e1; background: #f1f5f9; box-shadow: 0 8px 20px -18px rgba(15,23,42,.45); transition: all .2s ease; }
    .tu-msg-row.mine .tu-msg-bubble { background: #2563eb; border-color: #2563eb; color: #fff; }
    .tu-msg-row.system .tu-msg-bubble { background: #fef3c7; border-color: #fcd34d; color: #78350f; }
    .tu-msg-row.system-danger .tu-msg-bubble { background: #ffe4e6; border-color: #fda4af; color: #881337; }
    .tu-msg-time { font-size: 11px; color: #64748b; text-align: right; margin-top: 5px; }
    .tu-msg-row.mine .tu-msg-time { color: rgba(255,255,255,.8); }
    .tu-msg-row.system .tu-msg-time { color: #92400e; }
    .tu-msg-row.system-danger .tu-msg-time { color: #9f1239; }
    .tu-cancel-actions { margin-top: 8px; display: flex; flex-wrap: wrap; gap: 14px; align-items: center; }
    .tu-cancel-actions form { display: inline; margin: 0; padding: 0; }
    .tu-cancel-link {
        background: none;
        border: none;
        padding: 0;
        margin: 0;
        font: inherit;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }
    .tu-cancel-link--accept { color: #059669; }
    .tu-cancel-link--accept:hover { color: #047857; text-decoration: underline; text-underline-offset: 3px; }
    .tu-cancel-link--reject { color: #dc2626; }
    .tu-cancel-link--reject:hover { color: #b91c1c; text-decoration: underline; text-underline-offset: 3px; }
    .tu-cancel-status { font-size: 11px; font-weight: 700; margin-top: 6px; }
    .tu-cancel-title { font-size: 14px; font-weight: 800; letter-spacing: -0.02em; margin: 0 0 6px; line-height: 1.3; }
    .tu-cancel-session-when { font-size: 13px; font-weight: 600; line-height: 1.45; margin: 0 0 2px; opacity: 0.95; }
    .tu-cancel-session-date { display: block; }
    .tu-cancel-session-time { display: block; font-weight: 700; margin-top: 2px; }
    @media (max-width: 1024px) { .tu-inbox-shell { grid-template-columns: 1fr; } .tu-panel:first-child { max-height: 38vh; } }
</style>

<div class="tu-page-shell tu-messages-shell">
    @if($isStudent)
        @include('student.partials.sidebar')
    @else
        @include('tutor.partials.sidebar')
    @endif

    <main class="tu-main-shell tu-messages-main">
        <div class="tu-topbar tu-in tu-d-1 shrink-0">
            <div class="tu-header-group">
                <button id="tu-drawer-open" class="w-11 h-11 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-[var(--color-sidebar-navy)] hover:bg-slate-50 hover:border-slate-300 transition shadow-sm shrink-0" aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="tu-title">Messages</h1>
                    <p class="tu-subtitle">Unified inbox for your conversations</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ url()->previous() }}" class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>
                <a href="{{ route('logout') }}" class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        <section class="tu-inbox-shell min-h-0">
            <aside class="tu-panel p-4 min-h-0 flex flex-col">
                <form method="GET" action="{{ route('messages.index') }}" class="mb-3">
                    <input type="hidden" name="role" value="{{ $isStudent ? 'student' : 'tutor' }}">
                    <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Search by name or course" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-400">
                </form>

                <div class="tu-convo-list space-y-2 pr-1">
                    @forelse($conversations as $conversation)
                        @php
                            $counterparty = $isStudent ? $conversation->tutor : $conversation->student;
                            $name = trim(($counterparty?->name ?? '').' '.($counterparty?->last_name ?? ''));
                            $isActive = $selectedConversation && $selectedConversation->id === $conversation->id;
                        @endphp
                        <a href="{{ route('messages.show', ['conversation' => $conversation, 'q' => $searchQuery ?: null, 'role' => $isStudent ? 'student' : 'tutor']) }}" class="tu-convo-row {{ $isActive ? 'active' : '' }}">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm font-extrabold text-slate-900 truncate">{{ $name ?: 'User' }}</p>
                                <p class="text-[11px] text-slate-500 whitespace-nowrap">{{ optional($conversation->last_message_at)->format('M d, h:i A') }}</p>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5 truncate">
                                {{ $conversation->course ? ($conversation->course->code.' · '.$conversation->course->title) : 'General thread' }}
                            </p>
                            <div class="mt-1.5 flex items-center justify-between gap-2">
                                <p class="text-xs text-slate-600 truncate">{{ $conversation->latestMessage?->body ?? 'No messages yet' }}</p>
                                @if($conversation->unread_count > 0)
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-blue-600 text-white">{{ $conversation->unread_count }}</span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center">
                            <p class="text-sm font-semibold text-slate-700">No conversations yet</p>
                            <p class="text-xs text-slate-500 mt-1">Your inbox will appear here once messages are exchanged.</p>
                        </div>
                    @endforelse
                </div>
            </aside>

            <section class="tu-panel tu-thread min-h-0">
                @if($selectedConversation)
                    @php
                        $counterparty = $isStudent ? $selectedConversation->tutor : $selectedConversation->student;
                        $counterpartyName = trim(($counterparty?->name ?? '').' '.($counterparty?->last_name ?? ''));
                    @endphp
                    <header class="px-4 py-3">
                        <p class="text-base font-extrabold text-slate-900">{{ $counterpartyName ?: 'User' }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $selectedConversation->course ? ($selectedConversation->course->code.' · '.$selectedConversation->course->title) : 'General thread' }}
                        </p>
                    </header>

                    <div class="tu-thread-body flex-1 min-h-0 overflow-y-auto" id="tu-thread-body">
                        @forelse($messages as $message)
                            @php
                                $mine = (int) $message->sender_user_id === (int) auth()->id();
                                $messageType = (string) ($message->message_type ?? '');
                                $cancellationStatus = (string) ($message->cancellation_status ?? '');
                                $isSystemMessage = $messageType === \App\Models\Message::TYPE_SESSION_CANCELLATION;
                                $isDangerSystemMessage = $isSystemMessage && in_array($cancellationStatus, [\App\Models\Message::CANCELLATION_DISMISSED, 'rejected', 'cancelled', 'error'], true);
                                $canRespondCancellation = $isSystemMessage
                                    && $cancellationStatus === \App\Models\Message::CANCELLATION_PENDING
                                    && (int) auth()->id() !== (int) ($message->cancellation_requested_by_user_id ?? 0);
                                $sessionStillScheduled = $message->tutoringSession
                                    && $message->tutoringSession->status === \App\Models\TutoringSession::STATUS_SCHEDULED;
                                $calTz = config('app.timezone');
                                $cancelSess = $message->tutoringSession;
                            @endphp
                            <div class="tu-msg-row {{ $mine ? 'mine' : '' }} {{ $isSystemMessage ? 'system' : '' }} {{ $isDangerSystemMessage ? 'system-danger' : '' }}">
                                <div class="tu-msg-bubble">
                                    @if ($isSystemMessage)
                                        <p class="tu-cancel-title {{ $isDangerSystemMessage ? 'text-rose-900' : 'text-amber-950' }}">Session Cancellation requested</p>
                                        @if ($cancelSess && $cancelSess->starts_at)
                                            @php
                                                $st = $cancelSess->starts_at->copy()->timezone($calTz);
                                                $en = $cancelSess->ends_at?->copy()->timezone($calTz);
                                            @endphp
                                            <div class="tu-cancel-session-when {{ $isDangerSystemMessage ? 'text-rose-900' : 'text-amber-900' }}">
                                                <span class="tu-cancel-session-date">{{ $st->format('l, M j, Y') }}</span>
                                                <span class="tu-cancel-session-time">
                                                    {{ $st->format('g:i A') }}@if($en) – {{ $en->format('g:i A') }}@endif
                                                </span>
                                            </div>
                                        @else
                                            <p class="text-sm {{ $isDangerSystemMessage ? 'text-rose-900' : 'text-amber-900' }} whitespace-pre-wrap break-words">{{ $message->body }}</p>
                                        @endif
                                    @else
                                        <p class="text-sm {{ $mine ? 'text-white' : 'text-slate-900' }} whitespace-pre-wrap break-words">{{ $message->body }}</p>
                                    @endif
                                    @if ($canRespondCancellation && $sessionStillScheduled)
                                        <div class="tu-cancel-actions">
                                            <form method="POST" action="{{ route('messages.cancellation.accept', $message) }}">
                                                @csrf
                                                <button type="submit" class="tu-cancel-link tu-cancel-link--accept">Accept</button>
                                            </form>
                                            <form method="POST" action="{{ route('messages.cancellation.dismiss', $message) }}">
                                                @csrf
                                                <button type="submit" class="tu-cancel-link tu-cancel-link--reject">Reject</button>
                                            </form>
                                        </div>
                                    @elseif ($isSystemMessage && $cancellationStatus === \App\Models\Message::CANCELLATION_PENDING && ! $canRespondCancellation)
                                        <p class="tu-cancel-status text-yellow-900">Waiting for the other person to respond…</p>
                                    @elseif ($isSystemMessage && $cancellationStatus === \App\Models\Message::CANCELLATION_CONFIRMED)
                                        <p class="tu-cancel-status text-yellow-900">Cancellation accepted — session cancelled.</p>
                                    @elseif ($isSystemMessage && $cancellationStatus === \App\Models\Message::CANCELLATION_DISMISSED)
                                        <p class="tu-cancel-status {{ $isDangerSystemMessage ? 'text-rose-900' : 'text-yellow-900' }}">Cancellation rejected — session stays scheduled.</p>
                                    @endif
                                    <p class="tu-msg-time">{{ $message->created_at->format('M d, Y · h:i A') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="h-full flex items-center justify-center">
                                <div class="text-center">
                                    <p class="text-sm font-semibold text-slate-700">No messages yet</p>
                                    <p class="text-xs text-slate-500 mt-1">Start the conversation below.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <form id="tu-message-compose-form" method="POST" action="{{ route('messages.store', $selectedConversation) }}" class="p-3 shrink-0">
                        @csrf
                        <input type="hidden" name="q" value="{{ $searchQuery }}">
                        <input type="hidden" name="role" value="{{ $isStudent ? 'student' : 'tutor' }}">
                        <div class="flex items-end gap-2">
                            <textarea name="body" rows="2" required maxlength="5000" placeholder="Type your message..." class="flex-1 rounded-2xl border border-slate-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-400">{{ old('body') }}</textarea>
                            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-blue-600 text-white text-sm font-semibold px-4 py-2 hover:bg-blue-600">Send</button>
                        </div>
                    </form>
                @else
                    <div class="h-full flex items-center justify-center p-8 text-center">
                        <div>
                            <p class="text-sm font-semibold text-slate-700">Select a conversation to start</p>
                            <p class="text-xs text-slate-500 mt-1">Pick one from the list to view and send messages.</p>
                        </div>
                    </div>
                @endif
            </section>
        </section>
    </main>
</div>
@endsection

@section('scripts')
<script>
    const threadBody = document.getElementById('tu-thread-body');
    if (threadBody) {
        threadBody.scrollTop = threadBody.scrollHeight;
    }

    const messageForm = document.getElementById('tu-message-compose-form');
    const messageInput = messageForm ? messageForm.querySelector('textarea[name="body"]') : null;
    if (messageForm && messageInput) {
        messageInput.addEventListener('keydown', function (event) {
            if (event.key !== 'Enter' || event.shiftKey) {
                return;
            }

            event.preventDefault();
            messageForm.requestSubmit();
        });
    }
</script>
@endsection
