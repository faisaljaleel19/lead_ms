<?php

namespace App\Http\Controllers\Auth;

use App\Http\Traits\LeadSquaredApiTraits;
use App\Http\Traits\UserRoleAndPermission;
use App\Models\LoginLogs;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Jenssegers\Agent\Agent;
use Spatie\Permission\Models\Role;
use App\Models\User;

class AuthController extends Controller
{
    use UserRoleAndPermission;
    use LeadSquaredApiTraits {
        LeadSquaredApiTraits::__construct as private initializeTrait;
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->initializeTrait();
    }

    public function login()
    {
        redirect('/');
    }

    public function redirectToMS()
    {
        $complete_url = $this->getMSLoginURL();
        return redirect($complete_url);
    }

    public function handleMSCallback(Request $request)
    {
        $code = $request->code;
        $sendURL = $this->loginMSProcess($code);
        $accessToken = $sendURL['access_token'];
        if (isset($accessToken)) {
            $refresh_token = $sendURL['refresh_token'];
            session(['access_token' => $accessToken, 'refresh_token' => $refresh_token]);
            $url1 = 'https://graph.microsoft.com/beta/me';
            $headers = [
                'Authorization' => 'Bearer ' . $accessToken,
            ];
            $login = Http::withHeaders($headers)->acceptJson()->get($url1)->json();
            $microsoft_id = $login['id'];
            $display_name = $login['displayName'];
            $department = $login['department'];
            $employee_id = $login['employeeId'];
            $email = $login['userPrincipalName'];
            $job_title = $login['jobTitle'];
            $agent = new Agent();
            $platform = $agent->platform();
            $browser = $agent->browser();
            $device = $platform.' - '.$browser;
            $loginLogData = LoginLogs::query()->create([
                'name' => $display_name,
                'email' => $email,
                'microsoft_id' => $microsoft_id,
                'department' => $department,
                'job_title' => $job_title,
                'device' => $device,
                'ip_address' => $request->ip(),
            ]);
            $save_log = $loginLogData->save();
            $checkExist = User::query()->where('email', $email);
            if($checkExist->exists())
            {
                $userExistData = $checkExist->first();
                if($userExistData->status) {
                    Auth::loginUsingId($checkExist->first()->id);
                    return redirect()->intended('/home');
                }
                else
                {
                    abort('403', 'Your account is deactivated, Please contact IT.');
                }
            }
            else
            {
                $checkEmail = Str::of($email)->is('*@grtechnology.my');
                if($checkEmail)
                {
                    $response = $this->getUserEmail($email, true);
                    $company = 'GR Technology';
                    $country = 'Malaysia';
                }
                else {
                    $response = $this->getUserEmail($email);
                    $company = 'More Ideas General Trading LLC';
                    $country = 'United Arab Emirates';
                }
                if (!empty($response)) {
                    $ls_id = $response[0]['UserId'];
                    $ls_email = $response[0]['EmailAddress'];
                    $create_user = User::query()->create([
                        'name' => $display_name,
                        'microsoft_id' => $microsoft_id,
                        'employee_id' => $employee_id,
                        'email' => $email,
                        'ls_id' => $ls_id,
                        'ls_email' => $ls_email,
                        'job_title' => $job_title,
                        'department' => $department,
                        'company' => $company,
                        'country' => $country,
                        'status' => 1,
                    ]);
                    if ($create_user->save()) {
                        $checkEmail ? $this->giveGrUserPermission($create_user->id) : $this->giveUserPermission($create_user->id);
                        Auth::loginUsingId($create_user->id);
                        return redirect('/home');
                    }
                } else {
                    $ls_modified_email = Str::replace('moreideas.ae', 'ls.moreideas.ae', $email);
                    $response2 = $this->getUserEmail($ls_modified_email);
                    if (!empty($response2)) {
                        $ls_id = $response2[0]['UserId'];
                        $ls_email = $response2[0]['EmailAddress'];
                        $create_user = User::query()->create([
                            'name' => $display_name,
                            'microsoft_id' => $microsoft_id,
                            'employee_id' => $employee_id,
                            'email' => $email,
                            'ls_id' => $ls_id,
                            'ls_email' => $ls_email,
                            'job_title' => $job_title,
                            'department' => $department,
                            'status' => 1,
                            'company' => 'More Ideas General Trading LLC',
                            'country' => 'United Arab Emirates',
                        ]);
                        if ($create_user->save()) {
                            $this->giveUserPermission($create_user->id);
                            Auth::loginUsingId($create_user->id);
                            return redirect('/home');
                        }
                    }
                }
                abort(403, 'You are not authorized to site');
            }
        }
        abort(404);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('https://login.microsoftonline.com/common/oauth2/v2.0/logout');
    }

    public function logoutGuest(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('https://login.microsoftonline.com/common/oauth2/v2.0/logout');
    }
}
