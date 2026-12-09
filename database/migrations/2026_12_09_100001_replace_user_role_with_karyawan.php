<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ReplaceUserRoleWithKaryawan extends Migration
{
    public function up()
    {
        DB::table('users')
            ->where('role', 'user')
            ->update(['role' => 'karyawan']);

        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'karyawan', 'super_admin') NOT NULL");
    }

    public function down()
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'karyawan', 'user', 'super_admin') NOT NULL");
    }
}
