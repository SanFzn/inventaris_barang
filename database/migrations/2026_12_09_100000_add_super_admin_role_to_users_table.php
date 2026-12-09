<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddSuperAdminRoleToUsersTable extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'karyawan', 'user', 'super_admin') NOT NULL");
        DB::table('users')
            ->where('email', 'admin@inventaris.local')
            ->where('role', 'admin')
            ->update(['role' => 'super_admin']);
    }

    public function down()
    {
        DB::table('users')
            ->where('role', 'super_admin')
            ->update(['role' => 'admin']);
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'karyawan', 'user') NOT NULL");
    }
}
