@extends('layouts.app')
@section('content')

        <div class="row justify-content-center">
            <div class="col-md-12">

            @if(auth()->user()->isSuperAdmin())
                <div class="card mb-4">

                <div class="card-header d-flex justify-content-between">
                    <h4 class="card-title">Clients</h4>
                    <a href="{{ route('clients.create') }}" class="btn btn-primary float-end">Invite Client</a>
                </div>

                <div class="card-body">
                    @if (session('company_status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('company_status') }}
                        </div>
                    @endif

                    @include('partials.client_table', ['companies' => $companies, 'showCompany' => $user->isSuperAdmin()])
                    
                    @include('partials.list_footer', [
                    'shown' => $companies->count(),
                    'total' => $companiesTotal,
                    'viewAllUrl' => route('clients.index'),
                ])

                </div>
            </div>
            @endif

            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between">
                        <h3 class="text-lg font-semibold text-gray-900">Generated Short URL</h3>
                        @if(!auth()->user()->isSuperAdmin())
                        <a href="{{ route('short-urls.create') }}" class="btn btn-primary mb-0" >Generate</a>
                        @endif

                        @include('partials.filter', [
                        'action' => route('dashboard'),
                        'period' => $period,
                        'downloadUrl' => route('short-urls.download', ['period' => $period]),
                    ])
                </div>
            <div class="card-body bg-white">
                @if (session('short_url_status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('short_url_status') }}
                    </div>
                @endif

                @include('partials.short_urls_table', ['shortUrls' => $shortUrls, 'showCompany' => $user->isSuperAdmin()])
                
                @include('partials.list_footer', [
                        'shown' => $shortUrls->count(),
                        'total' => $shortUrlsTotal,
                        'viewAllUrl' => route('short-urls.index', ['period' => $period]),
                    ])
                </div>
            </div>
            </div>
            



                 @if(auth()->user()->isAdmin())
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">Team Members</h4>
                        <a href="{{ route('users.invite-team-member') }}" class="btn btn-primary float-end">Invite</a>
                    </div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif
                         @include('partials.user_table', ['teamMembers' => $teamMembers, 'showCompany' => $user->isSuperAdmin()])
                        
                            @include('partials.list_footer', [
                                'shown' => $teamMembers->count(),
                                'total' => $teamMembersTotal,
                                'viewAllUrl' => route('users.team_member_index'),
                            ])
                    </div>
                </div>
                @endif



                



            </div>
        </div>

@endsection