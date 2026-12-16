<?php

namespace Tests\Feature;

use App\Models\Masukan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasukanTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_user_and_logs_them_in(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Pelanggan',
            'email' => 'pelanggan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('beranda'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'pelanggan@example.com',
            'role' => 'user',
        ]);
    }

    public function test_feedback_is_saved_with_new_status(): void
    {
        $response = $this->post(route('masukan.store'), [
            'nama' => 'Pelanggan',
            'rating' => 5,
            'isi' => 'Pelayanannya ramah.',
        ]);

        $response->assertRedirect(route('masukan.create'));
        $this->assertDatabaseHas('masukan', [
            'nama' => 'Pelanggan',
            'rating' => 5,
            'isi' => 'Pelayanannya ramah.',
            'status' => 'baru',
        ]);
    }

    public function test_only_admins_can_manage_feedback_and_admin_actions_are_recorded(): void
    {
        $feedback = Masukan::create([
            'rating' => 4,
            'isi' => 'Masukan uji.',
            'status' => 'baru',
        ]);
        $user = User::create([
            'name' => 'Pelanggan',
            'email' => 'pelanggan@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get(route('admin.masukan.index'))
            ->assertForbidden();

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.masukan.index', ['status' => 'baru']))
            ->assertOk()
            ->assertSee('Masukan uji.');

        $this->patch(route('admin.masukan.status', $feedback), [
            'status' => 'selesai',
        ])->assertRedirect();

        $this->assertDatabaseHas('masukan', [
            'id' => $feedback->id,
            'status' => 'selesai',
            'ditangani_oleh' => $admin->id,
        ]);

        $this->delete(route('admin.masukan.destroy', $feedback))
            ->assertRedirect();

        $this->assertDatabaseMissing('masukan', ['id' => $feedback->id]);
    }
}
