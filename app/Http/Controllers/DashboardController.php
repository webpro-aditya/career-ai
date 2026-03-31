<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Cache dashboard data for 2 minutes per user
        $resumes = Cache::remember(
            "dashboard_resumes_{$user->id}",
            now()->addMinutes(2),
            fn () => $user->resumes()
                ->with(['latestAnalysis'])
                ->latest()
                ->get()
        );

        return view('dashboard', compact('resumes'));
    }
}
