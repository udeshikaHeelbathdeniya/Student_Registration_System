<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Student Survey System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="survey-wrapper">
    <div class="survey-card">
        <div class="survey-header">
            <div class="survey-badge">Admin Access</div>
            <h4>Admin Portal Login</h4>
            <p>Sign in to view survey results, filter data, and export reports.</p>
        </div>

        <div class="survey-body">
            @if(session('success'))
                <div class="alert-box alert-success-box">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-box alert-danger-box">
                    <strong>Login failed:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Admin Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="admin@example.com" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>

                <div class="form-group">
                    <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; color: #334155; cursor: pointer;">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Remember me
                    </label>
                </div>

                <button type="submit" class="btn-submit">Sign In</button>
            </form>

            <div style="margin-top: 18px; text-align: center;">
                <a href="{{ route('survey.create') }}" style="color: #1d4ed8; font-size: 14px; font-weight: 600; text-decoration: none;">
                     Back to Student Survey Form
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>