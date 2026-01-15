<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Plan;
use App\Models\Subscription;

class DashboardController extends Controller
{
    public function index()
    {
        
        $membersCount = Member::count();

        $plansCount = Plan::count();

        $activeSubscriptions = Subscription::where('status', 'active')->count();

        $latestMembers = Member::with('lastSubscription.plan')
                               ->latest()
                               ->take(5)
                               ->get();

        return view('dashboard', compact('membersCount', 'plansCount', 'activeSubscriptions', 'latestMembers'));
    }
}
