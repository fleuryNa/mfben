<?php

namespace App\Modules\Site\Services;

use App\Modules\Site\Models\AccessLog;
use App\Modules\Site\Models\BackOfficeUser;
use App\Modules\Site\Models\BackOfficeProfile;
use Throwable;

class BackOfficeAccess
{
    public static function storageEnabled(): bool
    {
        return filter_var(env('portal.databaseEnabled', false), FILTER_VALIDATE_BOOLEAN);
    }

    public static function owner(): array
    {
        return [
            'id' => 0,
            'username' => strtolower(trim((string) env('portal.adminUsername', ''))),
            'password_hash' => (string) env('portal.adminPasswordHash', ''),
            'role' => 'admin',
            'active' => 1,
        ];
    }

    public static function authenticate(string $username, string $password): ?array
    {
        $owner = self::owner();
        $account = $username === $owner['username'] ? $owner : null;
        if ($account === null && self::storageEnabled()) {
            $account = (new BackOfficeUser())->where('username', $username)->first();
        }

        $hash = $account['password_hash'] ?? '';
        // Use a verification of comparable cost for an unknown username.
        $verified = password_verify($password, $hash !== '' ? $hash : '$2y$10$9T6xCf9VXexjDZLroZlnxeQ27AUVnHaI97KGBVX8A9XuAcKJpXFye');

        if (! $verified || $hash === '' || $username === '' || (int) $account['active'] !== 1
            || ! self::profileExists($account)) {
            return null;
        }

        return $account;
    }

    public static function start(array $account): void
    {
        session()->regenerate(true);
        session()->set('backoffice_identity', self::identity($account));
    }

    public static function current(): ?array
    {
        $identity = session()->get('backoffice_identity');
        if (! is_array($identity)) {
            return null;
        }

        $account = $identity['id'] === 0
            ? self::owner()
            : (self::storageEnabled() ? (new BackOfficeUser())->find($identity['id']) : null);
        if ($account === null || $account['username'] === '' || $account['password_hash'] === ''
            || (int) $account['active'] !== 1 || ! self::profileExists($account)
            || self::identity($account) !== $identity) {
            session()->remove('backoffice_identity');

            return null;
        }

        return ['id' => (int) $account['id'], 'username' => $account['username'], 'role' => $account['role']];
    }

    private static function profileExists(array $account): bool
    {
        return (int) $account['id'] === 0 || (new BackOfficeProfile())->find($account['role']) !== null;
    }

    public static function allows(?array $account, string $permission): bool
    {
        if ($account === null) {
            return false;
        }
        if ($account['id'] === 0) {
            return $account['role'] === 'admin';
        }

        return db_connect()->table('backoffice_profile_permissions')
            ->where('profile_code', $account['role'])->where('permission_code', $permission)
            ->countAllResults() > 0;
    }

    public static function destination(array $account): string
    {
        if ($account['role'] === 'admin') {
            return 'admin';
        }
        if (self::allows($account, 'audit.read')) {
            return 'admin/acces/journal';
        }

        return self::allows($account, 'portal.edit') ? 'admin/site' : 'admin';
    }

    public static function log(string $actor, string $event, string $target = ''): void
    {
        if (! self::storageEnabled()) {
            return;
        }
        try {
            (new AccessLog())->record($actor, $event, $target);
        } catch (Throwable $exception) {
            log_message('error', 'Journal des accès indisponible : {error}', ['error' => $exception->getMessage()]);
        }
    }

    private static function identity(array $account): array
    {
        return [
            'id' => (int) $account['id'],
            'username' => $account['username'],
            'role' => $account['role'],
            'fingerprint' => hash('sha256', $account['password_hash'] . ':' . ($account['session_version'] ?? '')),
        ];
    }
}
