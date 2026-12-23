<?php

namespace App\Support;

use App\Enums\UserStatus;
use App\Models\Scopes\TenantScope;
use App\Models\User;
use Illuminate\Support\Collection;

class DemoAccounts
{
    public static function enabled(): bool
    {
        return (bool) config('demo.enabled', false);
    }

    /**
     * Akun demo yang siap dipakai (aktif & ada di database), di-key per role.
     *
     * @return Collection<string, array{key: string, email: string, label: string, icon: string, description: string}>
     */
    public static function available(): Collection
    {
        if (! self::enabled()) {
            return collect();
        }

        $accounts = collect(config('demo.accounts', []))
            ->filter(fn ($account) => is_array($account) && ! empty($account['email']));

        if ($accounts->isEmpty()) {
            return collect();
        }

        try {
            $activeEmails = User::query()
                ->withoutGlobalScope(TenantScope::class)
                ->whereIn('email', $accounts->pluck('email')->all())
                ->where('status', UserStatus::Active)
                ->pluck('email')
                ->all();
        } catch (\Throwable) {
            return collect();
        }

        return $accounts
            ->filter(fn ($account) => in_array($account['email'], $activeEmails, true))
            ->map(fn ($account, $key) => [
                'key' => (string) $key,
                'email' => (string) $account['email'],
                'label' => (string) ($account['label'] ?? $key),
                'icon' => (string) ($account['icon'] ?? 'bx-user'),
                'description' => (string) ($account['description'] ?? ''),
            ]);
    }

    public static function user(string $key): ?User
    {
        $account = self::available()->get($key);

        if (! $account) {
            return null;
        }

        return User::query()
            ->withoutGlobalScope(TenantScope::class)
            ->where('email', $account['email'])
            ->where('status', UserStatus::Active)
            ->first();
    }
}
