<?php

namespace App\Http\Controllers;

use App\Models\OrganizationProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\ActivityReport;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        
    $query = OrganizationProfile::query()
        ->where('verification_status', 'approved')
        ->where('is_suspended', false)
        ->withAvg('reviews', 'rating')
        ->withCount('reviews');

        if ($request->filled('search')) {
            $query->where('organization_name', 'like',
                '%' . $request->search . '%');
        }

        $organizations = $query
            ->orderBy('organization_name')
            ->paginate(9)
            ->withQueryString();

        return view('organizations.index', compact('organizations'));
    }

    
    public function show(OrganizationProfile $organization): View
    {
        abort_if(
            $organization->verification_status !== 'approved'
            || $organization->is_suspended,
            404
        );

        $organization->load([
            'reviews.activityApplication.volunteerProfile.user',
            'reviews.activityApplication.activity',
            'activities' => function ($query) {
                $query->where('status', 'published')
                    ->orderBy('activity_date');
            },
        ]);

        $organization->loadAvg('reviews', 'rating');
        $organization->loadCount('reviews');

        $publishedArticles = ActivityReport::query()
            ->where('status', 'published')
            ->whereHas('activity', function ($query) use ($organization) {
                $query->where(
                    'organization_profile_id',
                    $organization->id
                )->where('status', 'completed');
            })
            ->orderByDesc('published_at')
            ->get();

        return view('organizations.show', compact(
            'organization',
            'publishedArticles'
        ));
    }

    public function reviews(
        \App\Models\OrganizationProfile $organization
    ): \Illuminate\View\View {
        abort_if(
            $organization->verification_status !== 'approved'
            || $organization->is_suspended,
            404
        );

        $organization->loadAvg('reviews', 'rating');
        $organization->loadCount('reviews');

        $reviews = $organization->reviews()
            ->with([
                'activityApplication.volunteerProfile.user',
                'activityApplication.activity',
            ])
            ->latest()
            ->paginate(10);

        return view('organizations.reviews', compact(
            'organization',
            'reviews'
        ));
    }
}