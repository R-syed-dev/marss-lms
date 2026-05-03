<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\TrainingAssignment;
use App\Services\TrainingAssignmentCompletionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminCertificateController extends Controller
{
    public function approve(Certificate $certificate, TrainingAssignmentCompletionService $completionService): RedirectResponse
    {
        $reviewerId = Auth::id();

        $certificate->update([
            'status' => Certificate::STATUS_APPROVED,
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
            'rejection_reason' => null,
        ]);

        if ($certificate->kind === Certificate::KIND_EXTERNAL_PROOF && $certificate->training_assignment_id) {
            $assignment = TrainingAssignment::query()
                ->whereKey($certificate->training_assignment_id)
                ->where('user_id', $certificate->user_id)
                ->first();
            if ($assignment !== null) {
                $completionService->markCompleteFromExternalApproval($assignment);
            }
        }

        return redirect()->back()->with('success', 'Certificate approved.');
    }

    public function reject(Request $request, Certificate $certificate): RedirectResponse
    {
        $request->validate(['reason' => ['nullable', 'string', 'max:500']]);
        $reviewerId = Auth::id();

        $certificate->update([
            'status' => Certificate::STATUS_REJECTED,
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
            'rejection_reason' => $request->input('reason'),
        ]);

        return redirect()->back()->with('success', 'Certificate rejected.');
    }
}
