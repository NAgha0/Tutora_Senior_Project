<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Tutora')</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('styles')
</head>
<body class="h-full bg-bg-main font-sans antialiased text-slate-900">
    @if (!empty($pendingNoShowWarningSession))
        @php
            $pendingNoShowRole = (int) $pendingNoShowWarningSession->no_show_user_id === (int) $pendingNoShowWarningSession->tutor_user_id
                ? 'tutor'
                : 'student';
        @endphp
        <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-900/70 px-4">
            <div class="w-full max-w-xl rounded-xl bg-white p-8 shadow-2xl">
                <h2 class="text-2xl font-bold text-slate-900">Missed Session Warning</h2>
                <p class="mt-4 text-base leading-7 text-slate-700">
                    @if ($pendingNoShowRole === 'tutor')
                        You were marked as absent for this session. A 20 XP penalty has been applied.
                    @else
                        You were marked as absent for this session. Repeated behavior may lead to restrictions.
                    @endif
                </p>
                <form method="POST" action="{{ route('sessions.no-show.warning-seen', ['session' => $pendingNoShowWarningSession->id]) }}" class="mt-8">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700"
                    >
                        I understand
                    </button>
                </form>
            </div>
        </div>
    @endif

    @yield('content')
    <style>
        /* Final shell background override: keep all main page shells neutral gray. */
        body .tu-page-shell,
        body .tu-main-shell,
        body [class*="bg-[#f3f4f6]"],
        body .bg-\[\#f3f4f6\],
        body .min-h-screen.bg-blue-50,
        body .min-h-\[100dvh\].bg-blue-50 {
            background: #f3f4f6 !important;
            background-color: #f3f4f6 !important;
        }
    </style>
    <x-confirm-modal />
    <x-toast />

    @yield('scripts')
</body>
</html>