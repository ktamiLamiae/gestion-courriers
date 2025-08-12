<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        $admin = Role::create(['name' => 'Admin']);
        $agent = Role::create(['name' => 'Agent']);
        $employee = Role::create(['name' => 'Employé']);
        
        $addUserPermission = Permission::create(['name' => 'Ajouter un utilisateur', 'slug' => 'add_user']);
        $listUsersPermission = Permission::create(['name' => 'Lister les utilisateurs', 'slug' => 'list_users']);
        $updateUserPermission = Permission::create(['name' => 'Mettre à jour un utilisateur', 'slug' => 'update_user']);
        $deleteUserPermission = Permission::create(['name' => 'Supprimer un utilisateur', 'slug' => 'delete_user']);

        $admin->permissions()->attach([$addUserPermission->id, $listUsersPermission->id, $updateUserPermission->id, $deleteUserPermission->id]);
        $agent->permissions()->attach([$listUsersPermission->id, $updateUserPermission->id]);
        $employee->permissions()->attach([$listUsersPermission->id]);
    }
}
