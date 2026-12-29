<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student-dashboard.css') }}?v=3">
</head>
<body>
<div class="dashboard-container">
    <div class="dash-topbar">
        <div>
            <h3>Student Dashboard</h3>
            <p>
                Welcome, <strong>{{ $user->name }}</strong>
                ({{ $user->student_id ?? '-' }} | {{ $user->department ?? '-' }})
            </p>
        </div>
        <div class="dash-actions">
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-delete" style="padding: 9px 18px; border-radius: 999px;">Logout</button>
            </form>
        </div>
    </div>

    <div class="panel-card">
        <div class="student-meta-grid">
            <div class="meta-box">
                <div class="meta-label">Account Status</div>
                <div class="meta-value">
                    @if($user->status === 'approved')
                        <span class="badge-approved">Approved</span>
                    @elseif($user->status === 'rejected')
                        <span class="badge-rejected">Rejected</span>
                    @else
                        <span class="badge-pending">Pending</span>
                    @endif
                </div>
            </div>

            <div class="meta-box">
                <div class="meta-label">Registered / Filled Time</div>
                <div class="meta-value">
                    {{ $user->created_at ? $user->created_at->timezone('Asia/Colombo')->format('Y-m-d h:i A') : '-' }}
                </div>
            </div>

            <div class="meta-box">
                <div class="meta-label">Admin Approved Time</div>
                <div class="meta-value">
                    @if($user->status === 'approved' && $user->approved_at)
                        {{ $user->approved_at->timezone('Asia/Colombo')->format('Y-m-d h:i A') }}
                    @elseif($user->status === 'approved')
                        <span style="color: #64748b; font-weight: 500;">Not recorded earlier</span>
                    @else
                        <span style="color: #64748b; font-weight: 500;">Not approved yet</span>
                    @endif
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 12px;">My Registration Details</h4>

        <div class="table-responsive">
            <table class="vertical-card-table">
                <tbody>
                    <tr>
                        <th class="v-col-label">Full Name</th>
                        <td class="v-col-value"><strong>{{ $user->name }}</strong></td>
                    </tr>
                    <tr>
                        <th class="v-col-label">Student ID</th>
                        <td class="v-col-value">{{ $user->student_id ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="v-col-label">Department</th>
                        <td class="v-col-value">{{ $user->department ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="v-col-label">Username</th>
                        <td class="v-col-value">{{ $user->username ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="v-col-label">Email</th>
                        <td class="v-col-value">{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th class="v-col-label">Phone</th>
                        <td class="v-col-value">{{ $user->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="v-col-label">Account Status</th>
                        <td class="v-col-value">
                            @if($user->status === 'approved')
                                <span class="badge-approved">Approved</span>
                            @elseif($user->status === 'rejected')
                                <span class="badge-rejected">Rejected</span>
                            @else
                                <span class="badge-pending">Pending</span>
                            @endif
                        </td>
                    </tr>
                    <tr class="v-highlight-row">
                        <th class="v-col-label">Registered / Filled Time</th>
                        <td class="v-col-value">{{ $user->created_at ? $user->created_at->timezone('Asia/Colombo')->format('Y-m-d h:i A') : '-' }}</td>
                    </tr>
                    <tr class="v-highlight-row">
                        <th class="v-col-label">Admin Approved Time</th>
                        <td class="v-col-value">
                            @if($user->status === 'approved' && $user->approved_at)
                                {{ $user->approved_at->timezone('Asia/Colombo')->format('Y-m-d h:i A') }}
                            @elseif($user->status === 'approved')
                                Approved (time not recorded earlier)
                            @else
                                Not approved yet
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
