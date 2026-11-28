<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_create_user_form_shows_default_initial_password(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get(route('admin.users.create'));

        $response->assertStatus(200);
        $response->assertSee('name="password"', false);
        $response->assertSee('value="'.config('accounts.default_password').'"', false);
    }

    public function test_admin_can_create_staf_bk_that_logs_in_with_default_password(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'nip' => '199405062017022005',
            'name' => 'Rangga Mahendra, S.Pd',
            'email' => 'rangga@sekolah.sch.id',
            'role' => 'staf_bk',
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $user = User::where('nip', '199405062017022005')->firstOrFail();
        $this->assertTrue($user->isBK());
        $this->assertTrue($user->isStafBK());
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('password123', $user->password));

        $this->post('/logout');
        $login = $this->post('/login', [
            'nip' => '199405062017022005',
            'password' => 'password123',
        ]);

        $login->assertRedirect(route('bk.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_can_set_custom_initial_password_for_new_user(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'nip' => '199405072017022006',
            'name' => 'Sinta Permata, S.Pd',
            'role' => 'staf_bk',
            'password' => 'rahasia123',
        ]);

        $response->assertSessionHas('success');
        $user = User::where('nip', '199405072017022006')->firstOrFail();
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertFalse(Hash::check('password123', $user->password));
    }

    public function test_reset_password_restores_default_password_and_user_can_login(): void
    {
        $admin = User::where('role', 'admin')->first();
        $staf = User::where('nip', '199405062017022005')->first();

        if (! $staf) {
            $this->actingAs($admin)->post(route('admin.users.store'), [
                'nip' => '199405062017022005',
                'name' => 'Rangga Mahendra, S.Pd',
                'role' => 'staf_bk',
            ]);
            $staf = User::where('nip', '199405062017022005')->firstOrFail();
        }

        $staf->update(['password' => Hash::make('kata-sandi-lama')]);

        $response = $this->actingAs($admin)->post(route('admin.users.reset-password', $staf));
        $response->assertSessionHas('success');

        $staf->refresh();
        $this->assertTrue(Hash::check('password123', $staf->password));

        $this->post('/logout');
        $this->post('/login', [
            'nip' => $staf->nip,
            'password' => 'password123',
        ])->assertRedirect(route('bk.dashboard'));
    }
}
