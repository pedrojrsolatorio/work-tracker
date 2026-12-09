<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_sessions', function (Blueprint $table) {
            $table->renameColumn('worked_minutes', 'worked_seconds');
            $table->renameColumn('target_minutes', 'target_seconds');
        });

        Schema::table('time_logs', function (Blueprint $table) {
            $table->renameColumn('duration_minutes', 'duration_seconds');
        });

        DB::statement('UPDATE work_sessions SET worked_seconds = worked_seconds * 60, target_seconds = target_seconds * 60');
        DB::statement('UPDATE time_logs SET duration_seconds = duration_seconds * 60 WHERE duration_seconds IS NOT NULL');
    }

    public function down(): void
    {
        DB::statement('UPDATE work_sessions SET worked_seconds = FLOOR(worked_seconds / 60), target_seconds = FLOOR(target_seconds / 60)');
        DB::statement('UPDATE time_logs SET duration_seconds = FLOOR(duration_seconds / 60) WHERE duration_seconds IS NOT NULL');

        Schema::table('work_sessions', function (Blueprint $table) {
            $table->renameColumn('worked_seconds', 'worked_minutes');
            $table->renameColumn('target_seconds', 'target_minutes');
        });

        Schema::table('time_logs', function (Blueprint $table) {
            $table->renameColumn('duration_seconds', 'duration_minutes');
        });
    }
};
