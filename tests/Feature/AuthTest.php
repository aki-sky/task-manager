<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_displayed()
    {
        $response = $this->get('/login');


        $response->assertStatus(200);
    }

    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [

            'email' => 'test@example.com',

            'password' => 'password',

        ]);
        $response->assertRedirect();

        $this->assertAuthenticated();
    }

    public function test_user_cannot_login_with_wrong_password()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [

            'email' => 'test@example.com',

            'password' => 'wrong-password',

        ]);

        $response->assertSessionHasErrors();

        $this->assertGuest();
    }

    public function test_user_can_logout()
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/logout');

        $this->assertGuest();

        $response->assertRedirect('/');
    }

    public function test_guest_is_redirected_from_admin()
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
    }
}
