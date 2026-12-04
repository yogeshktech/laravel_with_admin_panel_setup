<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #4338ca;
        --text: #0f172a;
        --muted: #64748b;
        --border: #e2e8f0;
        --bg: #f8fafc;
        --danger: #dc2626;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Inter', system-ui, sans-serif;
        color: var(--text);
        background: var(--bg);
        min-height: 100vh;
        display: flex;
    }

    /* ---------- Left brand panel ---------- */
    .brand-panel {
        flex: 1;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 55%, #db2777 100%);
        color: #fff;
        padding: 48px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .brand-panel::before,
    .brand-panel::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
    }

    .brand-panel::before {
        width: 420px;
        height: 420px;
        top: -120px;
        right: -120px;
    }

    .brand-panel::after {
        width: 300px;
        height: 300px;
        bottom: -80px;
        left: -80px;
    }

    .brand-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 20px;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .brand-logo .mark {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(255, 255, 255, .2);
        backdrop-filter: blur(6px);
        display: grid;
        place-items: center;
    }

    .brand-copy {
        position: relative;
        z-index: 1;
        max-width: 420px;
    }

    .brand-copy h2 {
        font-size: 36px;
        line-height: 1.2;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .brand-copy p {
        font-size: 16px;
        line-height: 1.6;
        opacity: .85;
    }

    .brand-footer {
        position: relative;
        z-index: 1;
        font-size: 13px;
        opacity: .7;
    }

    /* ---------- Right form panel ---------- */
    .form-panel {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 24px;
        background: #fff;
    }

    .login-card {
        width: 100%;
        max-width: 400px;
    }

    .login-card h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .login-card .subtitle {
        color: var(--muted);
        font-size: 15px;
        margin-bottom: 32px;
    }

    .field {
        margin-bottom: 20px;
    }

    .field label {
        display: block;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .input-wrap {
        position: relative;
    }

    .input-wrap svg.icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: var(--muted);
        pointer-events: none;
    }

    .input-wrap input {
        width: 100%;
        height: 48px;
        padding: 0 44px;
        font: inherit;
        font-size: 15px;
        color: var(--text);
        background: var(--bg);
        border: 1.5px solid var(--border);
        border-radius: 10px;
        outline: none;
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .input-wrap input:focus {
        background: #fff;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, .12);
    }

    .input-wrap input.is-invalid {
        border-color: var(--danger);
    }

    .toggle-pass {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: 0;
        padding: 6px;
        cursor: pointer;
        color: var(--muted);
        display: grid;
        place-items: center;
    }

    .toggle-pass:hover {
        color: var(--text);
    }

    .error-text {
        color: var(--danger);
        font-size: 13px;
        margin-top: 6px;
    }

    .row-between {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        font-size: 14px;
    }

    .remember {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--muted);
        cursor: pointer;
    }

    .remember input {
        width: 16px;
        height: 16px;
        accent-color: var(--primary);
    }

    a.link {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
    }

    a.link:hover {
        text-decoration: underline;
    }

    .btn-login {
        width: 100%;
        height: 48px;
        border: 0;
        border-radius: 10px;
        background: var(--primary);
        color: #fff;
        font: inherit;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s, transform .1s, box-shadow .2s;
        box-shadow: 0 8px 20px -6px rgba(79, 70, 229, .5);
    }

    .btn-login:hover {
        background: var(--primary-dark);
    }

    .btn-login:active {
        transform: translateY(1px);
    }

    .alert {
        background: #fef2f2;
        color: var(--danger);
        border: 1px solid #fecaca;
        padding: 12px 14px;
        border-radius: 10px;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .copyright {
        text-align: center;
        color: var(--muted);
        font-size: 13px;
        margin-top: 32px;
    }

    @media (max-width: 900px) {
        .brand-panel {
            display: none;
        }
    }
    </style>
</head>

<body>

    <!-- Left: brand / illustration -->
    <aside class="brand-panel">
        <div class="brand-logo">
            <span class="mark">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2l9 4.5v6c0 5-3.8 8.7-9 9.5-5.2-.8-9-4.5-9-9.5v-6L12 2z" />
                </svg>
            </span>
            Admin Panel
        </div>

        <div class="brand-copy">
            <h2>Manage your store with ease.</h2>
            <p>Products, orders, coupons and users, all from one dashboard. Sign in to continue.</p>
        </div>

        <div class="brand-footer">&copy; {{ date('Y') }} {{ config('app.name') }}</div>
    </aside>

    <!-- Right: login form -->
    <main class="form-panel">
        <div class="login-card">
            <h1>Welcome back 👋</h1>
            <p class="subtitle">Please enter your details to sign in.</p>

            @if (session('error'))
            <div class="alert">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="field">
                    <label for="email">Email address</label>
                    <div class="input-wrap">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2" />
                            <path d="M22 6l-10 7L2 6" />
                        </svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            placeholder="admin@example.com" required autocomplete="email" autofocus
                            class="@error('email') is-invalid @enderror">
                    </div>
                    @error('email')
                    <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" />
                            <path d="M7 11V7a5 5 0 0110 0v4" />
                        </svg>
                        <input id="password" type="password" name="password" placeholder="••••••••" required
                            autocomplete="current-password" class="@error('password') is-invalid @enderror">
                        <button type="button" class="toggle-pass" onclick="togglePassword()" aria-label="Show password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                    <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="row-between">
                    <label class="remember">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="#" class="link">Forgot password?</a>
                </div>

                <button type="submit" class="btn-login">Sign in</button>
            </form>

            <p class="copyright">Protected area &middot; Authorized personnel only</p>
        </div>
    </main>

    <script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
    </script>
</body>

</html>

