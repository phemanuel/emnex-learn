<?php
namespace App\Services\Authorization;

/** Internal identifier; never derive an existing role's identity from a renamed label. */
final class RoleCode
{
    public static function base(string $name): string
    {
        $code = trim(preg_replace('/[^a-z0-9]+/', '_', strtolower($name)), '_');
        if ($code === '') $code = 'role';
        if (preg_match('/^[0-9]/', $code)) $code = 'role_'.$code;
        return rtrim(substr($code, 0, 80), '_');
    }

    /** Call inside the existing role-creation transaction with current locked codes. */
    public static function generate(string $name, iterable $existing): string
    {
        $used = ['super_admin'=>true, 'organisation_owner'=>true];
        foreach ($existing as $code) $used[strtolower((string)$code)] = true;
        $base = self::base($name);
        $candidate = $base;
        for ($i = 2; isset($used[$candidate]); $i++) {
            $suffix = '_'.$i;
            $candidate = rtrim(substr($base, 0, 80-strlen($suffix)), '_').$suffix;
        }
        return $candidate;
    }
}
