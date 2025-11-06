<?php

namespace App\Http\Controllers;

use App\Http\Traits\LeadSquaredApiTraits;
use App\Mail\CreateLeadRequest;
use App\Models\CreateLead;
use App\Models\RequestLeadCreation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class RequestLeadCreateController extends Controller
{
    use LeadSquaredApiTraits;

    public function index()
    {
        return view('Admin.RequestLeadCreate.request_lead_creation');
    }

    public function createRequestForLead(Request $req)
    {
        $reason_for_create = $req->input('reason_for_create');
        $first_name = $req->input('first_name');
        $last_name = $req->input('last_name');
        $email = $req->input('email');
        $country = $req->input('country');
        $phone_no = $req->input('phone_no');
        $lead_category = $req->input('lead_category');
        $userDetails = User::find(auth()->user()->id);

        $uid = Str::uuid();

        $create_request_for_lead = RequestLeadCreation::query()->create([
            'uid' => $uid,
            'reason_for_creation' => $reason_for_create,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone_no' => $phone_no,
            'country' => trim($country),
            'lead_category' => $lead_category,
            'request_status' => 2,
            'requested_by' => $userDetails->id,
        ]);


        if($create_request_for_lead->save())
        {
            $request_details = array(
                'firstName' => $first_name,
                'lastName' => $last_name,
                'email' => $email,
                'phoneNo' => $phone_no,
                'country' => $country,
                'reason' => $reason_for_create,
                'leadCategory' => $lead_category,
                'requestedBy' => $userDetails->name,
                'uid' => $create_request_for_lead->uid
            );
            $sent_email = Mail::to('so.b2c@moreideas.ae')->queue(new CreateLeadRequest($request_details));
            $message = 'Request Sent successfully';
            $updateDb = true;
        }
        else
        {
            $message = 'Error Occurred, Request is not sent';
            $updateDb = false;
        }

        return response()->json(['status' => $updateDb, 'message' => $message]);
    }

    public function createRequestList()
    {
        $user = auth()->user();
        if($user->hasDirectPermission('lead_creation_request_full_list')) {
            $requestList = RequestLeadCreation::with('requestedBy', 'approvedBy');
        }
        else
        {
            $requestList = RequestLeadCreation::with('requestedBy', 'approvedBy')->where('requested_by', '=', $user->id);
        }
        return DataTables::of($requestList)
            ->addColumn('request_status', function ($row) {
                if ($row->request_status === 'Approved') {
                    $status = '<div class="badge badge-light-success">Approved</div>';
                } elseif ($row->request_status === 'Rejected') {
                    $status = '<div class="badge badge-light-danger">Rejected</div>';
                } elseif ($row->request_status === 'Requested') {
                    $status = '<div class="badge badge-light-primary">Requested</div>';
                } else {
                    $status = '<div class="badge badge-light-warning">Unknown</div>';
                }
                return $status;
            })
            ->addColumn('action', function ($row) {
                $action = '<a href="#" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">';
                $action .= 'Actions <i class="ki-duotone ki-down fs-5 ms-1"></i></a>';
                $action .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">';
                $action .= '<div class="menu-item px-3">';
                $action .= '<a href="' . route('view_request_lead_creation', ['id' => $row->uid]) . '" class="menu-link px-3" target="_blank">View</a>';
                $action .= '</div>';
                $action .= '</div>';
                return $action;
            })
            ->addColumn('created_at', function ($row) {
                return Carbon::parse($row->created_at)->format('d-M-Y h:i A');
            })
            ->addColumn('requested_by', function (RequestLeadCreation $request_lead) {
                return $request_lead->requestedBy->name;
            })
            ->addColumn('approved_by', function (RequestLeadCreation $request_lead) {
                if (isset($request_lead->approvedBy->name)) {
                    return $request_lead->approvedBy->name;
                } else {
                    return 'N/A';
                }
            })
            ->rawColumns(['action', 'request_status', 'requested_by', 'approved_by'])
            ->make(true);
    }

    public function viewRequestLeadCreation($id)
    {
        $getRequestData = RequestLeadCreation::with('requestedBy', 'approvedBy')->where('uid', $id)->first();
        return view('Admin.RequestLeadCreate.view_request_lead_creation', compact('getRequestData'));
    }

    public function changeStatusCreateLead(Request $request)
    {
        $request_id = $request->input('request_id');
        $request_status = $request->input('request_status');
        $remarks = $request->input('remarks');
        $approved_by = auth()->user()->id;
        $status = false;
        $message = "Error occurred while updating the request";

        if(isset($request_id))
        {
            $requestLeadCreation = RequestLeadCreation::find($request_id);
            $user_data = User::find($requestLeadCreation->requested_by);
            if($request_status == '1')
            {
                $leadCreate = $this->createLeadLS($requestLeadCreation->first_name, $requestLeadCreation->last_name, $requestLeadCreation->email, $requestLeadCreation->phone_no, $requestLeadCreation->country, $user_data->ls_id);
                if($leadCreate['Status'] == 'Success')
                {
                    $leadCreateMsg = 'Lead Created Successfully';
                }
                else
                {
                    $leadCreateMsg = $leadCreate['ExceptionMessage'];
                }
                $requestLeadCreation->ls_status_message = $leadCreateMsg;
            }
            $requestLeadCreation->request_status = $request_status;
            $requestLeadCreation->remarks = $remarks;
            $requestLeadCreation->approved_by = $approved_by;
            $status = $requestLeadCreation->save();
            $message = $status ? "Request Updated Successfully" : $message;
        }

        return response()->json(['status' => $status, 'message' => $message]);
    }
}
