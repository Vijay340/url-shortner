
@extends('layouts.app')
@section('content')
<div class="card mb-3">
                <div class="card-header d-flex justify-content-between">
                        <h3 class="text-lg">Generated Short URL</h3>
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
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                @include('partials.short_urls_table', ['shortUrls' => $shortUrls, 'showCompany' => $user->isSuperAdmin()])
                
                <div class="mt-4">{{ $shortUrls->links() }}</div>
                </div>
            </div>
@endsection