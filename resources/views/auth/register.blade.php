<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Survey System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card auth-card-wide">
            <div class="auth-header">
                <h1>Student Registration</h1>
                <p>Create your account to access the survey (Admin approval required)</p>
            </div>

            <div class="auth-body">
                @if ($errors->any())
                    <div class="alert-box" style="background: #fee2e2; color: #991b1b; margin-bottom: 16px; border-radius: 8px; padding: 12px 14px;">
                        <ul style="margin: 0; padding-left: 18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.submit') }}" method="POST" autocomplete="off">
                    @csrf

                    <div class="auth-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter your full name" autocomplete="off" required>
                    </div>

                    <div class="auth-row">
                        <div class="auth-group">
                            <label for="student_id">Student ID / Index No</label>
                            <input type="text" id="student_id" name="student_id" value="{{ old('student_id') }}" placeholder="e.g. KEG/IT/2024/..." autocomplete="off" required>
                        </div>

                        <div class="auth-group">
                            <label for="department">Department / Course</label>
                            <select id="department" name="department" required>
                                <option value="">Select Department</option>
                                @foreach (['HNDIT', 'HNDA', 'HNDE', 'HNDM', 'Other'] as $dept)
                                    <option value="{{ $dept }}" {{ old('department') == $dept ? 'selected' : '' }}>
                                        {{ $dept }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="auth-row">
                        <div class="auth-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" autocomplete="off" required>
                        </div>

                        <div class="auth-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="07X XXX XXXX" autocomplete="off" required>
                        </div>
                    </div>

                    <div class="auth-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Choose a username" autocomplete="off" required>
                    </div>

                    <div class="auth-row">
                        <div class="auth-group">
                            <label for="password">Password</label>
                            <div class="password-wrapper">
                                <input type="password" id="password" name="password" placeholder="Enter password" autocomplete="new-password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('password', this)" aria-label="Show password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="auth-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <div class="password-wrapper">
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" autocomplete="new-password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation', this)" aria-label="Show password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="auth-btn">Register</button>
                </form>

                <div class="auth-footer">
                    Already have an account? <a href="{{ route('login') }}">Login here</a>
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
