<?php

use App\Models\Certificate;
use App\Models\Training;
use Illuminate\Support\Facades\Artisan;

Artisan::command('certificates:prune-external-completion-duplicates', function (): void {
    $certificates = Certificate::query()
        ->where('kind', Certificate::KIND_APP_COMPLETION)
        ->whereHas('training', fn ($q) => $q->where('type', Training::TYPE_EXTERNAL_LINK))
        ->get();

    $count = $certificates->count();
    foreach ($certificates as $certificate) {
        $certificate->delete();
    }

    $this->info("Deleted {$count} duplicate completion certificate(s) for external-link trainings.");
})->purpose('Remove auto-generated completion PDF rows for external-link trainings (superseded by approved external proof)');
