<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicantDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Menghitung seluruh lamaran pengguna
        $applications = Application::where('user_id', $user->id);

        $totalApplications = (clone $applications)->count();

        $waitingApplications = (clone $applications)
            ->where('status', 'baru')
            ->count();

        $interviewApplications = (clone $applications)
            ->where('status', 'wawancara')
            ->count();

        $acceptedApplications = (clone $applications)
            ->where('status', 'diterima')
            ->count();

        // Mengambil 6 lowongan terbaru yang masih aktif
        $recentJobs = JobPost::with('business.category')
            ->where('status', 'aktif')
            ->where('expires_at', '>', now())
            ->whereHas('business')
            ->latest()
            ->take(6)
            ->get();

        return view('pencari.dashboard', compact(
            'user',
            'totalApplications',
            'waitingApplications',
            'interviewApplications',
            'acceptedApplications',
            'recentJobs'
        ));
    }
}
