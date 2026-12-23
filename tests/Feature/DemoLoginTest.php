<?php

namespace Tests\Feature;

use App\Enums\UserStatus;
use App\Models\User;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\TenantSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            TenantSeeder::class,
            UserSeeder::class,
            MenuSeeder::class,
        ]);
    }

    public function test_login_and_landing_show_demo_roles(): void
    {
        foreach ([route('login'), route('home')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Masuk sebagai Owner Klinik')
                ->assertSee('Masuk sebagai Operator Klinik')
                ->assertSee('Masuk sebagai Dokter Gigi')
                ->assertSee(route('login.demo', 'owner'), false);
        }
    }

    public function test_each_demo_role_can_sign_in_with_one_click(): void
    {
        $cases = [
            'owner' => 'owner@klinikdent.test',
            'operator' => 'ops@klinikdent.test',
            'dokter' => 'dentist@klinikdent.test',
        ];

        foreach ($cases as $role => $email) {
            $this->post(route('login.demo', $role))->assertRedirect(route('dashboard'));
            $this->assertAuthenticatedAs(User::query()->withoutGlobalScopes()->where('email', $email)->first());

            $this->get(route('dashboard'))->assertOk();

            $this->post(route('logout'));
            $this->assertGuest();
        }
    }

    public function test_unknown_role_is_rejected(): void
    {
        $this->post(route('login.demo', 'auditor'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_inactive_demo_account_is_hidden_and_blocked(): void
    {
        User::query()->withoutGlobalScopes()->where('email', 'ops@klinikdent.test')
            ->update(['status' => UserStatus::Inactive]);

        $this->get(route('login'))->assertOk()->assertDontSee('Masuk sebagai Operator Klinik');
        $this->post(route('login.demo', 'operator'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_demo_login_can_be_disabled(): void
    {
        config(['demo.enabled' => false]);

        $this->get(route('login'))->assertOk()->assertDontSee('Masuk sebagai');
        $this->get(route('home'))->assertOk()->assertDontSee('uji-coba');
        $this->post(route('login.demo', 'owner'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
