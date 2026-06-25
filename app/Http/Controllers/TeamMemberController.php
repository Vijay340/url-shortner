<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function index(Request $request){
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
}
