<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Tutora' }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.svg') }}">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        @keyframes riseUp {
            from { opacity: 0; transform: translateY(20px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .login-card {
            animation: riseUp .55s ease both;
        }

        .login-loader {
            display: none;
        }

        .is-submitting .login-text {
            display: none;
        }

        .is-submitting .login-loader {
            display: inline-block;
        }
    </style>
</head>

<body class="min-h-screen overflow-hidden bg-slate-900 text-slate-900">
    <main class="relative flex min-h-screen items-center justify-center px-4 py-8">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(37,99,235,.18),transparent_32%),radial-gradient(circle_at_bottom_right,rgba(59,130,246,.14),transparent_30%)]"></div>

        <div class="relative z-10 flex w-full max-w-[440px] flex-col items-center gap-5">
            <div class="flex items-center justify-center gap-3">
                <img src="{{ asset('images/logo.svg') }}" alt="Tutora"
                    class="h-26 w-26 object-contain">

                <div class="text-3xl font-extrabold tracking-tight text-white">
                    Tutor<span class="text-[#ffa8c5]">a</span>
                </div>
            </div>

            <form method="POST" action="{{ route('loginAction') }}"
                  class="login-card w-full rounded-[26px] border border-white/20 bg-[#f3f4f6] p-8 shadow-[0_30px_70px_rgba(0,0,0,.38)]"
                  id="loginForm">
                @csrf

                <div class="mb-6 text-center">
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Welcome back</h1>
                    <p class="mt-1 text-sm font-medium text-slate-500">Sign in to continue to Tutora.</p>
                </div>

                <div class="mb-4">
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Username"
                        required
                        autocomplete="username"
                        autofocus
                        class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-300 focus:ring-4 focus:ring-blue-200/20"
                    >

                    @error('username')
                        <x-field-error :message="$message" />
                    @enderror
                </div>

                <div class="mb-5">

                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Password"
                            required
                            autocomplete="current-password"
                            class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 pr-12 text-sm font-semibold text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-300 focus:ring-4 focus:ring-blue-200/20"
                        >

                        <button type="button" id="togglePassword"
                                class="absolute right-2 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                                aria-label="Show password">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                            </svg>
                        </button>
                    </div>

                    @error('password')
                        <x-field-error :message="$message" />
                    @enderror
                </div>

                <button type="submit" id="loginSubmitBtn"
                        class="flex h-12 w-full items-center justify-center rounded-2xl bg-blue-600 text-sm font-extrabold uppercase tracking-wide text-white shadow-[0_12px_28px_rgba(37,99,235,.32)] transition hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-[0_16px_34px_rgba(37,99,235,.42)]">
                    <span class="login-text">Sign In</span>
                    <span class="login-loader h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span>
                </button>

                @if (session('error'))
                    <div class="mt-4 w-full flex justify-center">
                        <x-flash-alert class="inline-flex text-center" variant="danger" :message="session('error')" />
                    </div>
                @endif

                <p class="mt-5 text-center text-xs font-semibold text-slate-500">
                    Having trouble? Contact your department office.
                </p>
            </form>
        </div>
    </main>

    <footer class="fixed bottom-0 left-0 right-0 z-10 py-4 text-center text-[11px] font-medium text-white/25">
        © {{ date('Y') }} Tutora · NDU University Platform
    </footer>
    <x-confirm-modal />
    <x-toast />

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordField = document.querySelector('#password');
        const loginForm = document.querySelector('#loginForm');
        const loginSubmitBtn = document.querySelector('#loginSubmitBtn');

        if (togglePassword && passwordField) {
            togglePassword.addEventListener('click', function () {
                const isPassword = passwordField.getAttribute('type') === 'password';
                passwordField.setAttribute('type', isPassword ? 'text' : 'password');
                togglePassword.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        }

        if (loginForm && loginSubmitBtn) {
            loginForm.addEventListener('submit', function () {
                loginSubmitBtn.classList.add('is-submitting');
                loginSubmitBtn.setAttribute('disabled', 'disabled');
            });
        }
    </script>
</body>
</html>