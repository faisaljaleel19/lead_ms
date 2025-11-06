<?php

namespace App\Http\Controllers;

use App\Http\Traits\LeadSquaredApiTraits;
use App\Models\CreateLead;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class CreateLeadController extends Controller
{
    use LeadSquaredApiTraits;

    public function index()
    {
        return view('Admin.CreateLead.create_leads');
    }

    public function createLeadForm(Request $req)
    {
        $reason_for_create = $req->input('reason_for_create');
        $first_name = $req->input('first_name');
        $last_name = $req->input('last_name');
        $email = $req->input('email');
        $country = $req->input('country');
        $phone_no = $req->input('phone_no');
        $lead_category = $req->input('lead_category');
        $owner_id = auth()->user()->ls_id;

        $uuid = Str::uuid();

        $createLeadLS = $this->createLeadLS($first_name, $last_name, $email, $phone_no, $country, $owner_id);
        if($createLeadLS['Status'] === 'Success')
        {
            $update_status = true;
            $request_status = 1;
            $message = 'Lead Created Successfully';
        }
        else
        {
            $update_status = false;
            $request_status = 0;
            $message = $createLeadLS['ExceptionMessage'];
        }

        $create_request_lead = CreateLead::query()->create([
            'uid' => $uuid,
            'reason_for_creation' => $reason_for_create,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone_no' => $phone_no,
            'country' => trim($country),
            'lead_category' => $lead_category,
            'create_status_message' => $message,
            'request_status' => $request_status,
            'requested_by' => auth()->user()->id,
        ]);

        if($create_request_lead->save())
        {
            $updateDb = true;
        }
        else
        {
            $updateDb = false;
        }

        return response()->json(['status' => $update_status, 'message' => $message, 'updateDb' => $updateDb]);
    }

    public function createLeadList()
    {
        $requestList = CreateLead::with('users');
        $user = auth()->user();
        if($user->hasDirectPermission('request_lead_delete')) {
            return DataTables::of($requestList)
                ->addColumn('selection', function ($row) {
                    $selection = '<div class="form-check form-check-sm form-check-custom form-check-solid">';
                    $selection .= '<input class="form-check-input" data-request-id="' . $row->id . '" type="checkbox" value="1" />';
                    $selection .= '</div>';
                    return $selection;
                })
                ->addColumn('request_status', function ($row) {
                    if (isset($row->request_status)) {
                        if ($row->request_status) {
                            $status = '<div class="badge badge-light-success">Success</div>';
                        } else {
                            $status = '<div class="badge badge-light-danger">Failed</div>';
                        }
                    } else {
                        $status = '<div class="badge badge-light-warning">Unknown </div>';
                    }
                    return $status;
                })
                ->addColumn('action', function ($row) {
                    $action = '<a href="#" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">';
                    $action .= 'Actions <i class="ki-duotone ki-down fs-5 ms-1"></i></a>';
                    $action .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">';
                    $action .= '<div class="menu-item px-3">';
                    $action .= '<a href="' . route('view_created_lead', ['id' => $row->uid]) . '" class="menu-link px-3" target="_blank">View</a>';
                    $action .= '</div>';
                    $action .= '<div class="menu-item px-3">';
                    $action .= '<a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row">Delete</a>';
                    $action .= '</div>';
                    $action .= '</div>';
                    return $action;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d-M-Y h:i A');
                })
                ->addColumn('requested_by', function (CreateLead $created_lead) {
                    return $created_lead->users->name;
                })
                ->rawColumns(['selection', 'action', 'request_status', 'requested_by'])
                ->make(true);
        }
        else
        {
            $finalList = $requestList->where('requested_by', $user->id)->get();
            return DataTables::of($finalList)
                ->addColumn('request_status', function ($row) {
                    if (isset($row->request_status)) {
                        if ($row->request_status) {
                            $status = '<div class="badge badge-light-success">Success</div>';
                        } else {
                            $status = '<div class="badge badge-light-danger">Failed</div>';
                        }
                    } else {
                        $status = '<div class="badge badge-light-warning">Unknown </div>';
                    }
                    return $status;
                })
                ->addColumn('action', function ($row) {
                    $action = '<a href="#" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">';
                    $action .= 'Actions <i class="ki-duotone ki-down fs-5 ms-1"></i></a>';
                    $action .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">';
                    $action .= '<div class="menu-item px-3">';
                    $action .= '<a href="' . route('view_created_lead', ['id' => $row->uid]) . '" class="menu-link px-3" target="_blank">View</a>';
                    $action .= '</div>';
                    $action .= '</div>';
                    return $action;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d-M-Y h:i A');
                })
                ->addColumn('requested_by', function (CreateLead $created_lead) {
                    return $created_lead->users->name;
                })
                ->rawColumns(['action', 'request_status', 'requested_by'])
                ->make(true);
        }
    }

    public function viewCreateLead($id)
    {
        $getRequestData = CreateLead::with('users')->where('uid', $id)->first();
        return view('Admin.CreateLead.view_create_lead_request', compact('getRequestData'));
    }

    public function delete_create_lead_request(Request $request)
    {
        $id = $request->input('id');
        $total_count = count($id);
        $result = [];
        foreach($id as $request_id)
        {
            $result[] = CreateLead::query()->find($request_id)->delete();
        }
        $res = array_filter($result);
        return response()->json(['deleted_count' => count($res), 'total' => $total_count]);
    }
}
