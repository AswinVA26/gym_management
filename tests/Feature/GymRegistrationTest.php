<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use App\Services\TenantService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GymRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_offers_gym_signup_when_platform_is_ready(): void
    {
        $this->makeSuperAdmin();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('I want to create a new gym')
            ->assertSee('data-gym-signup-form', false)
            ->assertSee('data-provision-overlay', false)
            ->assertSee('Create gym &amp; start free trial', false);
    }

    public function test_guest_can_register_a_gym_on_a_seven_day_trial(): void
    {
        $this->makeSuperAdmin();

        $this->post(route('register.gym'), [
            'gym_owner_name' => 'Riley Owner',
            'gym_owner_email' => 'riley@example.com',
            'gym_password' => 'secretpass123',
            'gym_password_confirmation' => 'secretpass123',
            'gym_name' => 'Riley Strength',
            'gym_slug' => 'riley-strength',
        ])->assertRedirect(route('app.dashboard'));

        $this->assertAuthenticated();

        $tenant = Tenant::where('slug', 'rileystrength')->firstOrFail();
        $this->tenantDatabasePaths[] = $tenant->db_name;

        $this->assertSame(Tenant::STATUS_PENDING, $tenant->status);
        $this->assertNotNull($tenant->trial_ends_at);
        $this->assertTrue($tenant->trial_ends_at->greaterThan(now()->addDays(6)));
        $this->assertTrue($tenant->trial_ends_at->lessThan(now()->addDays(8)));

        $admin = User::where('email', 'riley@example.com')->firstOrFail();
        $this->assertTrue($admin->isGymAdmin());
        $this->assertSame($tenant->id, $admin->tenant_id);

        $this->get(route('app.dashboard'))->assertOk();
    }

    public function test_ajax_gym_registration_returns_a_dashboard_redirect(): void
    {
        $this->makeSuperAdmin();

        $this->postJson(route('register.gym'), [
            'gym_owner_name' => 'Riley Owner',
            'gym_owner_email' => 'ajax-riley@example.com',
            'gym_password' => 'secretpass123',
            'gym_password_confirmation' => 'secretpass123',
            'gym_name' => 'Ajax Strength',
            'gym_slug' => 'ajaxstrength',
        ])->assertOk()->assertJson([
            'redirect' => route('app.dashboard'),
        ]);

        $this->assertAuthenticated();

        $tenant = Tenant::where('slug', 'ajaxstrength')->firstOrFail();
        $this->tenantDatabasePaths[] = $tenant->db_name;

        $this->assertSame(Tenant::STATUS_PENDING, $tenant->status);
    }

    public function test_platform_admin_can_approve_a_pending_gym_during_the_trial(): void
    {
        $owner = $this->makeSuperAdmin();

        $tenant = app(TenantService::class)->create([
            'name' => 'Pending Gym',
            'slug' => 'pendinggym',
            'status' => Tenant::STATUS_PENDING,
        ]);

        $this->tenantDatabasePaths[] = $tenant->db_name;

        $this->assertTrue($tenant->isTrialing());
        $this->assertNotNull($tenant->trial_ends_at);

        $this->actingAs($owner)
            ->post(route('platform.tenants.approve', $tenant))
            ->assertRedirect(route('platform.tenants.index'));

        $tenant->refresh();

        $this->assertSame(Tenant::STATUS_ACTIVE, $tenant->status);
        $this->assertNull($tenant->trial_ends_at);
        $this->assertTrue($tenant->canAccess());
    }

    public function test_staff_cannot_login_after_the_free_trial_expires(): void
    {
        $tenant = app(TenantService::class)->create([
            'name' => 'Expired Gym',
            'slug' => 'expiredgym',
            'status' => Tenant::STATUS_PENDING,
            'trial_ends_at' => now()->subDay(),
        ]);

        $this->tenantDatabasePaths[] = $tenant->db_name;

        $admin = $this->gymAdminFor($tenant);
        $admin->forceFill(['email' => 'expired@example.com'])->save();

        $this->post(route('login.attempt'), [
            'email' => 'expired@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($admin)
            ->get(route('app.dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
