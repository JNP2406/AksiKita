<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $organizationProfile = $user->organizationProfile;

        abort_if(!$organizationProfile, 404);

        $activities = $organizationProfile
            ->activities()
            ->withCount([
                'applications',
                'applications as approved_applications_count' => function ($query) {
                    $query->whereIn('status', ['approved', 'completed']);
                }
            ])
            ->latest()
            ->paginate(10);

        $activities->getCollection()->load('reports');

        $totalActivities = $organizationProfile
            ->activities()
            ->count();

        $totalVolunteers = $organizationProfile
            ->activities()
            ->withCount([
                'applications as approved_volunteers_count' => function ($query) {
                    $query->whereIn('status', ['approved', 'completed']);
                }
            ])
            ->get()
            ->sum('approved_volunteers_count');

        return view('organization.dashboard', compact(
            'user',
            'organizationProfile',
            'activities',
            'totalActivities',
            'totalVolunteers'
        ));
    }
}