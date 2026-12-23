<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('super_admin', 'pengurus', 'pembina', 'anggota') NOT NULL DEFAULT 'anggota'");
            return;
        }

        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');

            DB::statement("
                CREATE TABLE users_new (
                    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                    name VARCHAR NOT NULL,
                    email VARCHAR NOT NULL,
                    email_verified_at DATETIME NULL,
                    password VARCHAR NOT NULL,
                    school_name VARCHAR NULL,
                    nip VARCHAR NULL,
                    role VARCHAR CHECK (role IN ('super_admin', 'pengurus', 'pembina', 'anggota')) NOT NULL DEFAULT 'anggota',
                    status VARCHAR CHECK (status IN ('pending', 'active', 'rejected')) NOT NULL DEFAULT 'pending',
                    avatar VARCHAR NULL,
                    remember_token VARCHAR NULL,
                    created_at DATETIME NULL,
                    updated_at DATETIME NULL
                )
            ");

            DB::statement('
                INSERT INTO users_new (id, name, email, email_verified_at, password, school_name, nip, role, status, avatar, remember_token, created_at, updated_at)
                SELECT id, name, email, email_verified_at, password, school_name, nip, role, status, avatar, remember_token, created_at, updated_at FROM users
            ');

            DB::statement('DROP TABLE users;');
            DB::statement('ALTER TABLE users_new RENAME TO users;');
            DB::statement('CREATE UNIQUE INDEX users_email_unique ON users (email);');
            DB::statement('CREATE INDEX users_role_index ON users (role);');
            DB::statement('CREATE INDEX users_status_index ON users (status);');

            DB::statement('PRAGMA foreign_keys = ON;');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::table('users')->where('role', 'pembina')->update(['role' => 'pengurus']);
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('super_admin', 'pengurus', 'anggota') NOT NULL DEFAULT 'anggota'");
        }
    }
};
