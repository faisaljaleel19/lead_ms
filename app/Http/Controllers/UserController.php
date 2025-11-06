<?php

namespace App\Http\Controllers;


use App\Http\Traits\UserRoleAndPermission;
use App\Models\LoginLogs;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    use UserRoleAndPermission;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('Admin.user_list');
    }

    public function userList()
    {
        $userList = User::all();
        return DataTables::of($userList)
            ->addColumn('user', function($row){
                if($row->avatar_url !== null) {
                    $avatar_url = asset('assets/media/avatars/' . $row->avatar_url);
                }
                else
                {
                    $avatar_url = asset('assets/media/avatars/blank.png');
                }
                return '<div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                              <a href="#">
                                <div class="symbol-label">
                                    <img src="'.$avatar_url.'" alt="'.$row->name.'" class="w-100" />
                                </div>
                              </a>
                          </div>
                          <div class="d-flex flex-column">
                            <a href="'.route('user_view', ['id' => $row->id]).'" class="text-gray-800 text-hover-primary mb-1">'.$row->name.'</a>
                                <span>'.$row->email.'</span>
                          </div>';
            })
            ->addColumn('role', function($row){
                $role_name = Str::upper($row->roles->pluck('name')->implode(', '));
                if($role_name === 'SUPER_ADMIN')
                {
                    $field_role = '<span class="badge badge-light-success"><i class="bi bi-shield-fill text-success me-1"></i>SUPER ADMIN</span>';
                }
                else if($role_name === 'ADMIN')
                {
                    $field_role = '<span class="badge badge-light-primary"><i class="bi bi-person-fill-gear text-primary me-1"></i>ADMIN</span>';
                }
                else if($role_name === 'SO_ADMIN')
                {
                    $field_role = '<span class="badge badge-light-info"><i class="bi bi-person-fill-check text-info me-1"></i>SO ADMIN</span>';
                }
                else if($role_name === 'GR_USER')
                {
                    $field_role = '<span class="badge badge-light-info"><i class="bi bi-person-fill text-dark me-1"></i>GR USER</span>';
                }
                else
                {
                    $field_role = '<span class="badge badge-light-dark"><i class="bi bi-person-fill text-dark me-1"></i>'.$role_name.'</span>';
                }
                return $field_role;
            })
            ->addColumn('status', function($row){
               if($row->status)
               {
                   return '<span class="badge badge-light-success">Active</span>';
               }
               else
               {
                   return '<span class="badge badge-light-danger">Inactive</span>';
               }
            })
            ->addColumn('last_login', function($row){
                $getLastLogin = LoginLogs::query()->where('microsoft_id', $row->microsoft_id)->orderBy('created_at', 'desc')->first();
                if(isset($getLastLogin->created_at)) {
                    return $getLastLogin->created_at->diffForHumans();
                }
                else
                {
                    return '-';
                }
            })
            ->addColumn('action', function ($row) {
                $action = '<a href="#" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">';
                $action .= 'Actions <i class="ki-duotone ki-down fs-5 ms-1"></i></a>';
                $action .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">';
                $action .= '<div class="menu-item px-3">';
                $action .= '<a href="' . route('user_view', ['id' => $row->id]) . '" class="menu-link px-3" target="_blank">View</a>';
                $action .= '</div>';
                $user = auth()->user();
                if($user->hasDirectPermission('user_modify')) {
                    $action .= '<div class="menu-item px-3">';
                    $action .= '<a href="#" class="menu-link px-3" data-modify-id="'.$row->id.'" data-kt-customer-table-filter="modify_row" data-bs-toggle="modal" data-bs-target="#kt_modal_add_customer">Modify</a>';
                    $action .= '</div>';
                }
                if($user->hasDirectPermission('user_delete')) {
                    $action .= '<div class="menu-item px-3">';
                    $action .= '<a href="#" class="menu-link px-3" data-delete-id="'.$row->id.'" data-kt-customer-table-filter="delete_row">Delete</a>';
                    $action .= '</div>';
                }
                $action .= '</div>';
                return $action;
            })
            ->rawColumns(['user','role','status','last_login','action'])
            ->make(true);
    }

    public function deleteUser(Request $request)
    {
        $user_id = $request->input('id');
        $deleteUser = User::find($user_id)->delete();
        return response()->json(['status' => $deleteUser]);
    }

    public function viewUser($id)
    {
        $user_data = User::find($id);
        return view('Admin.user_view', compact('user_data'));
    }

    public function updateUser(Request $request)
    {
        if($request->exists(['id', 'jobTitle', 'role', 'status'])) {
            $user_id = $request->input('id');
            $job_title = $request->input('jobTitle');
            $role = $request->input('role');
            $status = $request->input('status');
            $user_data = User::find($user_id);
            if (isset($job_title)) {
                $user_data->job_title = $job_title;
            }
            if (isset($role)) {
                if ($role == 'user') {
                    $this->giveUserPermission($user_data->id);
                } elseif ($role == 'admin') {
                    $this->giveAdminPermissions($user_data->id);
                } elseif ($role == 'super_admin') {
                    $this->giveSuperAdminPermission($user_data->id);
                } elseif ($role == 'so_admin') {
                    $this->giveSOAdminPermissions($user_data->id);
                } elseif ($role == 'gr_user') {
                    $this->giveGrUserPermission($user_data->id);
                } else {
                    $this->giveUserPermission($user_data->id);
                }
            }

            if (isset($status)) {
                $user_data->status = $status;
            }

            if ($user_data->save()) {
                $response = array(
                    'status' => true
                );
            } else {
                $response = array(
                    'status' => false
                );
            }
        }
        else
        {
            $response = array(
                'status' => false
            );
        }
        return response()->json($response);

    }

    public function getUser(Request $request)
    {
        $user_id = $request->input('id');
        $user_data = User::find($user_id);
        $name = $user_data->name;
        $email = $user_data->email;
        $job_title = $user_data->job_title;
        $id = $user_data->id;
        $status = $user_data->status;
        $role = $user_data->roles->pluck('name')->implode(', ');
        $response = array(
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'job_title' => $job_title,
            'user_id' => $id,
            'role' => $role,
            'status' => $status
        );
        return response()->json($response);
    }

    public function userProfile($microsoft_id)
    {
        $user_data = User::query()->where('microsoft_id', $microsoft_id)->first();
        return view('Admin.user_profile', compact('user_data'));
    }

    public function userUpdate(Request $request)
    {
        $user_id = $request->input('user_id');
        $user_data = User::find($user_id);
        if($request->file('avatar') !== null) {
            if ($request->file('avatar')->isValid()) {
                $avatar_file = $request->file('avatar');
                $file_type = $avatar_file->getClientMimeType();
                $file_size = $avatar_file->getSize();
                $complete_file_name = $avatar_file->getClientOriginalName();
                $file_name_without_extension = pathinfo($complete_file_name, PATHINFO_FILENAME);
                $cleanedFileName = preg_replace('/[^a-zA-Z0-9_]/', '', str_replace(' ', '_', $file_name_without_extension));
                $cleanedFileWithExtension = $cleanedFileName . '.' . $avatar_file->getClientOriginalExtension();
                //$filePath = $avatar_file->storeAs('assets/media/avatars', $cleanedFileWithExtension, 'public');
                $avatar_file->move(public_path('assets/media/avatars'), $cleanedFileWithExtension);
            }
        }
        else
        {
            $user_data->avatar_url = null;
        }

        $employee_id = $request->input('emp_id');
        $country = $request->input('country');
        if(isset($cleanedFileWithExtension))
        {
            $user_data->avatar_url = $cleanedFileWithExtension;
        }
        $user_data->employee_id = $employee_id;
        $user_data->country = $country;

        if($user_data->save())
        {
            return back()->with('success', 'User Profile Updated Successfully');
        }
        else
        {
            return back()->with('error', 'Error Occurred while updating the User Profile');
        }
    }
}
