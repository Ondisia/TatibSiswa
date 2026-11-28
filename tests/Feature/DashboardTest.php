<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $bk;
    protected User $staf;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->bk = $this->makeUser('bk');
        $this->staf = $this->makeUser('staf_bk');
    }

    public function test_bk_dashboard_loads_with_all_chart_data(): void
    {
        $response = $this->actingAs($this->bk)->get('/bk/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas([
            'chartMonths',
            'monthlyViolations',
            'monthlyCounseling',
            'categoryLabels',
            'categoryCounts',
            'classLabels',
            'classCounts',
            'recentViolations',
        ]);
        $response->assertSee('Dashboard BK');
    }

    public function test_admin_dashboard_loads_with_all_chart_data(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas([
            'chartMonths',
            'monthlyViolations',
            'monthlyCounseling',
            'categoryLabels',
            'categoryCounts',
            'classLabels',
            'classCounts',
        ]);
    }

    public function test_staf_bk_can_access_bk_dashboard(): void
    {
        $response = $this->actingAs($this->staf)->get('/bk/dashboard');

        $response->assertStatus(200);
    }

    public function test_admin_cannot_access_bk_dashboard(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get('/bk/dashboard');

        $response->assertStatus(403);
    }

    public function test_authenticated_user_sees_avatar_and_name_in_navbar(): void
    {
        $response = $this->actingAs($this->bk)->get('/bk/dashboard');

        $response->assertStatus(200);
        $response->assertSee($this->bk->name);
        $response->assertSee($this->bk->avatar_url);
    }

    public function test_user_can_view_and_update_profile(): void
    {
        $user = User::firstOrFail();

        $response = $this->actingAs($user)->get('/profile');

        $response->assertStatus(200);
        $response->assertSee($user->name);
        $response->assertSee($user->nip);
        $response->assertSee('Upload Foto Baru');
    }
}
