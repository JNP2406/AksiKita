<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredActivities = Activity::with('organizationProfile')
            ->where('status', 'published')
            ->whereHas('organizationProfile', function ($query) {
                $query->where('verification_status', 'approved')
                    ->where('is_suspended', false);
            })
            ->whereDate('activity_date', '>=', today())
            ->orderBy('activity_date', 'asc')
            ->take(6)
            ->get();

        return view('home', compact('featuredActivities'));
    }
}