<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SurveyController extends Controller
{
    // Student Dashboard (shows registration details, status, registered time & approved time)
    public function studentDashboard()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('survey.index');
        }

        return view('student.dashboard', compact('user'));
    }

    // Admin Dashboard (Student Registrations & Approval Management)
    public function index(Request $request)
    {
        if (! Auth::user()->isAdmin()) {
            return redirect()->route('student.dashboard');
        }

        $pendingStudents = User::where('role', 'student')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $approvedStudents = User::where('role', 'student')
            ->where('status', 'approved')
            ->latest()
            ->get();

        $rejectedStudents = User::where('role', 'student')
            ->where('status', 'rejected')
            ->latest()
            ->get();

        return view('survey.index', compact(
            'pendingStudents',
            'approvedStudents',
            'rejectedStudents'
        ));
    }

    // Approve Student Account (auto-saves current time)
    public function approveStudent(User $user)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403);
        }

        $user->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with('success', "Student {$user->name} has been approved.");
    }

    // Reject Student Account (clears approved_at)
    public function rejectStudent(User $user)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403);
        }

        $user->update([
            'status' => 'rejected',
            'approved_at' => null,
        ]);

        return back()->with('success', "Student {$user->name} has been rejected.");
    }
}
