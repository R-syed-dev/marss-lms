<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VolunteerTrainingCompletedController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $assignments = $user
            ->trainingAssignments()
            ->whereNotNull('completed_at')
            ->with([
                'training',
                'certificates' => fn ($q) => $q
                    ->where('kind', Certificate::KIND_EXTERNAL_PROOF)
                    ->orderByDesc('created_at'),
            ])
            ->orderByDesc('completed_at')
            ->paginate(15);

        return view('volunteer.training-completed.index', compact('assignments'));
    }
}
