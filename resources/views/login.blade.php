<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} | Login</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">

    {{-- Detailed Comment: Bootstrap CSS/JS and project styles are still loaded for standard form, button, alert, and shadow styling --}}
    @vite(['resources/js/app.js', 'resources/css/app.css'])

    {{-- Detailed Comment: Login-only presentation rules keep this page clinical and fixed-blue even when the authenticated app uses a different admin theme or persisted dark mode --}}
    <style>
        /* Detailed Comment: Fixed design tokens for the login screen — Bootstrap 5 primary blue and dark gray body text */
        :root {
            --login-primary: #0d6efd;
            --login-primary-hover: #0b5ed7;
            --login-primary-focus-ring: rgba(13, 110, 253, 0.25);
            --login-body-text: #212529;
            --login-input-border: #ced4da;
        }

        /* Detailed Comment: Use a system sans-serif stack and allow vertical scrolling so small/short viewports can always reach the whole card */
        html,
        body {
            min-height: 100%;
        }

        body.login-page {
            margin: 0;
            min-height: 100vh;
            min-height: 100svh;
            overflow-x: hidden;
            overflow-y: auto;
            background-color: var(--login-primary);
            color: var(--login-body-text);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", "Liberation Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji" !important;
            font-size: 1rem;
            line-height: 1.5;
        }

        /* Detailed Comment: Full-viewport hero shell with a centered, cover-scaled, non-repeating background photo */
        .login-page-shell {
            position: relative;
            isolation: isolate;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            min-height: 100svh;
            padding: 3rem 1rem;
            background-image: url('{{ asset('images/background/hero.jpg') }}');
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        /* Detailed Comment: Semi-transparent primary-blue layer over the hero photo at roughly 25% opacity */
        .login-page-shell::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 0;
            background-color: var(--login-primary);
            opacity: 0.25;
            pointer-events: none;
        }

        /* Detailed Comment: Desktop card is about 25% of the viewport, capped for large displays, with a 2rem radius and soft Bootstrap-style shadow */
        section.login-card.card {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            width: clamp(18rem, 25vw, 28rem);
            max-width: 100%;
            margin: auto;
            padding: 3rem 0;
            border: 0;
            border-radius: 2rem;
            background-color: #ffffff;
            color: var(--login-body-text);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        /* Detailed Comment: Large company logo with a percentage-based ceiling so it never overflows narrower cards */
        .login-logo {
            display: block;
            width: 20rem;
            max-width: calc(100% - 1rem);
            height: auto;
            max-height: 10rem;
            object-fit: contain;
        }

        /* Detailed Comment: Vertical form stack occupies about 75% of the card with consistent 1rem spacing between groups */
        form.login-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            width: 75%;
        }

        /* Detailed Comment: Small bold labels sit directly above standard bordered inputs with no margin between them */
        form.login-form .form-label {
            margin-bottom: 0;
            font-weight: 700;
            color: var(--login-body-text);
        }

        form.login-form .form-control {
            border-color: var(--login-input-border);
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        form.login-form .form-control:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem var(--login-primary-focus-ring);
        }

        /* Detailed Comment: Validation errors stay compact and appear above the username field without adding vertical bulk */
        form.login-form .alert {
            margin-bottom: 0;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
        }

        /* Detailed Comment: Tight action stack keeps the solid blue Login button and small underlined recovery link together */
        .login-actions {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        form.login-form .btn-primary {
            --bs-btn-color: #ffffff;
            --bs-btn-bg: var(--login-primary);
            --bs-btn-border-color: var(--login-primary);
            --bs-btn-hover-color: #ffffff;
            --bs-btn-hover-bg: var(--login-primary-hover);
            --bs-btn-hover-border-color: var(--login-primary-hover);
            --bs-btn-active-color: #ffffff;
            --bs-btn-active-bg: var(--login-primary-hover);
            --bs-btn-active-border-color: var(--login-primary-hover);
            --bs-btn-focus-shadow-rgb: 13, 110, 253;
            font-weight: 700;
        }

        form.login-form .login-recovery.btn-link {
            align-self: flex-start;
            padding: 0;
            color: var(--login-primary) !important;
            font-size: 0.875rem;
            font-weight: 700;
            text-decoration: underline;
        }

        /* Detailed Comment: Fixed white copyright line remains legible at the bottom-right without adding extra page decoration */
        p.login-copyright {
            position: fixed;
            right: 0;
            bottom: 0;
            z-index: 2;
            margin: 0;
            padding: 0 0.75rem 0.5rem 0;
            color: #ffffff;
            font-size: 0.875rem;
        }

        /* Detailed Comment: Keep the login screen white/blue when a user has persisted a dark theme for the authenticated app */
        html[data-bs-theme="dark"] body.login-page {
            background-color: #ffffff !important;
            color: var(--login-body-text) !important;
        }

        html[data-bs-theme="dark"] section.login-card.card {
            border-color: transparent !important;
            background-color: #ffffff !important;
            color: var(--login-body-text) !important;
        }

        html[data-bs-theme="dark"] form.login-form .form-label,
        html[data-bs-theme="dark"] form.login-form .form-control {
            color: var(--login-body-text) !important;
        }

        html[data-bs-theme="dark"] form.login-form .form-control {
            background-color: #ffffff !important;
            border-color: var(--login-input-border) !important;
        }

        html[data-bs-theme="dark"] form.login-form .login-recovery.btn-link {
            color: var(--login-primary) !important;
        }

        html[data-bs-theme="dark"] form.login-form .alert-danger {
            color: #842029 !important;
            background-color: #f8d7da !important;
            border-color: #f5c2c7 !important;
        }

        /* Detailed Comment: Tablet and phone rules replace the fixed desktop dimensions with capped, scrollable, scaled-down presentation */
        @media (max-width: 991.98px) {
            .login-page-shell {
                padding: 2rem 1rem;
            }

            section.login-card.card {
                width: 100%;
                max-width: 26rem;
                padding: 2.5rem 0;
                border-radius: 1.75rem;
            }

            .login-logo {
                width: 16rem;
            }
        }

        @media (max-width: 575.98px) {
            .login-page-shell {
                padding: 1.25rem 0.75rem 3.5rem;
            }

            section.login-card.card {
                padding: 2rem 0;
                border-radius: 1.5rem;
            }

            .login-logo {
                width: 14rem;
            }

            p.login-copyright {
                font-size: 0.75rem;
            }
        }

        @media (max-width: 360px) {
            .login-logo {
                width: 11rem;
            }

            form.login-form {
                width: 84%;
            }
        }

        /* Detailed Comment: Respect reduced-motion preferences for the input focus transition */
        @media (prefers-reduced-motion: reduce) {
            form.login-form .form-control {
                transition: none;
            }
        }
    </style>
</head>

<body class="login-page">
    {{-- Detailed Comment: Main shell paints the hero photo and blue overlay; auto margins on the card keep it centered without clipping on short screens --}}
    <main class="login-page-shell">
        <section class="card login-card" aria-label="Login">
            {{-- Detailed Comment: Dynamically render clinic logo configured in App Theme Settings with fallback to default logo --}}
            <img class="login-logo" src="{{ asset($activeTheme->logo_path ?? 'images/logo.png') }}" alt="company_logo"
                id="login_header_logo">

            <form class="login-form" method="POST" action="{{ route('login.authenticate') }}">
                @csrf

                <div>
                    {{-- Detailed Comment: Compact red validation alert stays above the username field --}}
                    @if ($errors->any())
                        <div class="alert alert-danger py-2" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <label class="form-label fw-bold m-0" for="username">Username</label>
                    <input class="form-control" type="text" name="username" id="username" autocomplete="username">
                </div>

                <div>
                    <label class="form-label fw-bold m-0" for="password">Password</label>
                    <input class="form-control" type="password" name="password" id="password"
                        autocomplete="current-password">
                </div>

                <div class="login-actions">
                    <button type="submit" class="btn btn-primary fw-bold">Login</button>
                    <button type="button" class="btn btn-sm btn-link login-recovery">Forgot Password?</button>
                </div>
            </form>
        </section>

        <p class="login-copyright">© DrainWiz Computer Systems</p>
    </main>
</body>

</html>
