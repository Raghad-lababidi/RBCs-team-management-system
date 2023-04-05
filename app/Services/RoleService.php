<?php

namespace App\Services;

/**
 * Class RoleService
 * @package App\Services
 */
class RoleService
{
    public static function all($request)
    {
        $data = [];

        $roles = Role::with(['permissions' => function ($query) {
            $query->select('id', 'name');
        }])->select('id', 'name')->get();

        foreach ($roles as $role) {
            $role->permission_count = $role['permissions']->count();
        }
        $data = $roles;

        return $data;
    }

    public static function create($request)
    {
        $role = Role::create(['name' => $request->get('name')]);
        $role->syncPermissions($request->get('permissions'));

        return true;
    }

    public static function update($request)
    {
        $role = Role::where('id', $request->role_id)->first();

        $role->update($request->only('name'));
        $role->syncPermissions($request->get('permission'));

        return true;
    }
}
