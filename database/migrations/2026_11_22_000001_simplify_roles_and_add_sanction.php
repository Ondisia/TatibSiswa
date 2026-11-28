<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('student_violations', 'sanction')) {
            Schema::table('student_violations', function (Blueprint $table) {
                $table->text('sanction')->nullable()->after('notes');
            });
        }

        if (DB::getDriverName() === 'sqlite') {
            $this->rebuildUsersSqlite();
        } else {
            DB::table('users')->where('role', 'guru')->update(['role' => 'staf_bk']);
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin','bk','staf_bk') NOT NULL DEFAULT 'staf_bk'");
        }

        DB::table('student_violations')->whereIn('status', ['pending', 'rejected'])->update([
            'status' => 'validated',
            'validated_by' => DB::raw('COALESCE(validated_by, reported_by)'),
            'validated_at' => DB::raw('COALESCE(validated_at, created_at)'),
        ]);
    }

    private function rebuildUsersSqlite(): void
    {
        DB::statement('PRAGMA foreign_keys=OFF');
        DB::statement("CREATE TABLE users_new (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            nip VARCHAR NOT NULL UNIQUE,
            name VARCHAR NOT NULL,
            email VARCHAR NULL,
            avatar VARCHAR NULL,
            phone VARCHAR NULL,
            gender VARCHAR NULL,
            position VARCHAR NULL,
            domisili TEXT NULL,
            password VARCHAR NOT NULL,
            role VARCHAR NOT NULL DEFAULT 'staf_bk' CHECK(role IN ('admin','bk','staf_bk')),
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            remember_token VARCHAR NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL
        )");
        DB::statement("INSERT INTO users_new (id,nip,name,email,avatar,phone,gender,position,domisili,password,role,is_active,remember_token,created_at,updated_at)
            SELECT id,nip,name,email,avatar,phone,gender,position,domisili,password,
                CASE WHEN role IN ('admin','bk','staf_bk') THEN role ELSE 'staf_bk' END,
                is_active,remember_token,created_at,updated_at FROM users");
        DB::statement('DROP TABLE users');
        DB::statement('ALTER TABLE users_new RENAME TO users');
        DB::statement('PRAGMA foreign_keys=ON');
    }

    public function down(): void
    {
        Schema::table('student_violations', function (Blueprint $table) {
            $table->dropColumn('sanction');
        });
        // role rebuild not reversed - data migration
    }
};
