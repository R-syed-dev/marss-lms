<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Training;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalVolunteers = User::role('Volunteer')->count();
        $totalTrainings = Training::count();
        $pendingCertificates = Certificate::query()
            ->where('kind', Certificate::KIND_EXTERNAL_PROOF)
            ->where('status', Certificate::STATUS_PENDING)
            ->count();
        $recentRegistrations = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalVolunteers', 'totalTrainings', 'pendingCertificates', 'recentRegistrations'));
    }
}
