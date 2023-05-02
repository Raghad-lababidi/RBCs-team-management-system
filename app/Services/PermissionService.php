<?php

namespace App\Services;

use Spatie\Permission\Models\Permission;

/**
 * Class PermissionService
 * @package App\Services
 */
class PermissionService
{
    public static function all()
    {
        $data = [];

        $permissions = Permission::select('id', 'name')->get();
        $data = $permissions;

        return $data;
    }
}
