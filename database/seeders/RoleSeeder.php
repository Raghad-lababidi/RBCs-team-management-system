<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role = Role::create(['name' => 'البورد']);
        $permissions = Permission::pluck('id','id')->all();
        $role->syncPermissions($permissions);

        Role::create(['name' => 'مدير موارد بشرية على مستوى محافظة']);

        Role::create(['name' => 'مدير موارد بشرية على مستوى كلية']);

        Role::create(['name' => 'مدير شهادات']);

        Role::create(['name' => 'مجلس إدارة']);

        Role::create(['name' => 'قائد فريق']);

        Role::create(['name' => 'كرية']);


    }
}
