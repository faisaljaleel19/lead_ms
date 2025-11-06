<?php
namespace App\Http\Traits;

use App\Models\LeadAPIResponseModel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

trait LeadSquaredApiTraits {

    private string $lead_url;
    private string $lead_access_key;
    private string $lead_secret_key;
    private string $lead_gr_url;
    private string $lead_gr_access_key;
    private string $lead_gr_secret_key;
    private string $tenantId;
    private string $clientId;
    private string $clientSecret;
    private string $redirectURI;

    public function __construct()
    {
        $this->lead_url = config('variables.LS_URL');
        $this->lead_access_key = config('variables.LS_ACCESS_KEY');
        $this->lead_secret_key = config('variables.LS_SECRET_KEY');
        $this->lead_gr_url = config('variables.LS_GR_URL');
        $this->lead_gr_access_key = config('variables.LS_GR_ACCESS_KEY');
        $this->lead_gr_secret_key = config('variables.LS_GR_SECRET_KEY');
        $this->tenantId = config('variables.MICROSOFT_TENANTID');
        $this->clientId = config('variables.MICROSOFT_CLIENTID');
        $this->clientSecret = config('variables.MICROSOFT_CLIENTSECRET');
        $this->redirectURI = config('variables.MICROSOFT_REDIRECT_URI');
    }

    public function getMSLoginURL(): string
    {
        $url = 'https://login.microsoftonline.com/' . $this->tenantId . '/oauth2/v2.0/authorize?';
        $scopes = ["openid", "User.Read"];
        $params = [
            'client_id' => $this->clientId,
            'response_type' => 'code',
            'redirect_uri' => config('variables.MICROSOFT_REDIRECT_URI'),
            'response_mode' => 'query',
            'scope' => implode(' ', $scopes),
            'state' => random_int(1, 200000),
        ];
        return $url . http_build_query($params);
    }

    public function loginMSProcess($code)
    {
        $url = 'https://login.microsoftonline.com/' . $this->tenantId . '/oauth2/v2.0/token';
        $scopes = ["openid", "User.Read", "offline_access"];

        $sendURL = Http::asForm()->post($url, [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'redirect_uri' => $this->redirectURI,
            'scope' => implode(' ', $scopes),
            'grant_type' => 'authorization_code',
            'code' => $code
        ]);
        return $sendURL->json();
    }

    public function getUserEmail($email, $grCheck = false)
    {
        if($grCheck)
        {
            $full_ls_url = $this->lead_gr_url . 'UserManagement.svc/User/Retrieve/ByEmailAddress';
            $response = Http::get($full_ls_url, [
                'accessKey' => $this->lead_gr_access_key,
                'secretKey' => $this->lead_gr_secret_key,
                'emailAddress' => $email
            ]);
        }
        else
        {
            $full_ls_url = $this->lead_url . 'UserManagement.svc/User/Retrieve/ByEmailAddress';
            $response = Http::get($full_ls_url, [
                'accessKey' => $this->lead_access_key,
                'secretKey' => $this->lead_secret_key,
                'emailAddress' => $email
            ]);
        }
        return $response->json();
    }

    function getLeadByPhoneNumber($phone_no, $grCheck = false)
    {
        if($grCheck) {
            $complete_url = $this->lead_gr_url . 'LeadManagement.svc/Leads.Get?accessKey=' . $this->lead_gr_access_key . '&secretKey=' . $this->lead_gr_secret_key;
        }
        else
        {
            $complete_url = $this->lead_url . 'LeadManagement.svc/Leads.Get?accessKey=' . $this->lead_access_key . '&secretKey=' . $this->lead_secret_key;
        }
        $response = Http::post($complete_url, [
            'Parameter' => [
                "LookupName" => "Phone",
                "LookupValue" => $phone_no,
                "SqlOperator" => "="
            ]
        ]);

        $save_api_log = LeadAPIResponseModel::query()->create([
            'user_id' => auth()->user()->id,
            'ls_url' => $complete_url,
            'params' => $phone_no,
            'ls_response' => json_encode($response->json())
        ]);
        $save_api_log->save();

        return $response->json();
    }

    function transferLead($lead_id, $ls_id)
    {
        $update_url = $this->lead_url . 'LeadManagement.svc/Lead.Update?accessKey='.$this->lead_access_key.'&secretKey='.$this->lead_secret_key.'&leadId='.$lead_id;
        $params = [
            [
                "Attribute" => "OwnerID",
                "Value" => $ls_id
            ],
            [
                "Attribute" => "ProspectStage",
                "Value" => "Prospect"
            ]
        ];
        $update_response = Http::asJson()->post($update_url, $params);
        $save_api_log = LeadAPIResponseModel::query()->create([
            'user_id' => auth()->user()->id,
            'ls_url' => $update_url,
            'params' => json_encode($params),
            'ls_response' => json_encode($update_response->json())
        ]);
        $save_api_log->save();
        return $update_response->json();
    }

