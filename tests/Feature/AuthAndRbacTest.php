<?php
namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_dashboard_or_mahasiswa(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/mahasiswa')->assertRedirect('/login');
    }

    public function test_user_can_register_and_defaults_to_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'baru@stiki.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'baru@stiki.ac.id',
            'role' => 'user',
        ]);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'tester@stiki.ac.id',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $this->post('/login', [
            'email' => 'tester@stiki.ac.id',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_regular_user_can_read_mahasiswa_but_cannot_create_edit_or_delete(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $mahasiswa = Mahasiswa::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/mahasiswa')->assertOk();
        $this->actingAs($user)->get("/mahasiswa/{$mahasiswa->id}")->assertOk();

        $this->actingAs($user)->get('/mahasiswa/create')->assertForbidden();
        $this->actingAs($user)->post('/mahasiswa', [])->assertForbidden();
        $this->actingAs($user)->get("/mahasiswa/{$mahasiswa->id}/edit")->assertForbidden();
        $this->actingAs($user)->put("/mahasiswa/{$mahasiswa->id}", [])->assertForbidden();
        $this->actingAs($user)->delete("/mahasiswa/{$mahasiswa->id}")->assertForbidden();
    }

    public function test_authenticated_user_can_view_profile_with_name_nrp_and_prodi(): void
    {
        $user = User::factory()->create([
            'name' => "JOVAN NI'AM FAIRUZ ZAKY",
            'nrp' => '251111015',
            'prodi' => 'Informatika',
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get('/profil')
            ->assertOk()
            ->assertSee("JOVAN NI'AM FAIRUZ ZAKY")
            ->assertSee('251111015')
            ->assertSee('Informatika');
    }
}
