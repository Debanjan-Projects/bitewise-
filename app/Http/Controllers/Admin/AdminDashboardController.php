<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the Admin Dashboard view.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (!Auth::user() || !Auth::user()->isAdmin()) {
            return redirect()->route('dashboard');
        }

        return view('admin.dashboard');
    }

    /**
     * Get real-time stats and data for the Admin Dashboard.
     */
    public function getData(): JsonResponse
    {
        $pendingCount = AccessRequest::where('status', 'pending')->count();
        $approvedCount = AccessRequest::where('status', 'approved')->count();
        $rejectedCount = AccessRequest::where('status', 'rejected')->count();
        $totalRequests = AccessRequest::count();

        $activeContributors = User::where('role', 'contributor')->where('status', 'approved')->count();
        $suspendedContributors = User::where('role', 'contributor')->where('status', 'suspended')->count();
        $totalContributors = User::where('role', 'contributor')->count();
        $totalSeekers = User::where('role', 'seeker')->count();

        $requests = AccessRequest::with('user')
            ->orderBy('submitted_at', 'desc')
            ->get()
            ->map(function ($req) {
                return [
                    'id' => $req->id,
                    'user_id' => $req->user_id,
                    'name' => $req->user ? $req->user->name : 'Unknown User',
                    'email' => $req->user ? $req->user->email : 'N/A',
                    'specialty' => $req->user ? ($req->user->specialty ?? 'General Food Enthusiast') : 'N/A',
                    'bio' => $req->user ? ($req->user->bio ?? 'No purpose/bio provided.') : 'N/A',
                    'status' => $req->status,
                    'submitted' => $req->submitted_at ? $req->submitted_at->toIso8601String() : $req->created_at->toIso8601String(),
                    'reviewed_at' => $req->reviewed_at ? $req->reviewed_at->toIso8601String() : null,
                    'rejection_reason' => $req->rejection_reason,
                ];
            });

        $contributors = User::where('role', 'contributor')
            ->whereIn('status', ['approved', 'suspended'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($c) {
                return [
                    'id' => $c->id,
                    'name' => $c->name,
                    'email' => $c->email,
                    'specialty' => $c->specialty ?? 'Recipe Creator & Diet Planner',
                    'bio' => $c->bio ?? 'Passionate about sharing nutritious culinary creations.',
                    'status' => $c->status,
                    'joined' => $c->created_at ? $c->created_at->toIso8601String() : null,
                    'recipes_count' => 0,
                    'diet_plans_count' => 0,
                    'followers_count' => 0,
                ];
            });

        $recentActivities = AccessRequest::with('user')
            ->orderBy('updated_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($item) {
                $time = $item->updated_at ? $item->updated_at->diffForHumans() : 'Recently';
                $name = $item->user ? $item->user->name : 'User #' . $item->user_id;

                if ($item->status === 'approved') {
                    $text = "Approved Contributor request for <strong>{$name}</strong>";
                } elseif ($item->status === 'rejected') {
                    $text = "Rejected Contributor request for <strong>{$name}</strong>";
                } else {
                    $text = "New Contributor application submitted by <strong>{$name}</strong>";
                }

                return [
                    'type' => $item->status,
                    'text' => $text,
                    'time' => $time,
                ];
            });

        return response()->json([
            'stats' => [
                'totalRequests' => $totalRequests,
                'pendingRequests' => $pendingCount,
                'approvedRequests' => $approvedCount,
                'rejectedRequests' => $rejectedCount,
                'activeContributors' => $activeContributors,
                'suspendedContributors' => $suspendedContributors,
                'totalContributors' => $totalContributors,
                'totalSeekers' => $totalSeekers,
            ],
            'requests' => $requests,
            'contributors' => $contributors,
            'activities' => $recentActivities,
            'admin' => [
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ],
        ]);
    }

    /**
     * Approve a pending Contributor access request.
     */
    public function approveRequest(Request $request, int $id): JsonResponse
    {
        $accessRequest = AccessRequest::findOrFail($id);
        $accessRequest->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'rejection_reason' => null,
        ]);

        if ($accessRequest->user) {
            $accessRequest->user->update([
                'status' => 'approved',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => "Access request for {$accessRequest->user->name} has been approved successfully.",
        ]);
    }

    /**
     * Reject a pending Contributor access request.
     */
    public function rejectRequest(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'reason' => 'nullable|string|max:1000',
        ]);

        $accessRequest = AccessRequest::findOrFail($id);
        $accessRequest->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'rejection_reason' => $request->input('reason', 'Application did not meet the criteria at this time.'),
        ]);

        if ($accessRequest->user) {
            $accessRequest->user->update([
                'status' => 'rejected',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => "Access request for {$accessRequest->user->name} has been rejected.",
        ]);
    }

    /**
     * Suspend an approved Contributor account.
     */
    public function suspendContributor(Request $request, int $id): JsonResponse
    {
        $user = User::where('role', 'contributor')->findOrFail($id);
        $user->update([
            'status' => 'suspended',
        ]);

        return response()->json([
            'success' => true,
            'message' => "Contributor {$user->name} has been suspended.",
        ]);
    }

    /**
     * Reactivate a suspended Contributor account.
     */
    public function reactivateContributor(Request $request, int $id): JsonResponse
    {
        $user = User::where('role', 'contributor')->findOrFail($id);
        $user->update([
            'status' => 'approved',
        ]);

        return response()->json([
            'success' => true,
            'message' => "Contributor {$user->name} has been reactivated successfully.",
        ]);
    }
}
