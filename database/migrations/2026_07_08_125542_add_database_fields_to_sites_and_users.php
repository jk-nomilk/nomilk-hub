<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->string('database_host')->nullable()->default('localhost')->after('database_user');
            $table->text('database_password')->nullable()->after('database_host');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('database_gui')->nullable()->after('avatar_color');
        });
    }

    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn(['database_host', 'database_password']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('database_gui');
        });
    }
};
