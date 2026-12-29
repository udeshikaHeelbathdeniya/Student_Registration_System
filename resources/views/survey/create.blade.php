<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Survey Form</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="survey-wrapper">
    <div class="survey-card">
        <div class="survey-header">
            <div class="survey-badge">Student Feedback Portal</div>
            <h4>Student Feedback Survey</h4>
            <p>Share your learning experience to help us improve academic support.</p>
        </div>

        <div class="survey-body">
            @if(session('success'))
                <div class="alert-box alert-success-box">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-box alert-danger-box">
                    <strong>Please fix the following issues:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('survey.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Student Name</label>
                    <input type="text" name="student_name" value="{{ old('student_name') }}" class="form-control" placeholder="Enter your full name" required>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label">Student ID / Index No</label>
                        <input type="text" name="student_id" value="{{ old('student_id') }}" class="form-control" placeholder="e.g. KEG/IT/2024/..." required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="name@example.com" required>
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label">Course / Department</label>
                        <select name="course" class="form-select" required>
                            <option value="">Select Course...</option>
                            <option value="HNDIT" {{ old('course') == 'HNDIT' ? 'selected' : '' }}>HNDIT</option>
                            <option value="HNDA" {{ old('course') == 'HNDA' ? 'selected' : '' }}>HNDA</option>
                            <option value="HNDE" {{ old('course') == 'HNDE' ? 'selected' : '' }}>HNDE</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Academic Year</label>
                        <select name="academic_year" class="form-select" required>
                            <option value="">Select Year...</option>
                            <option value="1st Year" {{ old('academic_year') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                            <option value="2nd Year" {{ old('academic_year') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Preferred Learning Mode</label>
                    <select name="preferred_mode" class="form-select" required>
                        <option value="">Select Mode...</option>
                        <option value="Physical (On-Campus)" {{ old('preferred_mode') == 'Physical (On-Campus)' ? 'selected' : '' }}>Physical (On-Campus)</option>
                        <option value="Online" {{ old('preferred_mode') == 'Online' ? 'selected' : '' }}>Online</option>
                        <option value="Hybrid (Both)" {{ old('preferred_mode') == 'Hybrid (Both)' ? 'selected' : '' }}>Hybrid (Both)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Overall Satisfaction (1 = Poor, 5 = Excellent)</label>
                    <select name="satisfaction_rating" class="form-select" required>
                        <option value="5" {{ old('satisfaction_rating', '5') == '5' ? 'selected' : '' }}>5 - Excellent</option>
                        <option value="4" {{ old('satisfaction_rating') == '4' ? 'selected' : '' }}>4 - Good</option>
                        <option value="3" {{ old('satisfaction_rating') == '3' ? 'selected' : '' }}>3 - Average</option>
                        <option value="2" {{ old('satisfaction_rating') == '2' ? 'selected' : '' }}>2 - Below Average</option>
                        <option value="1" {{ old('satisfaction_rating') == '1' ? 'selected' : '' }}>1 - Poor</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Additional Comments / Suggestions (Optional)</label>
                    <textarea name="feedback" rows="3" class="form-control" placeholder="Write any comments or suggestions...">{{ old('feedback') }}</textarea>
                </div>

                <button type="submit" class="btn-submit">Submit Survey</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>