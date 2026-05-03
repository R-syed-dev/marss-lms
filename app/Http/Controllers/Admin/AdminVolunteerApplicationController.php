<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VolunteerApplication;
use App\Support\VolunteerRegistrationDefinition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminVolunteerApplicationController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', VolunteerApplication::class);

        $query = VolunteerApplication::query()
            ->with('user')
            ->where('status', VolunteerApplication::STATUS_SUBMITTED)
            ->latest();

        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->whereHas('user', fn ($uq) => $uq->where('name', 'like', $q)->orWhere('email', 'like', $q));
        }

        $applications = $query->paginate(20)->withQueryString();

        return view('admin.volunteer-registrations.index', compact('applications'));
    }

    public function show(VolunteerApplication $volunteer_application): View
    {
        Gate::authorize('view', $volunteer_application);

        $volunteer_application->load('user');
        $fields = VolunteerRegistrationDefinition::fields();

        return view('admin.volunteer-registrations.show', compact('volunteer_application', 'fields'));
    }
}
