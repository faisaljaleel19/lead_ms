<?php

namespace App\Http\Controllers;

use App\Models\CreateLead;
use App\Models\RequestLead;
use Illuminate\Http\Request;

class HomeController extends Controller
{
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
        $user = auth()->user();
        if($user->hasDirectPermission('dashboard_all')) {
            $requestLeadCount = RequestLead::query()
                ->selectRaw('COUNT(lead_requests.id) as total, users.name, users.job_title')
                ->join('users', 'users.id', '=', 'lead_requests.user_id')
                ->groupBy('lead_requests.user_id')->get();

            $createLeadCount = CreateLead::query()
                ->selectRaw('COUNT(created_leads.id) as total, users.name, users.job_title')
                ->join('users', 'users.id', '=', 'created_leads.requested_by')
                ->groupBy('created_leads.requested_by')->get();
        }
        else
        {
            $requestLeadCount = RequestLead::query()
                ->selectRaw('COUNT(lead_requests.id) as total, users.name, users.job_title')
                ->join('users', 'users.id', '=', 'lead_requests.user_id')
                ->where(['lead_requests.user_id' => auth()->user()->id])
                ->groupBy('lead_requests.user_id')->get();

            $createLeadCount = CreateLead::query()
                ->selectRaw('COUNT(created_leads.id) as total, users.name, users.job_title')
                ->join('users', 'users.id', '=', 'created_leads.requested_by')
                ->where(['created_leads.requested_by' => auth()->user()->id])
                ->groupBy('created_leads.requested_by')->get();
        }
        return view('Admin.dashboard', compact('requestLeadCount', 'createLeadCount'));
    }
}
