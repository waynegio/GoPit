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
                radial-gradient(120% 120% at 20% 10%, #23262f 0%, #14151a 55%, #0b0c0f 100%);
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
            color: rgba(255, 255, 255, 0.72);
            max-width: 22rem;
        }

        .gopit-bubble {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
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

        .gopit-input {
            background: #f4f5f7;
            border: 1px solid #e3e5e9;
            padding: 0.85rem 1rem;
            border-radius: 0.6rem;
        }

        .gopit-input:focus {
            background: #fff;
            border-color: var(--gopit-red);
            box-shadow: 0 0 0 0.2rem rgba(225, 29, 42, 0.18);
        }

        .gopit-pass-toggle {
            border: 1px solid #e3e5e9;
            border-left: 0;
            background: #f4f5f7;
            color: #5b5e66;
            border-radius: 0 0.6rem 0.6rem 0;
        }

        .gopit-pass-toggle:hover { color: var(--gopit-ink); }

        .gopit-pass-toggle:focus-visible {
            outline: 2px solid var(--gopit-red);
            outline-offset: 2px;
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
            <section class="col-lg-6 gopit-stage d-flex flex-column justify-content-center align-items-start p-5">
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

                    <form action="#" method="POST" novalidate>
                        <div class="mb-3">
                            <label for="email" class="form-label gopit-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control gopit-input" placeholder="you@example.com" autocomplete="email" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label gopit-label">Password</label>
                            <div class="input-group">
                                <input type="password" id="password" name="password" class="form-control gopit-input" style="border-right:0;border-radius:0.6rem 0 0 0.6rem;" placeholder="Enter your password" autocomplete="current-password" required>
                                <button type="button" class="btn gopit-pass-toggle" id="togglePassword" aria-label="Show password" aria-pressed="false">
                                    <i class="bi bi-eye" id="togglePasswordIcon" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn gopit-btn w-100">Sign in</button>
                    </form>

                    <p class="text-center text-secondary mt-4 mb-0">
                        New to GoPit? <a href="#" class="gopit-link">Create an account</a>
                    </p>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
