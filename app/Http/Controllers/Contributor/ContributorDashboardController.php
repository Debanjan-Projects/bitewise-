<?php

namespace App\Http\Controllers\Contributor;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContributorDashboardController extends Controller
{
    /**
     * Display the Contributor Dashboard view.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login', ['portal' => 'contributor']);
        }

        if (!$user->isContributor() && !$user->isAdmin()) {
            return redirect()->route('dashboard');
        }

        if ($user->isContributor() && !$user->isApproved()) {
            return redirect()->route('login', ['portal' => 'contributor'])->with('status_info', [
                'title' => 'Application Pending Review',
                'message' => 'Your contributor account application is currently under review by our culinary team.',
                'email' => $user->email,
            ]);
        }

        return view('contributor.dashboard', [
            'user' => $user,
        ]);
    }
}
