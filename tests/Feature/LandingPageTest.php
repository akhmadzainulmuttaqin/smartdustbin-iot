<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_visitors_can_view_the_landing_page_and_registration_links(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Cleaner spaces.')
            ->assertSee(route('register'))
            ->assertSee(route('login'))
            ->assertSee('DEMO')
            ->assertSee('id="cara-kerja"', false);
    }

    public function test_login_form_keeps_csrf_and_credential_fields(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('name="email"', false)
            ->assertSee('autocomplete="current-password"', false)
            ->assertSee(route('password.request'));
    }

    public function test_authenticated_users_get_a_workspace_link(): void
    {
        $user = new User;
        $user->forceFill(['id' => 1, 'name' => 'Demo Admin', 'role' => 'admin', 'status' => 'approved']);

        $this->actingAs($user)->get('/')
            ->assertOk()
            ->assertSee('Open dashboard')
            ->assertSee(route('admin.profile'))
            ->assertSee(route('admin.profile.edit'));
    }

    public function test_workspaces_still_require_authentication(): void
    {
        foreach (['/admin/dashboard', '/staff/dashboard', '/super-admin/dashboard'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
    }
}
