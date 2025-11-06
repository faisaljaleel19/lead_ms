<?php

namespace App\Http\Controllers;

use App\Http\Traits\LeadSquaredApiTraits;
use App\Models\RequestLead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class LeadListController extends Controller
{
    use LeadSquaredApiTraits;

    public function index()
    {
        return view('Admin.LeadList.view_lead_list');
    }

    public function fetchLeadList(Request $request)
    {
        $owner_id = auth()->user()->ls_id;
        $page_index = $request->input('page_index');
        $page_size = $request->input('page_size');
        $response = $this->getLeadList($owner_id, $page_index, $page_size);
        $data = [];
        foreach($response as $res)
        {
            if(($res['ProspectStage'] === 'Prospect') ||
                ($res['ProspectStage'] === 'Qualified') ||
                ($res['ProspectStage'] === 'Demo Booked') ||
                ($res['ProspectStage'] === 'Demo Confirmed'))
            {
                $data[] = $res;
            }
        }
        return DataTables::of(json_decode(json_encode($data), FALSE))
            ->addColumn('fullName', function($row){
                return $row->FirstName.' '.$row->LastName;
            })
            ->addColumn('ActivityDate', function($row){
                return Carbon::parse($row->ProspectActivityDate_Max)->format('D, d M Y H:i:s');
            })
            ->addColumn('notes', function($row) {
                return '<a type="button" class="btn btn-primary btn-sm" href="'.route('view_notes', ['prospect_id' => $row->ProspectID]).'" target="_blank">View Notes</a>';
            })
            ->addColumn('TransferAction', function($row){
                return '<button type="button" class="btn btn-primary btn-sm" data-transfer="button" data-prospect="'.$row->ProspectID.'">Transfer Lead</button>';
            })
            ->setTotalRecords($page_size)
            ->setFilteredRecords($page_size)
            ->rawColumns(['fullName','notes', 'ActivityDate', 'TransferAction'])
            ->make(true);
    }

    public function viewNotes($prospect_id)
    {
        return view('Admin.LeadList.view_lead_notes', compact('prospect_id'));
    }

    public function fetchNotes(Request $request)
    {
        $prospect_id = $request->input('prospect_id');
        $page_index = 1;
        $page_size = 100;
        $response = $this->getNotesFromLead($prospect_id, $page_index, $page_size);
        $data = [];
        if($response['List'] !== null) {
            foreach ($response['List'] as $list) {
                $data[] = $list;
            }
        }
        return DataTables::of(json_decode(json_encode($data), FALSE))
            ->rawColumns(['Note'])
            ->setTotalRecords($page_size)
            ->setFilteredRecords($page_size)
            ->make(true);
    }

    public function getMSUsers()
    {
        $department = auth()->user()->department;
        return $this->getUserFromDepartment($department);
    }

    public function getLeadByID(Request $request)
    {
        $prospect_id = $request->input('prospect_id');
        return $this->getLeadByProspectID($prospect_id);
    }

    public function ReassignLead(Request $request)
    {
        $prospect_id = $request->input('prospect_id');
        $assigned_email = $request->input('lead_user');
        $checkExist = User::query()->where('email', $assigned_email);
        if($checkExist->exists())
        {
            $userExistData = $checkExist->first();
            $ls_id = $userExistData->ls_id;
            $data = $this->getLeadByProspectID($prospect_id);
            if (!empty($data)) {
                $parsed_data = $data[0];
            }
        }
    }
}
