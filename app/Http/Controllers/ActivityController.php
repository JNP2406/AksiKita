<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $query = Activity::with('organizationProfile')
            ->where('status', 'published')
            ->whereHas('organizationProfile', function ($query) {
                $query->where('verification_status', 'approved')
                    ->where('is_suspended', false);
            });

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('date')) {
            $query->whereDate('activity_date', $request->date);
        }

        $activities = $query
            ->orderBy('activity_date', 'asc')
            ->paginate(9)
            ->withQueryString();

        $categories = Activity::where('status', 'published')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('activities.index', compact(
            'activities',
            'categories'
        ));
    }

    public function show(Activity $activity): View
    {
        $activity->loadMissing('organizationProfile');

        abort_if(
            $activity->status !== 'published'
            || $activity->organizationProfile->verification_status !== 'approved'
            || $activity->organizationProfile->is_suspended,
            404
        );

        $approvedCount = $activity->applications()
            ->whereIn('status', ['approved', 'completed'])
            ->count();

        $remainingQuota = max(0, $activity->quota - $approvedCount);

        $existingApplication = null;

        if (
            auth()->check()
            && auth()->user()->role === 'volunteer'
            && auth()->user()->volunteerProfile
        ) {
            $existingApplication = $activity->applications()
                ->where(
                    'volunteer_profile_id',
                    auth()->user()->volunteerProfile->id
                )
                ->first();
        }

        return view('activities.show', compact(
            'activity',
            'approvedCount',
            'remainingQuota',
            'existingApplication'
        ));
    }
}