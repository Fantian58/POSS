<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        // Update schema untuk database yang sudah terlanjur migrate.
        // - MySQL: ubah ENUM agar mencakup role baru
        // - SQLite: rebuild table users untuk update CHECK constraint enum
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('superadmin','admin','leader_cashier','cashier','manager') NOT NULL DEFAULT 'cashier'");
            return;
        }

        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys=OFF');

            // Create new table with updated role constraint
            DB::statement(<<<'SQL'
CREATE TABLE users__new (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    email_verified_at DATETIME NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(255) NOT NULL CHECK (role IN ('superadmin','admin','leader_cashier','cashier','manager')) DEFAULT 'cashier',
    remember_token VARCHAR(100) NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);
SQL);

            // Copy data
            DB::statement(<<<'SQL'
INSERT INTO users__new (id, name, email, email_verified_at, password, role, remember_token, created_at, updated_at)
SELECT id, name, email, email_verified_at, password, role, remember_token, created_at, updated_at
FROM users;
SQL);

            // Swap tables
            DB::statement('DROP TABLE users');
            DB::statement('ALTER TABLE users__new RENAME TO users');

            // Recreate unique index on email
            DB::statement('CREATE UNIQUE INDEX users_email_unique ON users(email)');

            DB::statement('PRAGMA foreign_keys=ON');
        }
    }

    public function down(): void
    {
        // Tidak perlu rollback otomatis untuk perubahan enum/constraint.
    }
};

