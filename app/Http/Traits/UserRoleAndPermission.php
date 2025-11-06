<?php
namespace App\Http\Traits;

use App\Models\LeadAPIResponseModel;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;

trait UserRoleAndPermission {

    function giveSuperAdminPermission($user_id)
    {
        $all_permissions = [
            'dashboard_all',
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
            'user_delete',
            'lead_creation_request_full_list',
            'lead_creation_request_update',
            'lead_creation_request_form',
        ];

        $user = User::find($user_id);
        $role = Role::findById(1);
        $user->syncRoles($role);
        $user->syncPermissions($all_permissions);
    }

    function giveAdminPermissions($user_id)
    {
        $all_permissions = [
            'dashboard_all',
            'check_leads',
            'request_lead_create',
            'request_lead_list',
            'request_lead_view',
            'create_lead_request_create',
            'create_lead_request_list',
            'create_lead_request_view',
            'user_list',
            'user_view',
        ];

        $user = User::find($user_id);
        $role = Role::findById(2);
        $user->syncRoles($role);
        $user->syncPermissions($all_permissions);
    }

    function giveSOAdminPermissions($user_id)
    {
        $all_permissions = [
            'dashboard_all',
            'check_leads',
            'request_lead_create',
            'request_lead_list',
            'request_lead_view',
            'create_lead_request_create',
            'create_lead_request_list',
            'create_lead_request_view',
            'user_list',
            'lead_creation_request_full_list',
            'lead_creation_request_update'
        ];

        $user = User::find($user_id);
        $role = Role::findById(4);
        $user->syncRoles($role);
        $user->syncPermissions($all_permissions);
    }

    function giveUserPermission($user_id)
    {
        $all_permissions = [
            'dashboard_user',
            'check_leads',
            'request_lead_create',
            'request_lead_list',
            'request_lead_view',
            'lead_creation_request_user_list',
            'lead_creation_request_form',
        ];

        $user = User::find($user_id);
        $role = Role::findById(3);
        $user->syncRoles($role);
        $user->syncPermissions($all_permissions);
    }

    function giveGrUserPermission($user_id)
    {
        $all_permissions = [
            'dashboard_user',
            'check_leads',
        ];

        $user = User::find($user_id);
        $role = Role::findById(5);
        $user->syncRoles($role);
        $user->syncPermissions($all_permissions);
    }
}
