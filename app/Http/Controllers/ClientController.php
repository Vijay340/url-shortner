<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreClientRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;


class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $companies = Client::query()
            ->withCount(['users', 'shortUrls'])
            ->withSum('shortUrls', 'hits')
            ->latest()
            ->paginate(5);

        return view('clients.index', [
            'companies' => $companies,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request)
    {
       

        // Generate random password
        $password = Str::password(12);
        if($request->validated()){
            $validated = $request->validated();
            
             DB::transaction(function () use ($validated, $password) {
                $company = Client::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                ]);
               // dd($company->id);

                User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($password),
                    'company_id' => $company->id,
                    'role' => 'admin',
                ]);
            });

        }
       

        return redirect()
            ->route('dashboard')
            ->with('company_status', "Company created. Admin login: {$validated['email']} / {$password}");
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        //
    }
}
