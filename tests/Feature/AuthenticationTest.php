<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guests can access the public announcements page.
     */
    public function test_guests_can_view_announcements_index()
    {
        $response = $this->get('/announcements');
        $response->assertStatus(200);
    }

    /**
     * Test that guests are redirected from admin routes.
     */
    public function test_guests_cannot_view_admin_panel()
    {
        $response = $this->get('/admin/announcements');
        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    /**
     * Test that guest users can view the login form.
     */
    public function test_guests_can_view_login_page()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Administrative Login');
    }

    /**
     * Test successful authentication with valid credentials.
     */
    public function test_users_can_authenticate_with_valid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'admin@cpc.edu.ph',
            'password' => bcrypt('admin123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@cpc.edu.ph',
            'password' => 'admin123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('admin.announcements.index'));
    }

    /**
     * Test failed authentication due to wrong credentials.
     */
    public function test_users_cannot_authenticate_with_invalid_password()
    {
        $user = User::factory()->create([
            'email' => 'admin@cpc.edu.ph',
            'password' => bcrypt('admin123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@cpc.edu.ph',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    /**
     * Test successful logout.
     */
    public function test_users_can_logout()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('announcements.index'));
    }
}
