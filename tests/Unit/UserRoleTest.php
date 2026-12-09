<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public function test_super_admin_has_admin_access(): void
    {
        $superAdmin = new User(['role' => 'super_admin']);

        $this->assertTrue($superAdmin->isAdmin());
        $this->assertTrue($superAdmin->isSuperAdmin());
    }

    public function test_only_super_admin_can_assign_admin_role_to_new_accounts(): void
    {
        $admin = new User(['role' => 'admin']);
        $superAdmin = new User(['role' => 'super_admin']);
        $existingAdmin = new User(['role' => 'admin']);

        $this->assertSame(['karyawan'], $admin->assignableRoles());
        $this->assertSame(['karyawan', 'admin'], $admin->assignableRoles($existingAdmin));
        $this->assertSame(['karyawan', 'admin'], $superAdmin->assignableRoles());
        $this->assertSame(
            ['karyawan', 'admin', 'super_admin'],
            $superAdmin->assignableRoles(new User(['role' => 'super_admin']))
        );
    }
}
