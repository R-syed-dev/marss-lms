<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->unsignedInteger('sort_order')->default(0);
            $table->longText('content')->nullable();
            $table->timestamps();
        });

        Schema::table('training_modules', function (Blueprint $table) {
            $table->foreignId('training_session_id')->nullable()->after('training_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('training_modules', function (Blueprint $table) {
            $table->dropForeign(['training_session_id']);
            $table->dropColumn('training_session_id');
        });

        Schema::dropIfExists('training_sessions');
    }
};
