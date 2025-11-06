<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Traits\LeadSquaredApiTraits;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckLeadController extends Controller
{
    use LeadSquaredApiTraits;

    public function index()
    {
        return view('Admin.CheckLead.check_leads');
    }

    public function getLead(Request $req)
    {
        $phone = $req->input('full_phone');
        $checkCurrentUserEmail = Str::of(auth()->user()->email)->is('*@grtechnology.my');
        $data = $this->getLeadByPhoneNumber($phone, $checkCurrentUserEmail);
        $result = [];
        if (isset($data)) {
            foreach ($data as $d) {
                $getStage = $this->leadStageAction($d['ProspectStage']);
                if ($getStage['allowed']) {
                    $design = 'success';
                } elseif ($getStage['not_allowed']) {
                    $design = 'danger';
                } else {
                    $design = 'warning';
                }
                $result = array(
                    'Name' => $d['FirstName'] . ' ' . $d['LastName'],
                    'Email' => $d['EmailAddress'],
                    'Phone' => $d['Phone'],
                    'Country' => $d['mx_Country'],
                    'Status' => $d['ProspectStage'],
                    'Design' => $design,
                    'OwnerId' => $d['OwnerId'],
                    'OwnerIdName' => $d['OwnerIdName'],
                    'OwnerIdEmailAddress' => $d['OwnerIdEmailAddress'],
                );
            }
        }
        return response()->json($result);
    }
}
