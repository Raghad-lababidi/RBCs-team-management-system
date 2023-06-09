<?php

namespace App\Services;

use Spatie\Permission\Models\Role;

/**
 * Class RoleService
 * @package App\Services
 */
class RoleService
{
    public static function create($request)
    {
        $role = Role::create([
            'name' => $request->get('name'), 
            'unit_id' => isset($request->unit_id)? $request->unit_id: NULL,
        ]);

        $role->syncPermissions($request->get('permissions'));

        return [];
    }

    public static function update($request)
    {
        $role = Role::where('id', $request->role_id)->first();

        isset($request->name)? $role->update($request->only('name')): $role->name;
        isset($request->unit_id)? $role->unit_id = $request->unit_id : $role->unit_id;
        $role->syncPermissions($request->get('permissions'));

        $role->save();

        return [];
    }

    public static function all($request)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $roles = Role::with(['permissions' => function ($query) {
            $query->select('id', 'name');
        }])->select('id', 'name');

        if (isset($request->search)) {
            $search_keyword = $request->search;
            $roles->where('name', 'LIKE', '%' . $search_keyword . '%');
        }

        $roles = $roles->paginate($per_page);

        foreach ($roles as $role) {
            $role->permission_count = $role['permissions']->count();
        }

        $data = $roles;

        return $data;
    }
}
