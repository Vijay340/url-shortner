
@extends('layouts.app')
@section('content')
<div class="card mb-3">
                <div class="card-header d-flex justify-content-between">
                        <h3 class="text-lg">Generated Short URL</h3>
                        @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('clients.create') }}" class="btn btn-primary float-end">Invite Client</a>
                        @endif
                </div>
            <div class="card-body bg-white">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                @include('partials.client_table', ['companies' => $companies])
                
               <div class="mt-4">{{ $companies->links() }}</div>
                </div>
            </div>
@endsection