<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ListJemaat;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index()
    {
        $totalJemaat = ListJemaat::count();
        $totalMale = ListJemaat::where('gender', 'pria')->count();
        $totalFemale = ListJemaat::where('gender', 'wanita')->count();

        $now = Carbon::now('UTC');

        // Young Members (0-18 years old)
        // Young Members (0-18 years)
        $youngMembers = ListJemaat::whereBetween('tanggal_lahir', [
            $now->copy()->subYears(18)->startOfYear(), // Start of 18 years ago
            $now->endOfDay()  // Today (end of the day)
        ])->count();

        // Adult Members (19-59 years)
        $adultMembers = ListJemaat::whereBetween('tanggal_lahir', [
            $now->copy()->subYears(59)->startOfYear(), // Start of 59 years ago
            $now->copy()->subYears(19)->endOfDay()  // End of 19 years ago
        ])->count();

        // Elderly Members (60+ years old) — Already working
        $elderlyMembers = ListJemaat::where(
            'tanggal_lahir',
            '<=',
            $now->copy()->subYears(60)->endOfYear() // 60+ years ago (end of that year)
        )->count();







        // Recent Registrations (last 2 days)
        $recentRegistrations = ListJemaat::where('created_at', '>=', Carbon::now()->subDays(2))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('home', compact(
            'totalJemaat',
            'totalMale',
            'totalFemale',
            'youngMembers',
            'adultMembers',
            'elderlyMembers',
            'recentRegistrations'
        ));
    }
}
