<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function test_only_the_admin_role_is_an_admin(): void
    {
        $this->assertTrue((new User(['role' => 'admin']))->isAdmin());
        $this->assertFalse((new User(['role' => 'landlord']))->isAdmin());
        $this->assertFalse((new User(['role' => 'student']))->isAdmin());
    }
}
