<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_assignments', function (Blueprint $table) {
            $table->timestamp('completed_at')->nullable()->after('due_date');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->foreignId('training_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->foreignId('training_assignment_id')->nullable()->after('training_id')->constrained()->nullOnDelete();
            $table->string('kind', 32)->default('external_proof')->after('title');
            $table->string('original_filename')->nullable()->after('file_path');
        });

        Schema::table('training_progress', function (Blueprint $table) {
            $table->unique(['training_assignment_id', 'training_module_id'], 'training_progress_assignment_module_unique');
        });
    }

    public function down(): void
    {
        Schema::table('training_progress', function (Blueprint $table) {
            $table->dropUnique('training_progress_assignment_module_unique');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->dropForeign(['training_id']);
            $table->dropForeign(['training_assignment_id']);
            $table->dropColumn(['training_id', 'training_assignment_id', 'kind', 'original_filename']);
        });

        Schema::table('training_assignments', function (Blueprint $table) {
            $table->dropColumn('completed_at');
        });
    }
};