    public function getUserDepartment($email)
    {
        $checkEmail = Str::contains($email, 'ls.moreideas.ae');
        if($checkEmail)
        {
            $finalEmail = Str::replace('ls.moreideas.ae', 'moreideas.ae', $email);
        }
        else
        {
            $finalEmail = $email;
        }
        $url = 'https://login.microsoftonline.com/' . $this->tenantId . '/oauth2/v2.0/token';
        $refresh_token = session('refresh_token');
        $sendURL = Http::asForm()->post($url, [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type' => 'refresh_token',
            'refresh_token' => $refresh_token
        ])->json();
        $accessToken = $sendURL['access_token'];
        if (isset($accessToken)) {
            $refresh_token = $sendURL['refresh_token'];
            session(['access_token' => $accessToken, 'refresh_token' => $refresh_token]);
            $url1 = "https://graph.microsoft.com/beta/users('".$finalEmail."')";
            $headers = [
                'Authorization' => 'Bearer ' . $accessToken,
            ];
            $login = Http::withHeaders($headers)->acceptJson()->get($url1)->json();
            if(isset($login['id']))
            {
                return $login['department'];
            }
            else
            {
                $email2 = 'ls.'.$email;
                $url2 = "https://graph.microsoft.com/beta/users('".$email2."')";
                $login2 = Http::withHeaders($headers)->acceptJson()->get($url2)->json();
                if(isset($login2['department']))
                    return $login2['department'];
            }
        }
        return null;
    }

    public function getUserFromDepartment($department)
    {
        $url = 'https://login.microsoftonline.com/' . $this->tenantId . '/oauth2/v2.0/token';
        $refresh_token = session('refresh_token');
        $sendURL = Http::asForm()->post($url, [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type' => 'refresh_token',
            'refresh_token' => $refresh_token
        ])->json();
        $accessToken = $sendURL['access_token'];
        if (isset($accessToken)) {
            $refresh_token = $sendURL['refresh_token'];
            session(['access_token' => $accessToken, 'refresh_token' => $refresh_token]);
            $url1 = "https://graph.microsoft.com/v1.0/users?";
            $params = [
                '$filter' => 'Department eq \''.$department.'\' and accountEnabled eq true',
                '$count' => 'true',
            ];
            $headers = [
                'Authorization' => 'Bearer ' . $accessToken,
                'ConsistencyLevel' => 'eventual'
            ];
            $complete_url = $url1.http_build_query($params);
            $login = Http::withHeaders($headers)->acceptJson()->get($complete_url)->json();
            if ($login) {
                if(isset($login['value'])) {
                    $i = 0;
                    foreach ($login['value'] as $emp_details) {
                        if($emp_details['mail'] !== auth()->user()->email) {
                            $emp_d[$i]['displayName'] = $emp_details['displayName'];
                            $emp_d[$i]['mail'] = $emp_details['mail'];
                            $i++;
                        }
                    }
                    if (isset($login['@odata.nextLink'])) {
                        $nextLink = $login['@odata.nextLink'];
                        $j = $i + 1;
                        $response_y = Http::withHeaders($headers)->get($nextLink);
                        if ($response_y->successful()) {
                            $getAll_y = json_decode($response_y, true);
                            foreach ($getAll_y['value'] as $emp_details) {
                                if($emp_details['mail'] !== auth()->user()->email) {
                                    $emp_d[$j]['displayName'] = $emp_details['displayName'];
                                    $emp_d[$j]['mail'] = $emp_details['mail'];
                                    $j++;
                                }
                            }
                        }
                    }
                    $response_m = json_encode($emp_d);
                    //$_SESSION['emp_list'] = $response_m;
                    return response()->json($emp_d);
                }
                else
                {
                    return null;
                }
            }
            else
            {
                return response()->json(['session_expired' => true]);
            }
        }
        return null;
    }

    function createLeadLS($first_name, $last_name, $email, $phone_no, $country, $owner_id)
    {
        $update_url = $this->lead_url . 'LeadManagement.svc/Lead.Create?accessKey='.$this->lead_access_key.'&secretKey='.$this->lead_secret_key;
        $params = [
            [
                "Attribute" => "FirstName",
                "Value" => $first_name
            ],
            [
                "Attribute" => "LastName",
                "Value" => $last_name
            ],
            [
                "Attribute" => "EmailAddress",
                "Value" => $email
            ],
            [
                "Attribute" => "Phone",
                "Value" => $phone_no
            ],
            [
                "Attribute" => "mx_Country",
                "Value" => $country
            ],
            [
                "Attribute" => "OwnerId",
                "Value" => $owner_id
            ]
        ];
        $update_response = Http::asJson()->post($update_url, $params);
        $save_api_log = LeadAPIResponseModel::query()->create([
            'user_id' => auth()->user()->id,
            'ls_url' => $update_url,
            'params' => json_encode($params),
            'ls_response' => json_encode($update_response->json())
        ]);
        $save_api_log->save();
        return $update_response->json();
    }

