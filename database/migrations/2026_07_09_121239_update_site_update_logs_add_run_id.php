<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_update_logs', function (Blueprint $table) {
            $table->foreignId('site_update_run_id')->nullable()->constrained()->nullOnDelete()->after('site_id');
            $table->dropColumn(['started_at', 'completed_at']);
        });
    }

    public function down(): void
    {
        Schema::table('site_update_logs', function (Blueprint $table) {
            $table->dropForeign(['site_update_run_id']);
            $table->dropColumn('site_update_run_id');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
        });
    }
};
