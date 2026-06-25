<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UserLoginRequest;
use App\Models\Client;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login(){
         
        if(auth()->check()){
           // dd('check');
            return redirect()->route('users.index');
        }
      // dd('not');
        return view('users.login');
    }
    public function authenticate(UserLoginRequest $request){
 
        // validate credentials
        if($request->validated()){
             
            if(auth()->attempt([
                'email' => $request->email,
                'password' => $request->password
            ])){
                //dd(auth()->user());
                $request->session()->regenerate();
                return redirect()->route('dashboard');
            }else{
                return redirect('users.login')->with(['error' => 'Login creadential missmatch']);
            }
        }
        //$credentials = $request->only('email', 'password');

       
    }
    public function inviteTeamMember(){
        return view('users.team_member');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();
        return view('users.index', compact('clients'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        if(auth()->user()->isMember()){
            abort(403);
       }
        // Generate random password
        $password = Str::password(12);
        if($request->validated()){
            $validated = $request->validated();
            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($password),
                'company_id' => $request->user()->company_id,
                'role' => $request->role,
            ]);

        }
        $userType = $request->role == 'admin' ? 'Team Member' : 'Company Admin';
        return redirect()
            ->route('dashboard')
            ->with('status', "{$userType} created. login credential: {$validated['email']} / {$password}");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function teamMemberIndex(Request $request){
        $user = $request->user();
        abort_unless($user->isAdmin(), 403);

        $teamMembers = $user->client->users()
            ->withCount('shortUrls')
            ->withSum('shortUrls', 'hits')
            ->latest()
            ->paginate(10);

        return view('users.team_member_index', [
            'teamMembers' => $teamMembers,
        ]);

    }
    public function logout(Request $request){
       auth()->logout();
       $request->session()->invalidate();
       $request->session()->regenerateToken();
       return redirect()->route('users.login');
    }
}
