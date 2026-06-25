<?php

use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\controllers\DashboardController;
use App\Http\controllers\ShortUrlController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[UserController::class, 'login'])->name('users.login');
Route::get('/logout', [UserController::class, 'logout'])->name('users.logout');
Route::post('/authenticate', [UserController::class, 'authenticate'])->name('users.authenticate');


Route::middleware(['auth'])->group(function(){
    Route::get('/short-urls/download',[ShortUrlController::class, 'download'])->name('short-urls.download');
    Route::get('/users/team-member-index', [UserController::class,'teamMemberIndex'])->name('users.team_member_index');
    Route::resource('users', UserController::class);
    Route::resource('clients',ClientController::class);
    Route::resource('short-urls', ShortUrlController::class);
    Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard');
    Route::get('/invite-team-member',[UserController::class, 'inviteTeamMember'])->name('users.invite-team-member');
    Route::get('/short-urls', [ShortUrlController::class, 'index'])->name('short-urls.index');

    
    
});
Route::get('/s/{code}', [ShortUrlController::class,'countHits'])->name('short-urls.resolve');
Route::middleware('guest')->group(function(){
    Route::get('/login', [UserController::class, 'login'])
        ->name('login');
});
