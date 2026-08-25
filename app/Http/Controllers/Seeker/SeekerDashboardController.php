<?php

namespace App\Http\Controllers\Seeker;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SeekerDashboardController extends Controller
{
    /**
     * Display the Seeker Dashboard view.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login', ['portal' => 'seeker']);
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isContributor()) {
            return redirect()->route('contributor.dashboard');
        }

        return view('seeker.dashboard', [
            'user' => $user,
        ]);
    }
}
