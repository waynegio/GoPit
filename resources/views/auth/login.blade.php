<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in to GoPit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --gopit-red: #e11d2a;
            --gopit-red-dark: #b21420;
            --gopit-ink: #14151a;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .gopit-shell {
            min-height: 100vh;
        }

        .gopit-stage {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(rgba(11, 12, 15, 0.45), rgba(11, 12, 15, 0.45)),
                url("{{ asset('images/login-banner.png') }}") center / cover no-repeat;
            color: #fff;
        }

        .gopit-stage__brand {
            position: relative;
            z-index: 2;
            font-weight: 800;
            letter-spacing: -0.03em;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            line-height: 1;
        }

        .gopit-stage__brand span {
            color: var(--gopit-red);
        }

        .gopit-stage__tag {
            position: relative;
            z-index: 2;
            color: rgba(255, 255, 255, 0.78);
            max-width: 22rem;
        }

        .gopit-bubble {
            position: absolute;
            z-index: 1;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: gopit-float 14s ease-in-out infinite;
        }

        .gopit-bubble:nth-child(1) { width: 220px; height: 220px; top: 8%; left: -40px; animation-delay: 0s; }
        .gopit-bubble:nth-child(2) { width: 120px; height: 120px; bottom: 16%; left: 18%; animation-delay: -4s; }
        .gopit-bubble:nth-child(3) { width: 90px; height: 90px; top: 22%; right: 14%; animation-delay: -8s; }
        .gopit-bubble:nth-child(4) { width: 160px; height: 160px; bottom: -40px; right: -30px; animation-delay: -2s; }

        @keyframes gopit-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-22px); }
        }

        .gopit-form-wrap {
            width: 100%;
            max-width: 26rem;
        }

        .gopit-label {
            font-weight: 600;
            color: #2b2d33;
        }

        .gopit-field { margin-bottom: 1rem; }
        .gopit-field--last { margin-bottom: 1.5rem; }

        .gopit-input {
            display: block;
            width: 100%;
            height: 54px;
            min-height: 54px;
            font-size: 1rem;
            line-height: 1.5;
            color: var(--gopit-ink);
            background: #f4f5f7;
            border: 1px solid #e3e5e9;
            padding: 0.85rem 1rem;
            border-radius: 0.6rem;
            box-sizing: border-box;
        }

        .gopit-input:autofill,
        .gopit-input:-webkit-autofill,
        .gopit-input:-webkit-autofill:hover,
        .gopit-input:-webkit-autofill:focus {
            height: 54px;
            min-height: 54px;
            font-size: 1rem !important;
            line-height: 1.5 !important;
            -webkit-text-fill-color: var(--gopit-ink);
            box-shadow: 0 0 0 1000px #f4f5f7 inset;
            transition: background-color 9999s ease-out 0s;
        }

        .gopit-input:-webkit-autofill:focus {
            box-shadow: 0 0 0 1000px #fff inset, 0 0 0 3px rgba(225, 29, 42, 0.18);
        }

        .gopit-pass .gopit-input:-webkit-autofill,
        .gopit-pass .gopit-input:-webkit-autofill:hover,
        .gopit-pass .gopit-input:-webkit-autofill:focus {
            box-shadow: 0 0 0 1000px #f4f5f7 inset;
        }

        .gopit-pass:focus-within .gopit-input:-webkit-autofill {
            box-shadow: 0 0 0 1000px #fff inset;
        }

        .gopit-input::placeholder { color: #8a8d94; }

        .gopit-input:focus {
            outline: none;
            background: #fff;
            border-color: var(--gopit-red);
            box-shadow: 0 0 0 3px rgba(225, 29, 42, 0.18);
        }

        .gopit-pass {
            display: flex;
            align-items: stretch;
            background: #f4f5f7;
            border: 1px solid #e3e5e9;
            border-radius: 0.6rem;
            overflow: hidden;
        }

        .gopit-pass .gopit-input {
            border: 0;
            background: transparent;
            box-shadow: none;
            border-radius: 0;
        }

        .gopit-pass .gopit-input:focus {
            background: transparent;
            box-shadow: none;
        }

        .gopit-pass-toggle {
            flex: 0 0 auto;
            border: 0;
            background: transparent;
            color: #5b5e66;
            padding: 0 0.9rem;
            cursor: pointer;
        }

        .gopit-pass:focus-within {
            background: #fff;
            border-color: var(--gopit-red);
            box-shadow: 0 0 0 3px rgba(225, 29, 42, 0.18);
        }

        .gopit-pass-toggle:hover { color: var(--gopit-ink); }

        .gopit-pass-toggle:focus-visible {
            outline: 2px solid var(--gopit-red);
            outline-offset: -3px;
        }

        .gopit-btn {
            background: var(--gopit-red);
            border: none;
            color: #fff;
            font-weight: 700;
            padding: 0.85rem;
            border-radius: 0.6rem;
        }

        .gopit-btn:hover { background: var(--gopit-red-dark); color: #fff; }
        .gopit-btn:active { transform: translateY(1px); }

        .gopit-btn:focus-visible {
            outline: 2px solid var(--gopit-ink);
            outline-offset: 2px;
        }

        .gopit-link { color: var(--gopit-red); font-weight: 600; text-decoration: none; }
        .gopit-link:hover { text-decoration: underline; }

        @media (max-width: 991.98px) {
            .gopit-stage {
                min-height: 220px;
                padding: 2rem 1.5rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .gopit-bubble { animation: none; }
            .gopit-btn:active { transform: none; }
        }
    </style>
</head>
<body>
    <div class="container-fluid gopit-shell p-0">
        <div class="row g-0 gopit-shell">
            <section class="col-lg-6 gopit-stage d-flex flex-column justify-content-center align-items-center text-center p-5">
                <span class="gopit-bubble" aria-hidden="true"></span>
                <span class="gopit-bubble" aria-hidden="true"></span>
                <span class="gopit-bubble" aria-hidden="true"></span>
                <span class="gopit-bubble" aria-hidden="true"></span>

                <p class="gopit-stage__brand mb-3">Go<span>Pit</span></p>
                <p class="gopit-stage__tag mb-0">Book your service slot, chat with your mechanic, and track every job on your bike.</p>
            </section>

            <main class="col-lg-6 d-flex justify-content-center align-items-center bg-white p-4 p-md-5">
                <div class="gopit-form-wrap">
                    <h1 class="h2 fw-bold mb-1">Welcome back</h1>
                    <p class="text-secondary mb-4">Sign in to manage your bookings.</p>
                    
                    @if ($errors->any())
                        <div class="alert alert-danger py-2 px-3 small" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST" autocomplete="off" novalidate>
                        @csrf
                        <div class="gopit-field">
                            <label for="email" class="form-label gopit-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="gopit-input" placeholder="you@example.com" autocomplete="off" data-clear-autofill @unless(old('email')) readonly @endunless required>
                        </div>

                        <div class="gopit-field--last">
                            <label for="password" class="form-label gopit-label">Password</label>
                            <div class="gopit-pass">
                                <input type="password" id="password" name="password" class="gopit-input" placeholder="Enter your password" autocomplete="new-password" data-clear-autofill readonly required>
                                <button type="button" class="gopit-pass-toggle" id="togglePassword" aria-label="Show password" aria-pressed="false">
                                    <i class="bi bi-eye" id="togglePasswordIcon" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn gopit-btn w-100">Sign in</button>
                    </form>

                    <p class="text-center text-secondary mt-4 mb-0">
                        New to GoPit? <a href="{{ route('register') }}" class="gopit-link">Create an account</a>
                    </p>
                </div>
            </main>
        </div>
    </div>
    <script>
        document.querySelectorAll('[data-clear-autofill]').forEach((input) => {
            const unlock = () => input.removeAttribute('readonly');
            input.addEventListener('focus', unlock, { once: true });
            input.addEventListener('pointerdown', unlock, { once: true });
        });

        const toggleBtn = document.getElementById('togglePassword');
        const passInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');

        toggleBtn.addEventListener('click', () => {
            const isPassword = passInput.type === 'password';
            passInput.type = isPassword ? 'text' : 'password';
            toggleIcon.classList.toggle('bi-eye', !isPassword);
            toggleIcon.classList.toggle('bi-eye-slash', isPassword);
            toggleBtn.setAttribute('aria-pressed', String(isPassword));
            toggleBtn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    </script>
</body>
</html>
