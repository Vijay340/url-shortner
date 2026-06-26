@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-12 col-lg-10 col-md-8 col-sm-6">
        <div class="card-header">
            <h3 class="card-title">Invite New Client

            </h3>
        </div>
        <div class="card-body">
            

            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            <form action="{{ route('clients.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{old('name')}}">
                    @error('name')<small class="invalid-feedback">{{ $message }} </small>@enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{old('email')}}">
                    @error('email')<small class="invalid-feedback">{{ $message }} </small>@enderror
                </div>
                <button type="submit" class="btn btn-primary">Send Invitation</button>
        </div>
    </div>
</div>
@endsection