<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A guest who opens the home page is sent to the login page.
     */
    public function test_home_page_redirects_guests_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    /**
     * The login page loads (FR-01).
     */
    public function test_login_page_loads(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Welcome Back')
            ->assertSee('Log in to your account');
    }
}
