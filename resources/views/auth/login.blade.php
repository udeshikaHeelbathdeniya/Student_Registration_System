<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Survey System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Sign In</h1>
                <p>Student &amp; Admin Login Portal</p>
            </div>

            <div class="auth-body">
                @if (session('success'))
                    <div class="alert-box alert-success-box" style="margin-bottom: 14px;">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-box" style="background: #fee2e2; color: #991b1b; margin-bottom: 14px;">
                        <ul style="margin: 0; padding-left: 18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" autocomplete="off">
    @csrf

    <div class="auth-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Enter your username" autocomplete="off" required autofocus>
    </div>

    <div class="auth-group">
        <label for="password">Password</label>
        <div class="password-wrapper">
            <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="new-password" required>
            <button type="button" class="toggle-password" onclick="togglePassword('password', this)" aria-label="Show password">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
        </div>
    </div>

    <button type="submit" class="auth-btn">Login</button>
</form>


                <div class="auth-footer">
                    New student? <a href="{{ route('register') }}">Register here</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
                if (input.type === 'password') {
                 input.type = 'text';
                btn.style.color = '#2563eb';
                } else {
                input.type = 'password';
                btn.style.color = '#64748b';
            }
        }
    </script>
</body>
</html>
