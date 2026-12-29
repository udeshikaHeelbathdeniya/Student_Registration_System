<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Student Approvals</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="dashboard-container">
    <div class="dash-topbar">
        <div>
            <h3>Admin Dashboard</h3>
            <p>Overview of student registrations, pending approvals, approved students, and rejected students</p>
        </div>
        <div class="dash-actions" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-delete" style="padding: 9px 16px; border-radius: 999px;">Logout</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-box alert-success-box">
            {{ session('success') }}
        </div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Students</div>
            <div class="stat-value">{{ $pendingStudents->count() + $approvedStudents->count() + $rejectedStudents->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pending Approvals</div>
            <div class="stat-value">{{ $pendingStudents->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Approved Students</div>
            <div class="stat-value">{{ $approvedStudents->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Rejected Students</div>
            <div class="stat-value">{{ $rejectedStudents->count() }}</div>
        </div>
    </div>

    <!-- Pending Student Approvals -->
    <div class="panel-card">
        <h4 style="margin-bottom: 14px;">Pending Student Approvals ({{ $pendingStudents->count() }})</h4>
        <div class="table-responsive">
            <table class="survey-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Student ID</th>
                        <th>Department</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingStudents as $student)
                        <tr>
                            <td><strong>{{ $student->name }}</strong></td>
                            <td>{{ $student->student_id }}</td>
                            <td>{{ $student->department }}</td>
                            <td>{{ $student->username }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone ?? '-' }}</td>
                            <td style="display: flex; gap: 6px;">
                                <form action="{{ route('admin.students.approve', $student->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="btn-export-pill" style="border: none; cursor: pointer; padding: 6px 12px;">Approve</button>
                                </form>
                                <form action="{{ route('admin.students.reject', $student->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="btn-delete" style="padding: 6px 12px;">Reject</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-cell">
                                No pending student registrations right now.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Approved Students -->
    <div class="panel-card">
        <h4 style="margin-bottom: 14px;">Approved Students ({{ $approvedStudents->count() }})</h4>
        <div class="table-responsive">
            <table class="survey-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Student ID</th>
                        <th>Department</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($approvedStudents as $student)
                        <tr>
                            <td><strong>{{ $student->name }}</strong></td>
                            <td>{{ $student->student_id }}</td>
                            <td>{{ $student->department }}</td>
                            <td>{{ $student->username }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone ?? '-' }}</td>
                            <td>
                                <span style="background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 999px; font-size: 0.85rem; font-weight: 600;">
                                    Approved
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-cell">
                                No approved students yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rejected Students -->
    <div class="panel-card">
        <h4 style="margin-bottom: 14px;">Rejected Students ({{ $rejectedStudents->count() }})</h4>
        <div class="table-responsive">
            <table class="survey-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Student ID</th>
                        <th>Department</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status / Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rejectedStudents as $student)
                        <tr>
                            <td><strong>{{ $student->name }}</strong></td>
                            <td>{{ $student->student_id }}</td>
                            <td>{{ $student->department }}</td>
                            <td>{{ $student->username }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone ?? '-' }}</td>
                            <td style="display: flex; gap: 8px; align-items: center;">
                                <span style="background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 999px; font-size: 0.85rem; font-weight: 600;">
                                    Rejected
                                </span>
                                <form action="{{ route('admin.students.approve', $student->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="btn-export-pill" style="border: none; cursor: pointer; padding: 5px 10px; font-size: 0.82rem;">Approve</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-cell">
                                No rejected students yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
