<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7fb">
    <title>Sign in | MiniTask</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --ink: #17233c;
            --muted: #74809a;
            --accent: #6157e8;
        }

        body {
            min-height: 100vh;
            background: #f5f7fb;
            color: var(--ink);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        .login-shell {
            min-height: 100vh;
        }

        .brand-panel {
            position: relative;
            display: flex;
            min-height: 100%;
            overflow: hidden;
            align-items: flex-end;
            padding: clamp(2rem, 6vw, 5rem);
            color: #fff;
            background:
                radial-gradient(circle at 82% 17%, rgba(255, 255, 255, .24), transparent 25%),
                linear-gradient(145deg, #7168f1 0%, #5148c8 58%, #302c86 100%);
        }

        .brand-panel::before,
        .brand-panel::after {
            position: absolute;
            width: 18rem;
            height: 18rem;
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 50%;
            content: "";
        }

        .brand-panel::before {
            top: 12%;
            right: -7rem;
        }

        .brand-panel::after {
            top: 20%;
            right: -3rem;
            width: 10rem;
            height: 10rem;
        }

        .brand-content {
            position: relative;
            z-index: 1;
            max-width: 32rem;
        }

        .brand-mark {
            display: inline-grid;
            width: 2.75rem;
            height: 2.75rem;
            margin-bottom: 2rem;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: .9rem;
            background: rgba(255, 255, 255, .14);
            font-size: 1.35rem;
            font-weight: 700;
        }

        .form-panel {
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            padding: clamp(2rem, 6vw, 5rem) 1.5rem;
        }

        .login-card {
            width: 100%;
            max-width: 27rem;
        }

        .form-control {
            min-height: 3.2rem;
            border-color: #e1e6ef;
            border-radius: .7rem;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 .2rem rgba(97, 87, 232, .13);
        }

        .input-group .form-control {
            border-radius: .7rem 0 0 .7rem;
        }

        .input-group .btn {
            border-color: #e1e6ef;
            border-radius: 0 .7rem .7rem 0;
            color: var(--muted);
        }

        .btn-primary {
            min-height: 3.2rem;
            border: 0;
            border-radius: .7rem;
            background: var(--accent);
            font-weight: 600;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: #5148d1;
        }

        .form-label {
            font-size: .9rem;
            font-weight: 600;
        }

        .muted-copy {
            color: var(--muted);
        }

        @media (max-width: 767.98px) {
            .brand-panel {
                min-height: auto;
                padding: 1.5rem;
            }

            .brand-mark {
                width: 2.4rem;
                height: 2.4rem;
                margin-bottom: .75rem;
                font-size: 1.15rem;
            }

            .brand-panel p {
                margin-bottom: 0;
            }

            .form-panel {
                min-height: auto;
                padding: 2.5rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <main class="container-fluid login-shell">
        <div class="row min-vh-100">
            <section class="col-md-5 col-lg-6 p-0" aria-label="MiniTask introduction">
                <div class="brand-panel">
                    <div class="brand-content">
                        <div class="brand-mark" aria-hidden="true">M</div>
                        <p class="text-uppercase small fw-semibold mb-2">MiniTask</p>
                        <h1 class="display-6 fw-bold mb-3">Make room for what matters.</h1>
                        <p class="mb-0 opacity-75">Sign in to pick up where you left off and keep your day moving.</p>
                    </div>
                </div>
            </section>

            <section class="col-md-7 col-lg-6 p-0">
                <div class="form-panel">
                    <div class="login-card">
                        <p class="small fw-semibold text-primary text-uppercase mb-2">Welcome back</p>
                        <h2 class="h2 fw-bold mb-2">Sign in to your account</h2>
                        <p class="muted-copy mb-4">Enter your details below to continue.</p>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST" class="needs-validation" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    class="form-control"
                                    placeholder="you@example.com"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    required
                                    autofocus
                                >
                                <div class="invalid-feedback">Enter a valid email address.</div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        class="form-control"
                                        placeholder="Enter your password"
                                        autocomplete="current-password"
                                        required
                                    >
                                    <button
                                        id="togglePassword"
                                        class="btn btn-outline-secondary"
                                        type="button"
                                        aria-controls="password"
                                        aria-label="Show password"
                                    >Show</button>
                                    <div class="invalid-feedback">Enter your password.</div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember">
                                    <label class="form-check-label small" for="remember">Remember me</label>
                                </div>
                                <a class="small text-decoration-none" href="#">Forgot password?</a>
                            </div>

                            <button class="btn btn-primary w-100" type="submit">Sign in</button>
                        </form>

                        <p class="small muted-copy text-center mt-4 mb-0">
                            Need an account? <a class="text-decoration-none fw-semibold" href="#">Contact your administrator</a>
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const password = document.getElementById('password');
            const isPassword = password.type === 'password';

            password.type = isPassword ? 'text' : 'password';
            this.textContent = isPassword ? 'Hide' : 'Show';
            this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });

        document.querySelector('.needs-validation').addEventListener('submit', function (event) {
            if (!this.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            this.classList.add('was-validated');
        });
    </script>
</body>
</html>
