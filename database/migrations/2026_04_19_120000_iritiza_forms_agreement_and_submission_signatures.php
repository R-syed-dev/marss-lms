<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forms', function (Blueprint $table) {
            $table->longText('agreement_text')->nullable()->after('description');
        });

        Schema::table('form_submissions', function (Blueprint $table) {
            $table->string('volunteer_signature_path')->nullable()->after('data');
            $table->string('admin_signature_path')->nullable()->after('volunteer_signature_path');
            $table->timestamp('submitted_at')->nullable()->after('status');
        });

        Schema::table('form_submissions', function (Blueprint $table) {
            $table->string('status')->default('draft')->change();
        });

        Schema::table('form_submissions', function (Blueprint $table) {
            $table->unique(['form_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::table('form_submissions', function (Blueprint $table) {
            $table->dropUnique(['form_id', 'user_id']);
        });

        Schema::table('form_submissions', function (Blueprint $table) {
            $table->string('status')->default('submitted')->change();
        });

        Schema::table('form_submissions', function (Blueprint $table) {
            $table->dropColumn(['volunteer_signature_path', 'admin_signature_path', 'submitted_at']);
        });

        Schema::table('forms', function (Blueprint $table) {
            $table->dropColumn('agreement_text');
        });
    }
};
