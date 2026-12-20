<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AuthSecurityTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testLoginPageLoads(): void
    {
        $result = $this->get('/login');
        $result->assertStatus(200);
        $result->assertSee('Welcome Back');
    }

    public function testForgotPasswordPageLoads(): void
    {
        $result = $this->get('/forgot-password');
        $result->assertStatus(200);
        $result->assertSee('Forgot Password');
    }

    public function testChangePasswordRedirectsWhenGuest(): void
    {
        $result = $this->get('/change-password');
        $result->assertRedirectTo(site_url('login'));
    }

    public function testCashShiftsRedirectsWhenGuest(): void
    {
        $result = $this->get('/cash-shifts');
        $result->assertRedirectTo(site_url('login'));
    }
}
