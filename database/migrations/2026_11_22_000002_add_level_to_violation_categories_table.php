<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('violation_categories', 'level')) {
            Schema::table('violation_categories', function (Blueprint $table) {
                $table->string('level', 20)->default('ringan')->after('points');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('violation_categories', 'level')) {
            Schema::table('violation_categories', function (Blueprint $table) {
                $table->dropColumn('level');
            });
        }
    }
};
