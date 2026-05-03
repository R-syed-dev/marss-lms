<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Training;
use App\Models\TrainingAssignment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTrainingCompletedController extends Controller
{
    public function index(Request $request): View
    {
        $assignments = TrainingAssignment::query()
            ->where(function ($q): void {
                $q->whereNotNull('completed_at')
                    ->orWhere(function ($q2): void {
                        $q2->whereHas('training', fn ($t) => $t->where('type', Training::TYPE_EXTERNAL_LINK))
                            ->whereHas('certificates', function ($c): void {
                                $c->where('kind', Certificate::KIND_EXTERNAL_PROOF)
                                    ->where('status', Certificate::STATUS_PENDING);
                            });
                    });
            })
            ->with([
                'user',
                'training',
                'certificates' => fn ($q) => $q
                    ->where('kind', Certificate::KIND_EXTERNAL_PROOF)
                    ->orderByDesc('created_at'),
            ])
            ->orderByRaw('case when completed_at is null then 0 else 1 end')
            ->orderByDesc('completed_at')
            ->paginate(15);

        return view('admin.training-completed.index', compact('assignments'));
    }
}
