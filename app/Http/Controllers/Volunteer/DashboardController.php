<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $volunteerProfile = $user->volunteerProfile;

        abort_if(!$volunteerProfile, 403);

        $applications = $volunteerProfile
            ->applications()
            ->with([
                'activity.organizationProfile',
                'organizationReview',
            ])
            ->latest()
            ->paginate(10);

        return view('volunteer.dashboard', compact(
            'user',
            'volunteerProfile',
            'applications'
        ));
    }
}