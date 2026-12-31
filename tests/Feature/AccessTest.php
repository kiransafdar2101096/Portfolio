<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    private array $setup = [
        'setup_key' => 'test-setup-key-123',
        'email' => 'me@example.com',
        'password' => 'a-long-password',
        'password_confirmation' => 'a-long-password',
    ];

    public function test_guests_are_sent_to_login(): void
    {
        foreach (['/admin', '/admin/projects', '/admin/projects/create', '/admin/account'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
        $this->put('/admin', [])->assertRedirect('/admin/login');
        $this->delete('/admin/projects/1')->assertRedirect('/admin/login');
    }

    public function test_setup_needs_the_key_and_closes_afterwards(): void
    {
        $this->post('/admin/setup', ['setup_key' => 'wrong'] + $this->setup)->assertSessionHasErrors('setup_key');
        $this->assertSame(0, User::count());

        $this->post('/admin/setup', $this->setup)->assertRedirect('/admin');
        $this->assertAuthenticated();
        $this->assertSame(3, Project::count());

        $this->post('/admin/logout');
        $this->get('/admin/setup')->assertRedirect('/admin/login');
        $this->post('/admin/setup', ['email' => 'other@example.com'] + $this->setup)->assertRedirect('/admin/login');
        $this->assertSame(1, User::count());
    }

    public function test_login_works_and_blocks_after_five_wrong_tries(): void
    {
        User::create(['name' => 'Admin', 'email' => 'me@example.com', 'password' => 'a-long-password']);
        $good = ['email' => 'me@example.com', 'password' => 'a-long-password'];

        $this->post('/admin/login', $good)->assertRedirect('/admin');
        $this->post('/admin/logout')->assertRedirect('/admin/login');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['password' => 'nope'] + $good)->assertSessionHasErrors('email');
        }
        $this->post('/admin/login', $good)->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_changing_the_password_needs_the_current_one(): void
    {
        $user = User::create(['name' => 'Admin', 'email' => 'me@example.com', 'password' => 'a-long-password']);
        $new = ['email' => 'new@example.com', 'password' => 'another-password', 'password_confirmation' => 'another-password'];

        $this->actingAs($user)->put('/admin/account', $new + ['current_password' => 'wrong'])->assertSessionHasErrors('current_password');
        $this->put('/admin/account', $new + ['current_password' => 'a-long-password'])->assertSessionHasNoErrors();
        $this->get('/admin')->assertOk();
        $this->post('/admin/logout');
        $this->post('/admin/login', ['email' => 'new@example.com', 'password' => 'another-password'])->assertRedirect('/admin');
    }

    public function test_site_stays_up_without_tables(): void
    {
        Schema::drop('settings');
        $this->get('/')->assertOk()->assertSee('LUXE Fashion Store');
    }
}
