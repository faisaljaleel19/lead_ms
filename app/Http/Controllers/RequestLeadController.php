<?php

namespace App\Http\Controllers;

use App\Http\Traits\LeadSquaredApiTraits;
use App\Models\RequestLead;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class RequestLeadController extends Controller
{
    use LeadSquaredApiTraits;

    public function index()
    {
        return view('Admin.RequestLead.lead_request');
    }

    public function viewLeadRequest(Request $request, $id)
    {
        $getRequestData = RequestLead::query()->where('uid', $id)->with('users')->first();
        if ($getRequestData->exists()) {
            return view('Admin.RequestLead.view_lead_request', compact('getRequestData'));
        } else {
            abort('404', 'Request Not Found');
        }
    }

    public function requestLead(Request $req)
    {
        $requester_name = $req->input('requester_name');
        $phone_no = $req->input('phone_no');
        $reason_for_request = $req->input('reason_for_request');
        $remarks = $req->input('remarks');
        $user_id = auth()->user()->id;
        $department = auth()->user()->department;
        $ls_id = auth()->user()->ls_id;
        $uuid = Str::uuid();
        $id = '00233';
        $allowAgain = false;

        $checkExist = RequestLead::query()->where('requester_name', $requester_name)
                        ->where('phone_no', $phone_no)->where('user_id', $user_id);
        if($checkExist->exists()) {
            $getExist = $checkExist->orderBy('created_at', 'desc')->first();
            $id = $getExist->uid;
            $checkTime = $getExist->created_at->diffInMinutes(now());
            if($checkTime < 30)
            {
                $allowAgain = true;
            }
        }
        if($allowAgain)
        {
            $update_status = false;
            $message = '<p>You are requesting the same lead again. Please try again later.</p><a href="'.route('view_lead_request', ['id' => $id]).'" class="btn btn-sm btn-primary" target="_blank"><i class="fa-regular fa-eye me-2"></i>View Lead Request</a>';
            $request_created = false;
        }
        else {
            $data = $this->getLeadByPhoneNumber($phone_no);
            if (!empty($data)) {
                $parsed_data = $data[0];
                $owner_name = $parsed_data['OwnerIdName'];
                $owner_id = $parsed_data['OwnerId'];
                $lead_id = $parsed_data['ProspectID'];
                $owner_email = $parsed_data['OwnerIdEmailAddress'];
                $prospect_activity_date_max = $parsed_data['ProspectActivityDate_Max'];
                $last_activity_date_parsed = Carbon::parse($prospect_activity_date_max)->setTimezone('Asia/Dubai');
                $currentDateTime = Carbon::now('Asia/Dubai');
                $mx_Source_Campaign_Id = $parsed_data['mx_Source_Campaign_Id_1'] ?? '';
                if ($owner_id !== $ls_id) {
                    if (($owner_email === 'lead.database@moreideas.ae') || ($owner_email === 'ls.management@moreideas.ae') || ($owner_email === 'mrinal+24694@byjus.com')) {
                        $ls_update_res = $this->transferLead($lead_id, $ls_id);
                        if ($ls_update_res['Status'] === 'Success') {
                            $update_status = true;
                            $message = 'Lead Transferred Successfully';
                        } else {
                            $update_status = false;
                            $message = $ls_update_res['ExceptionMessage'];
                        }
                    } else {
                        $owner_department = $this->getUserDepartment($owner_email);
                        if (($department === $owner_department) || ($owner_department == null)) {
                            $check = $mx_Source_Campaign_Id !== '' && Str::of($mx_Source_Campaign_Id)->is('*WBT*');
                            if ($check) {
                                $update_status = false;
                                $message = 'Transfer Not Allowed, Please check with Department Head - ' . $owner_department;
                            } else {
                                $get_result = $this->leadStageAction($parsed_data['ProspectStage']);
                                if ($get_result['allowed']) {
                                    $ls_update_res = $this->transferLead($lead_id, $ls_id);
                                    if ($ls_update_res['Status'] === 'Success') {
                                        $update_status = true;
                                        $message = 'Lead Transferred Successfully';
                                    } else {
                                        $update_status = false;
                                        $message = $ls_update_res['ExceptionMessage'];
                                    }
                                } elseif ($get_result['not_allowed']) {
                                    $update_status = false;
                                    $message = 'Notice: Not Allowed to Transfer this Lead';
                                } else {
                                    //Conditioned - If it's less than 30 days, leads  should not be transferred otherwise it can be transferred.
                                    $daysDifference = $last_activity_date_parsed->diffInDays($currentDateTime);
                                    if ($daysDifference > 30) {
                                        $ls_update_res = $this->transferLead($lead_id, $ls_id);
                                        if ($ls_update_res['Status'] === 'Success') {
                                            $update_status = true;
                                            $message = 'Lead Transferred Successfully';
                                        } else {
                                            $update_status = false;
                                            $message = $ls_update_res['ExceptionMessage'];
                                        }
                                    } else {
                                        $update_status = false;
                                        $message = 'Transfer Lead Failed.';
                                    }
                                }
                            }
                        } else {
                            $update_status = false;
                            $message = 'This Lead is belong to ' . $owner_department . ' Department, Please Contact Concern Department';
                        }
                    }
                } else {
                    $update_status = false;
                    $message = "Lead Can't be transferred to same Owner again.";
                }
            } else {
                $update_status = false;
                $message = 'Lead Not Found';
            }

            $owner_id = $owner_id ?? '';
            $owner_name = $owner_name ?? '';
            $owner_email = $owner_email ?? '';

            $create_request = RequestLead::query()->create([
                'uid' => $uuid,
                'requester_name' => $requester_name,
                'phone_no' => $phone_no,
                'reason_for_request' => $reason_for_request,
                'user_id' => $user_id,
                'transfer_status' => $update_status,
                'transfer_message' => $message,
                'remarks' => $remarks,
                'old_owner_id' => $owner_id,
                'old_owner_name' => $owner_name,
                'old_owner_email' => $owner_email,
                'new_owner_id' => auth()->user()->ls_id,
                'new_owner_name' => auth()->user()->name,
                'new_owner_email' => auth()->user()->email
            ]);

            $request_created = $create_request->save();
        }
        return response()->json(['status' => $update_status, 'message' => $message, 'request_save' => $request_created]);
    }

    public function requestList()
    {
        $requestList = RequestLead::query();
        $user = auth()->user();
        if ($user->hasDirectPermission('user_list')) {
            $finalList = $requestList->get();
            return DataTables::of($finalList)
                ->addColumn('selection', function ($row) {
                    $selection = '<div class="form-check form-check-sm form-check-custom form-check-solid">';
                    $selection .= '<input class="form-check-input" data-request-id="' . $row['id'] . '" type="checkbox" value="1" />';
                    $selection .= '</div>';
                    return $selection;
                })
                ->addColumn('transfer_status', function ($row) {
                    if (isset($row['transfer_status'])) {
                        if ($row['transfer_status']) {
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
                    $action .= '<a href="' . route('view_lead_request', ['id' => $row['uid']]) . '" class="menu-link px-3" target="_blank">View</a>';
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
                ->rawColumns(['selection', 'action', 'transfer_status'])
                ->make(true);
        } else {
            $finalList = $requestList->where('user_id', $user->id)->get();
            return DataTables::of($finalList)
                ->addColumn('transfer_status', function ($row) {
                    if (isset($row['transfer_status'])) {
                        if ($row['transfer_status']) {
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
                    $action .= '<a href="' . route('view_lead_request', ['id' => $row['uid']]) . '" class="menu-link px-3" target="_blank">View</a>';
                    $action .= '</div>';
                    $action .= '</div>';
                    return $action;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d-M-Y h:i A');
                })
                ->rawColumns(['action', 'transfer_status'])
                ->make(true);
        }
    }

    public function delete_request_lead(Request $request)
    {
        $id = $request->input('id');
        $total_count = count($id);
        $result = [];
        foreach ($id as $request_id) {
            $result[] = RequestLead::query()->find($request_id)->delete();
        }
        $res = array_filter($result);
        return response()->json(['deleted_count' => count($res), 'total' => $total_count]);
    }

}
