<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\OrganizationProfile;
use App\Models\OrganizationReport;
use App\Models\ActivityReport;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalVolunteers = User::where('role', 'volunteer')->count();

        $totalOrganizations = User::where('role', 'organization')->count();

        $pendingOrganizations = OrganizationProfile::where(
            'verification_status',
            'pending'
        )->count();

        $pendingReports = OrganizationReport::where(
            'status',
            'pending'
        )->count();

        $publishedReports = ActivityReport::where(
            'status',
            'published'
        )->count();

        $monthlyReports = collect(range(1, 12))->map(function ($month) {
            return [
                'month' => Carbon::create(null, $month, 1)
                    ->locale('id')
                    ->translatedFormat('F'),

                'total' => ActivityReport::where('status', 'published')
                    ->whereYear('published_at', now()->year)
                    ->whereMonth('published_at', $month)
                    ->count(),
            ];
        });

        return view('admin.dashboard', compact(
            'totalVolunteers',
            'totalOrganizations',
            'pendingOrganizations',
            'pendingReports',
            'publishedReports',
            'monthlyReports'
        ));
    }
}