<?php
namespace Database\Seeders;
use App\Http\Traits\UserRoleAndPermission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ChangeRoleSeeder extends Seeder
{
    use UserRoleAndPermission;
    public function run()
    {
//        $user_permissions = [
//            'dashboard_user',
//            'check_leads',
//            'request_lead_create',
//            'request_lead_list',
//            'request_lead_view',
//            'create_lead_request_create',
//            'create_lead_request_list',
//            'create_lead_request_view',
//        ];

        //$this->giveSuperAdminPermission(5);

        //$user = User::find(5);
        // $role = Role::findById(1); // Assuming 'admin' is the role name
        //$role = Role::query()->where('name', 'super_admin')->first();
//        $user->syncRoles($role);
//        $user->syncPermissions($user_permissions);

        $new_permission = [
            'lead_creation_request_user_list',
            'lead_creation_request_form',
        ];

        $so_admin_permissions = [
            'lead_creation_request_full_list',
            'lead_creation_request_update'
        ];
        //$so_admin_role = Role::create(['name' => 'so_admin']);
        $so_admin_role = Role::findByName('so_admin');
        $role_user = Role::findByName('user');
        //$admin_role = Role::findByName('admin');

        //$admin_role->revokePermissionTo(['request_lead_delete', 'create_lead_request_delete']);

        Permission::create(['name' => 'lead_creation_request_full_list']);
        Permission::create(['name' => 'lead_creation_request_update']);

        foreach ($new_permission as $n_p) {
            $role_user->givePermissionTo($n_p);
        }

        foreach ($so_admin_permissions as $n_p) {
            $so_admin_role->givePermissionTo($n_p);
        }
    }
}
