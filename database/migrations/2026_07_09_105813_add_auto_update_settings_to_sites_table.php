<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->boolean('auto_update_core')->default(true)->after('auto_update');
            $table->boolean('auto_update_plugins')->default(true)->after('auto_update_core');
            $table->boolean('auto_update_themes')->default(false)->after('auto_update_plugins');
            $table->string('auto_update_schedule')->default('daily')->after('auto_update_themes');
        });
    }

    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn(['auto_update_core', 'auto_update_plugins', 'auto_update_themes', 'auto_update_schedule']);
        });
    }
};
