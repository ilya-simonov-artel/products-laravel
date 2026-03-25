<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserJwtTest extends TestCase
{
    public function testGetJwtIdentifier(): void
    {
        $user = new \App\Models\User();
        $user->setAttribute('id', 123);
        $this->assertEquals(123, $user->getJWTIdentifier());
    }

    public function testGetJwtCustomClaims(): void
    {
        $user = new User();
        $this->assertEquals([], $user->getJWTCustomClaims());
    }
}
