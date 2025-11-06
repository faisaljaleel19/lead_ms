<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Roles
        $super_admin_role = Role::create(['name' => 'super_admin']);
        $admin_role = Role::create(['name' => 'admin']);
        $user_role = Role::create(['name' => 'user']);

        // Permissions
        $all_permissions = [
            'dashboard_all',
            'dashboard_user',
            'check_leads',
            'request_lead_create',
            'request_lead_list',
            'request_lead_view',
            'request_lead_delete',
            'create_lead_request_create',
            'create_lead_request_list',
            'create_lead_request_view',
            'create_lead_request_delete',
            'user_list',
            'user_modify',
            'user_view',
            'user_delete'
        ];

        //All Permission
        $permission_dashboard_all = Permission::create(['name' => 'dashboard_all']);
        $permission_dashboard_user = Permission::create(['name' => 'dashboard_user']);
        $permission_check_leads = Permission::create(['name' => 'check_leads']);
        $permission_request_lead_create = Permission::create(['name' => 'request_lead_create']);
        $permission_request_lead_list = Permission::create(['name' => 'request_lead_list']);
        $permission_request_lead_view = Permission::create(['name' => 'request_lead_view']);
        $permission_request_lead_delete = Permission::create(['name' => 'request_lead_delete']);
        $permission_create_lead_request_create = Permission::create(['name' => 'create_lead_request_create']);
        $permission_create_lead_request_list = Permission::create(['name' => 'create_lead_request_list']);
        $permission_create_lead_request_view = Permission::create(['name' => 'create_lead_request_view']);
        $permission_create_lead_request_delete = Permission::create(['name' => 'create_lead_request_delete']);
        $permission_user_list = Permission::create(['name' => 'user_list']);
        $permission_user_modify = Permission::create(['name' => 'user_modify']);
        $permission_user_view = Permission::create(['name' => 'user_view']);
        $permission_user_delete = Permission::create(['name' => 'user_delete']);

        $super_admin_permission = [
            $permission_dashboard_all,
            $permission_check_leads,
            $permission_request_lead_create,
            $permission_request_lead_list,
            $permission_request_lead_view,
            $permission_request_lead_delete,
            $permission_create_lead_request_create,
            $permission_create_lead_request_list,
            $permission_create_lead_request_view,
            $permission_create_lead_request_delete,
            $permission_user_list,
            $permission_user_modify,
            $permission_user_view,
            $permission_user_delete
        ];

        $super_admin_role->givePermissionTo($super_admin_permission);

        $admin_permission = [
            $permission_dashboard_all,
            $permission_check_leads,
            $permission_request_lead_create,
            $permission_request_lead_list,
            $permission_request_lead_view,
            $permission_request_lead_delete,
            $permission_create_lead_request_create,
            $permission_create_lead_request_list,
            $permission_create_lead_request_view,
            $permission_create_lead_request_delete,
            $permission_user_list,
            $permission_user_view,
        ];

        $admin_role->givePermissionTo($admin_permission);

        $user_permission = [
            $permission_dashboard_user,
            $permission_check_leads,
            $permission_request_lead_create,
            $permission_request_lead_list,
            $permission_request_lead_view,
            $permission_create_lead_request_create,
            $permission_create_lead_request_list,
            $permission_create_lead_request_view,
        ];

        $user_role->givePermissionTo($user_permission);

//        $user = User::find(1);
//        $role = Role::where('name', 'super_admin')->first();
//        $user->assignRole($role);
//
//        foreach ($super_admin_permissions as $permission_super_admin) {
//            $permission = Permission::where('name', $permission_super_admin)->first();
//            $user->givePermissionTo($permission);
//        }
        // For the editor role, we'll only give the 'create posts' permission
        //$editorRole->givePermissionTo('create posts');
    }
}
