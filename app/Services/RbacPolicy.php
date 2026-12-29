<?php

namespace App\Services;

class RbacPolicy
{
    public static function roles(): array
    {
        return config('rbac.roles', []);
    }

    public static function roleInfo(?string $roleKey): ?array
    {
        if (! $roleKey) {
            return null;
        }

        return config("rbac.roles.{$roleKey}");
    }

    public static function homeRoute(?string $roleKey): string
    {
        return self::roleInfo($roleKey)['home_route'] ?? 'auth.login';
    }

    public static function isStaffRole(?string $roleKey): bool
    {
        return $roleKey !== null && $roleKey !== 'customer' && self::roleInfo($roleKey) !== null;
    }

    public static function actionFromMethod(string $method): string
    {
        return match (strtoupper($method)) {
            'GET', 'HEAD' => 'read',
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => 'read',
        };
    }

    public static function can(?string $roleKey, string $module, string $action = 'read'): bool
    {
        $role = self::roleInfo($roleKey);
        if (! $role) {
            return false;
        }

        $permissions = $role['permissions'] ?? [];
        if (! isset($permissions[$module])) {
            return false;
        }

        return in_array($action, $permissions[$module], true);
    }

    public static function canAccessModule(?string $roleKey, string $module): bool
    {
        return self::can($roleKey, $module, 'read');
    }
}