    function leadStageAction($stage)
    {
        $allowed = false;
        $not_allowed = false;
        $condition = false;

        $stage_changed = strtoupper($stage);

        switch ($stage_changed)
        {
            case 'ALREADY ENROLLED':
            case 'FULL COURSE ENROLLED':
            case 'HAPPY CALLING DONE':
            case 'NOT INTERESTED':
            case 'RECYCLE':
            case 'NATC JUNK':
            case 'MEETING SCHEDULED':
            case 'JUNK':
            case 'INVALID':
            case 'DISQUALIFIED':
                $allowed = true;
                break;

            case 'PROSPECT':
            case 'DOWNLOADED THE APP':
            case 'QUALIFIED':
            case 'QUALIFIED - HOT':
            case 'QUALIFIED - WARM':
            case 'QUALIFIED - COLD':
            case 'DEMO BOOKED':
            case 'DEMO CONFIRMED':
            case 'DEMO OVER':
            case 'DEMO RESCHEDULED':
            case 'PARTIAL COURSE ENROLLED':
                $not_allowed = true;
                break;

            case 'NOT ABLE TO CONNECT':
                $condition = true;
                break;
        }

        return array(
            'allowed' => $allowed,
            'not_allowed' => $not_allowed,
            'condition' => $condition
        );
    }

    function getLeadList($ownerId, $pageIndex, $pageSize)
    {
        $complete_url = $this->lead_url . 'LeadManagement.svc/Leads.Get?accessKey=' . $this->lead_access_key . '&secretKey=' . $this->lead_secret_key;
        $response = Http::post($complete_url, [
            'Parameter' => [
                "LookupName" => "OwnerId",
                "LookupValue" => $ownerId,
                "SqlOperator" => "="
            ],
            "Columns" => [
                "Include_CSV" => "FirstName, LastName, Phone, mx_Campaign_Name, ProspectActivityDate_Max, ProspectStage, Notes"
            ],
            "Paging" => [
                "PageIndex" => $pageIndex,
                "PageSize" => $pageSize,
            ]
        ]);

        $save_api_log = LeadAPIResponseModel::query()->create([
            'user_id' => auth()->user()->id,
            'ls_url' => $complete_url,
            'params' => $ownerId.' '.$pageSize.' '.$pageIndex,
            'ls_response' => ''
        ]);
        $save_api_log->save();

        return $response->json();
    }

    function getNotesFromLead($prospect_id, $page_index, $page_size)
    {
        $complete_url = $this->lead_url . 'LeadManagement.svc/RetrieveNote?accessKey=' . $this->lead_access_key . '&secretKey=' . $this->lead_secret_key;
        $response = Http::post($complete_url, [
            'Parameter' => [
                "RelatedId" => $prospect_id,
            ],
            "Paging" => [
                "PageIndex" => $page_index,
                "PageSize" => $page_size,
            ],
            "Sorting" => [
                "ColumnName" => "CreatedOn",
                "Direction" => 1
            ]
        ]);

        $save_api_log = LeadAPIResponseModel::query()->create([
            'user_id' => auth()->user()->id,
            'ls_url' => $complete_url,
            'params' => $prospect_id,
            'ls_response' => ''
        ]);
        $save_api_log->save();

        return $response->json();
    }

    function getLeadByProspectID($prospect_id)
    {
        $complete_url = $this->lead_url . 'LeadManagement.svc/Leads.Get?accessKey=' . $this->lead_access_key . '&secretKey=' . $this->lead_secret_key;
        $response = Http::post($complete_url, [
            'Parameter' => [
                "LookupName" => "ProspectID",
                "LookupValue" => $prospect_id,
                "SqlOperator" => "="
            ],
            "Columns" => [
                "Include_CSV" => "FirstName, LastName, Phone"
            ],
            "Paging" => [
                "PageIndex" => 1,
                "PageSize" => 1,
            ]
        ]);

        $save_api_log = LeadAPIResponseModel::query()->create([
            'user_id' => auth()->user()->id,
            'ls_url' => $complete_url,
            'params' => $prospect_id,
            'ls_response' => $response
        ]);
        $save_api_log->save();

        return $response->json();
    }
}
