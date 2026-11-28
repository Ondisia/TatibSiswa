<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('students', 'nisn')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropUnique(['nisn']);
                $table->dropColumn('nisn');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('students', 'nisn')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('nisn', 20)->nullable()->unique()->after('school_class_id');
            });
        }
    }
};
