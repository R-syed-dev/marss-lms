<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('trainings')
            ->whereIn('type', ['video', 'ppt_pdf'])
            ->update(['type' => 'internal']);
    }

    public function down(): void
    {
        // Cannot restore which rows were video vs ppt_pdf; revert all internal to video.
        DB::table('trainings')
            ->where('type', 'internal')
            ->update(['type' => 'video']);
    }
};
