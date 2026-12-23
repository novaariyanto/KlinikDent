<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Models\Branch;
use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;
use Spatie\Permission\Models\Role;

class DemoAccountSeeder extends Seeder
{
    /**
     * Pastikan akun login demo (owner, operator, dokter) ada dan aktif.
     * Password akun yang sudah ada tidak diubah.
     */
    public function run(): void
    {
        [$tenantId, $branchId] = $this->demoClinic();

        $roles = [
            'owner' => RoleName::Owner,
            'operator' => RoleName::ClinicOps,
            'dokter' => RoleName::Dentist,
        ];

        foreach ($roles as $key => $roleName) {
            $email = trim((string) config("demo.accounts.$key.email"));

            if ($email === '') {
                continue;
            }

            Role::findByName($roleName->value, 'web');

            $user = User::query()
                ->withoutGlobalScope(TenantScope::class)
                ->where('email', $email)
                ->first();

            if (! $user) {
                $user = new User;
                $user->forceFill([
                    'name' => (string) config("demo.accounts.$key.label", $key),
                    'email' => $email,
                    'password' => env('ADMIN_PASSWORD', 'password'),
                    'email_verified_at' => now(),
                ]);
            }

            $user->forceFill([
                'status' => UserStatus::Active,
                'tenant_id' => $user->tenant_id ?: $tenantId,
                'branch_id' => $user->branch_id ?: $branchId,
                'email_verified_at' => $user->email_verified_at ?: now(),
            ])->save();

            if (! $user->hasRole($roleName->value)) {
                $user->assignRole($roleName->value);
            }
        }
    }

    /**
     * @return array{0: int, 1: int|null}
     */
    protected function demoClinic(): array
    {
        $ownerEmail = trim((string) config('demo.accounts.owner.email'));

        $owner = $ownerEmail === ''
            ? null
            : User::query()
                ->withoutGlobalScope(TenantScope::class)
                ->where('email', $ownerEmail)
                ->first();

        if ($owner?->tenant_id) {
            return [(int) $owner->tenant_id, $owner->branch_id ? (int) $owner->branch_id : null];
        }

        $tenant = Tenant::query()->where('subdomain', 'klinik-a')->first();

        if (! $tenant) {
            throw new RuntimeException('Klinik demo tidak ditemukan. Akun owner demo atau tenant klinik-a harus ada.');
        }

        $branchId = Branch::query()
            ->withoutGlobalScope(TenantScope::class)
            ->where('tenant_id', $tenant->id)
            ->orderBy('id')
            ->value('id');

        return [(int) $tenant->id, $branchId ? (int) $branchId : null];
    }
}
