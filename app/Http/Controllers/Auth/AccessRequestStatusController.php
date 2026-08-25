<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AccessRequestStatusController extends Controller
{
    /**
     * Check status of a contributor access request by email (FR-REG-4).
     */
    public function check(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('status_check_result', [
                'found' => false,
                'email' => $request->email,
                'message' => 'No account or access request found for this email address. You can submit an access request below.',
            ])->withInput();
        }

        if ($user->role !== 'contributor') {
            return back()->with('status_check_result', [
                'found' => true,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'message' => 'This email is registered as a ' . ucfirst($user->role) . ' account (Instant Access). You can log in directly.',
            ])->withInput();
        }

        $latestRequest = $user->accessRequests()->latest()->first();
        $submittedAt = $latestRequest ? $latestRequest->submitted_at->format('M d, Y') : $user->created_at->format('M d, Y');

        return back()->with('status_check_result', [
            'found' => true,
            'email' => $user->email,
            'name' => $user->name,
            'role' => $user->role,
            'status' => $user->status, // pending, approved, rejected, suspended
            'specialty' => $user->specialty,
            'submitted_at' => $submittedAt,
            'rejection_reason' => $latestRequest?->rejection_reason,
            'message' => match ($user->status) {
                'pending' => 'Your Contributor access request is currently PENDING review by our administrator team (FR-REG-3).',
                'approved' => 'Your Contributor access request has been APPROVED! You may log in now.',
                'rejected' => 'Your Contributor access request was REJECTED. You may review your details and re-apply.',
                'suspended' => 'Your account is currently SUSPENDED. Please contact administrator support.',
                default => 'Your account status is: ' . ucfirst($user->status),
            },
        ])->withInput();
    }
}
