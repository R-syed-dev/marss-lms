<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $assignments = $user->trainingAssignments()->with(['training', 'progressRecords'])->get();
        $assignedTrainings = $assignments;
        $completedTrainings = $assignments->filter(fn ($a) => $a->isComplete());
        $pendingTrainings = $assignedTrainings->filter(fn ($a) => ! $a->isComplete());

        return view('volunteer.dashboard', [
            'assignedTrainings' => $assignedTrainings,
            'pendingTrainings' => $pendingTrainings,
            'completedTrainings' => $completedTrainings,
        ]);
    }
}
