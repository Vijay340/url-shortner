
@extends('layouts.app')
@section('content')
<div class="card mb-3">
                <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">Team Members</h4>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('users.invite-team-member') }}" class="btn btn-primary float-end">Invite</a>
                            @endif  
                </div>
            <div class="card-body bg-white">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                @include('partials.user_table', ['teamMembers' => $teamMembers])
                
               <div class="mt-4">{{ $teamMembers->links() }}</div>
                </div>
            </div>
@endsection