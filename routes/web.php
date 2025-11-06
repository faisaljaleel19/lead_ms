<?php

use App\Http\Controllers\LeadListController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CheckLeadController;
use App\Http\Controllers\CreateLeadController;
use App\Http\Controllers\RequestLeadController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\RequestLeadCreateController;
use Illuminate\Support\Str;
use App\Mail\CreateLeadRequest;
use Wikimedia\IPSet;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Route::get('/', function () {
//    return view('Admin.dashboard');
//})->name('/');
Route::group(['middleware' => ['guest', 'block_ip']], function () {
    Route::get('/', [AuthController::class, 'redirectToMS'])->name('mslogin');
    Route::get('/login', [AuthController::class, 'redirectToMS'])->name('login');
    Route::get('/loginProcess', [AuthController::class, 'handleMSCallback']);
    Route::get('/logoutGuest', [AuthController::class, 'logoutGuest'])->name('logoutGuest');
});

//Auth::routes();

Route::group(['middleware' => ['auth', 'role:super_admin|admin|user|so_admin|gr_user', 'block_ip']], function() {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::group(['middleware' => 'permission:check_leads'], function() {
        Route::get('/check_leads', [CheckLeadController::class, 'index'])->name('check_leads');
        Route::post('/search_lead', [CheckLeadController::class, 'getLead'])->name('search_lead');
    });

    Route::group(['middleware' => 'permission:request_lead_create|request_lead_list|request_lead_view'], function() {
        Route::get('/request_form', [RequestLeadController::class, 'index'])->name('request_form');
        Route::post('/request_lead', [RequestLeadController::class, 'requestLead'])->name('request_lead');
        Route::get('/request_list', [RequestLeadController::class, 'requestList'])->name('request_list');
        Route::get('/view_lead_request/{id}', [RequestLeadController::class, 'viewLeadRequest'])->name('view_lead_request');
    });

    Route::group(['middleware' => 'permission:request_lead_delete'], function() {
        Route::post('/delete_request_lead', [RequestLeadController::class, 'delete_request_lead'])->name('delete_request_lead');
    });

    Route::group(['middleware' => 'permission:create_lead_request_create|create_lead_request_list|create_lead_request_view'], function() {
        Route::get('/create_lead', [CreateLeadController::class, 'index'])->name('create_lead');
        Route::post('/create_lead_form', [CreateLeadController::class, 'createLeadForm'])->name('create_lead_form');
        Route::get('/create_lead_list', [CreateLeadController::class, 'createLeadList'])->name('create_lead_list');
        Route::get('/view_created_lead/{id}', [CreateLeadController::class, 'viewCreateLead'])->name('view_created_lead');
    });

    Route::group(['middleware' => 'permission:create_lead_request_delete'], function() {
        Route::post('/delete_create_lead_request', [CreateLeadController::class, 'delete_create_lead_request'])->name('delete_create_lead_request');
    });

    Route::group(['middleware' => 'permission:lead_creation_request_full_list|lead_creation_request_user_list'], function() {
        Route::get('/request_create_lead_view', [RequestLeadCreateController::class, 'index'])->name('request_create_lead_index');
        Route::post('/request_create_lead', [RequestLeadCreateController::class, 'createRequestForLead'])->name('request_create_lead');
        Route::get('/request_create_lead_list', [RequestLeadCreateController::class, 'createRequestList'])->name('request_create_lead_list');
        Route::get('/view_request_lead_creation/{id}', [RequestLeadCreateController::class, 'viewRequestLeadCreation'])->name('view_request_lead_creation');
    });

    Route::group(['middleware' => 'permission:lead_creation_request_update'], function() {
        Route::post('/change_status_create_lead', [RequestLeadCreateController::class, 'changeStatusCreateLead'])->name('change_status_create_lead');
    });

    Route::get('/user_profile/{microsoft_id}', [UserController::class, 'userProfile'])->name('user_profile');
    Route::post('/user_profile/update', [UserController::class, 'userUpdate'])->name('user_profile_update');

    Route::group(['middleware' => 'permission:user_list'], function() {
        Route::get('/users', [UserController::class, 'index'])->name('users');
        Route::get('/user_list', [UserController::class, 'userList'])->name('user_list');
        Route::get('/view_user/{id}', [UserController::class, 'viewUser'])->name('user_view');
    });

    Route::group(['middleware' => 'permission:user_modify'], function() {
        Route::post('/users/get_user', [UserController::class, 'getUser'])->name('users_get_user');
        Route::post('/users/update', [UserController::class, 'updateUser'])->name('users_update');
    });

    Route::group(['middleware' => 'permission:user_delete'], function() {
        Route::post('/users/delete', [UserController::class, 'deleteUser'])->name('users_delete');
    });

    Route::get('/lead/list_view', [LeadListController::class, 'index'])->name('lead_list_view');
    Route::post('/lead/list', [LeadListController::class, 'fetchLeadList'])->name('fetch_leads');

    Route::get('/lead/notes/{prospect_id}', [LeadListController::class, 'viewNotes'])->name('view_notes');
    Route::post('/lead/notes/fetch_notes', [LeadListController::class, 'fetchNotes'])->name('fetch_notes');
    Route::post('/lead/notes/fetch_users', [LeadListController::class, 'getMSUsers'])->name('fetch_users');
    Route::post('/lead/notes/get_lead_id', [LeadListController::class, 'getLeadByID'])->name('get_lead_id');
});

Route::get('/test_string', function(){
   return redirect('/generate_string');
});

//Route::get('/generate_string', function(Request $request){
//    if(Auth::check())
//    {
//        echo "Authenticated";
//    }
//    else
//    {
//        echo "Not Authenticated";
//    }
//})->middleware('block_ip');

Route::get('/testing', function(){
    $checkTime = \Carbon\Carbon::parse('2024-01-31 13:50:00', 'Asia/Dubai')->diffInMinutes(now('Asia/Dubai'));
    dd($checkTime);
});
