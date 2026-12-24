<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a GoPit account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --gopit-red: #e11d2a;
            --gopit-red-dark: #b21420;
            --gopit-ink: #14151a;
            --gopit-muted: #5b5e66;
            --gopit-surface: #f4f5f7;
            --gopit-border: #e3e5e9;
        }

        body {
            margin: 0;
            min-height: 100dvh;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--gopit-ink);
        }

        a[href],
        button:not(:disabled),
        label[for] {
            cursor: pointer;
        }

        button:disabled {
            cursor: not-allowed;
            opacity: 0.72;
        }

        .gopit-shell {
            min-height: 100dvh;
        }

        .gopit-stage {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(rgba(11, 12, 15, 0.55), rgba(11, 12, 15, 0.55)),
                url("{{ asset('images/login-banner.png') }}") center / cover no-repeat;
            color: #ffffff;
        }

        .gopit-stage__brand {
            position: relative;
            z-index: 2;
            font-weight: 800;
            letter-spacing: -0.03em;
            font-size: clamp(2.25rem, 6vw, 4.5rem);
            line-height: 1;
        }

        .gopit-stage__brand span {
            color: var(--gopit-red);
        }

        .gopit-stage__tag {
            position: relative;
            z-index: 2;
            color: #e6e8ee;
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
            max-width: 27rem;
        }

        .gopit-subtitle {
            color: var(--gopit-muted);
        }

        .gopit-label {
            font-weight: 600;
            color: #2b2d33;
        }

        .gopit-optional {
            font-weight: 400;
            color: var(--gopit-muted);
        }

        .gopit-field {
            margin-bottom: 1rem;
        }

        .gopit-field--last {
            margin-bottom: 1.5rem;
        }

        .gopit-input {
            display: block;
            width: 100%;
            height: 54px;
            min-height: 54px;
            font-size: 1rem;
            line-height: 1.5;
            color: var(--gopit-ink);
            background: var(--gopit-surface);
            border: 1px solid var(--gopit-border);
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
            box-shadow: 0 0 0 1000px var(--gopit-surface) inset;
            transition: background-color 9999s ease-out 0s;
        }

        .gopit-input:-webkit-autofill:focus {
            box-shadow: 0 0 0 1000px #ffffff inset, 0 0 0 3px rgba(225, 29, 42, 0.18);
        }

        .gopit-pass .gopit-input:-webkit-autofill,
        .gopit-pass .gopit-input:-webkit-autofill:hover,
        .gopit-pass .gopit-input:-webkit-autofill:focus {
            box-shadow: 0 0 0 1000px var(--gopit-surface) inset;
        }

        .gopit-pass:focus-within .gopit-input:-webkit-autofill {
            box-shadow: 0 0 0 1000px #ffffff inset;
        }

        .gopit-input::placeholder {
            color: #8a8d94;
        }

        .gopit-input:focus {
            outline: none;
            background: #ffffff;
            border-color: var(--gopit-red);
            box-shadow: 0 0 0 3px rgba(225, 29, 42, 0.18);
        }

        .gopit-input.is-invalid {
            border-color: var(--gopit-red-dark);
            background: #ffffff;
        }

        .gopit-pass {
            display: flex;
            align-items: stretch;
            background: var(--gopit-surface);
            border: 1px solid var(--gopit-border);
            border-radius: 0.6rem;
            overflow: hidden;
        }

        .gopit-pass.is-invalid {
            border-color: var(--gopit-red-dark);
            background: #ffffff;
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
            min-width: 44px;
            min-height: 44px;
            border: 0;
            background: transparent;
            color: var(--gopit-muted);
            padding: 0 0.9rem;
        }

        .gopit-pass:focus-within {
            background: #ffffff;
            border-color: var(--gopit-red);
            box-shadow: 0 0 0 3px rgba(225, 29, 42, 0.18);
        }

        .gopit-pass-toggle:hover {
            color: var(--gopit-ink);
        }

        .gopit-pass-toggle:focus-visible {
            outline: 2px solid var(--gopit-red);
            outline-offset: -3px;
        }

        .gopit-help {
            margin-top: 0.35rem;
            font-size: 0.875rem;
            color: var(--gopit-muted);
        }

        .gopit-error {
            margin-top: 0.35rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--gopit-red-dark);
        }

        .gopit-btn {
            min-height: 48px;
            background: var(--gopit-red);
            border: none;
            color: #ffffff;
            font-weight: 700;
            padding: 0.85rem 1rem;
            border-radius: 0.6rem;
        }

        .gopit-btn:hover {
            background: var(--gopit-red-dark);
            color: #ffffff;
        }

        .gopit-btn:active {
            transform: translateY(1px);
        }

        .gopit-btn:focus-visible {
            outline: 2px solid var(--gopit-ink);
            outline-offset: 2px;
        }

        .gopit-link {
            color: var(--gopit-red);
            font-weight: 600;
            text-decoration: none;
        }

        .gopit-link:hover {
            text-decoration: underline;
        }

        .gopit-link:focus-visible {
            outline: 2px solid var(--gopit-red);
            outline-offset: 2px;
            border-radius: 2px;
        }

        @media (max-width: 991.98px) {
            .gopit-shell {
                min-height: auto;
            }

            .gopit-stage {
                min-height: 190px;
                padding: 2rem 1.5rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .gopit-bubble {
                animation: none;
            }

            .gopit-btn:active {
                transform: none;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid gopit-shell p-0">
        <div class="row g-0 gopit-shell">
            <section class="col-lg-6 gopit-stage d-flex flex-column justify-content-center align-items-center text-center p-4 p-lg-5" aria-label="GoPit overview">
                <span class="gopit-bubble" aria-hidden="true"></span>
                <span class="gopit-bubble" aria-hidden="true"></span>
                <span class="gopit-bubble" aria-hidden="true"></span>
                <span class="gopit-bubble" aria-hidden="true"></span>

                <p class="gopit-stage__brand mb-3">Go<span>Pit</span></p>
                <p class="gopit-stage__tag mb-0">Book your motorcycle service slot, message your mechanic, and keep every service record in one place.</p>
            </section>

            <main class="col-lg-6 d-flex justify-content-center align-items-center bg-white p-4 p-md-5">
                <div class="gopit-form-wrap">
                    <h1 class="h2 fw-bold mb-1">Create your account</h1>
                    <p class="gopit-subtitle mb-4">Sign up as a customer to book service and view your bike history.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 px-3 small" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('register.post') }}" method="POST" id="registerForm" autocomplete="off">
                        @csrf
                        <div class="gopit-field">
                            <label for="name" class="form-label gopit-label">Full name</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                class="gopit-input @error('name') is-invalid @enderror"
                                placeholder="e.g. Andi Pratama"
                                maxlength="255"
                                autocomplete="name"
                                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                                required
                            >
                            @error('name')
                                <p class="gopit-error mb-0" id="name-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="gopit-field">
                            <label for="email" class="form-label gopit-label">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="gopit-input @error('email') is-invalid @enderror"
                                placeholder="you@example.com"
                                maxlength="255"
                                autocomplete="off"
                                data-clear-autofill
                                @unless(old('email')) readonly @endunless
                                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                required
                            >
                            @error('email')
                                <p class="gopit-error mb-0" id="email-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="gopit-field">
                            <label for="phone" class="form-label gopit-label">
                                Phone number <span class="gopit-optional">(optional)</span>
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="gopit-input @error('phone') is-invalid @enderror"
                                placeholder="081234567890"
                                maxlength="20"
                                autocomplete="tel"
                                aria-describedby="phone-help @error('phone') phone-error @enderror"
                                @error('phone') aria-invalid="true" @enderror
                            >
                            <p class="gopit-help mb-0" id="phone-help">Used for service updates from the workshop.</p>
                            @error('phone')
                                <p class="gopit-error mb-0" id="phone-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="gopit-field">
                            <label for="password" class="form-label gopit-label">Password</label>
                            <div class="gopit-pass @error('password') is-invalid @enderror">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="gopit-input"
                                    placeholder="At least 8 characters"
                                    minlength="8"
                                    autocomplete="new-password"
                                    data-clear-autofill
                                    readonly
                                    aria-describedby="password-help @error('password') password-error @enderror"
                                    @error('password') aria-invalid="true" @enderror
                                    required
                                >
                                <button type="button" class="gopit-pass-toggle" data-toggle-password="password" aria-label="Show password" aria-pressed="false">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            <p class="gopit-help mb-0" id="password-help">Minimum 8 characters.</p>
                            @error('password')
                                <p class="gopit-error mb-0" id="password-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="gopit-field--last">
                            <label for="password_confirmation" class="form-label gopit-label">Confirm password</label>
                            <div class="gopit-pass">
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="gopit-input"
                                    placeholder="Re-enter your password"
                                    minlength="8"
                                    autocomplete="new-password"
                                    data-clear-autofill
                                    readonly
                                    required
                                >
                                <button type="button" class="gopit-pass-toggle" data-toggle-password="password_confirmation" aria-label="Show password confirmation" aria-pressed="false">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn gopit-btn w-100" id="registerSubmitBtn">Create account</button>
                    </form>

                    <p class="text-center gopit-subtitle mt-4 mb-0">
                        Already have an account? <a href="{{ route('login') }}" class="gopit-link">Sign in</a>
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

        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.togglePassword);
                const icon = button.querySelector('i');
                if (!input || !icon) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('bi-eye', !isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);
                button.setAttribute('aria-pressed', String(isPassword));
                button.setAttribute(
                    'aria-label',
                    isPassword
                        ? button.getAttribute('aria-label').replace('Show', 'Hide')
                        : button.getAttribute('aria-label').replace('Hide', 'Show')
                );
            });
        });

        const registerForm = document.getElementById('registerForm');
        const submitBtn = document.getElementById('registerSubmitBtn');
        if (registerForm && submitBtn) {
            registerForm.addEventListener('submit', () => {
                if (registerForm.checkValidity()) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Creating account...';
                }
            });
        }
    </script>
</body>
</html>
