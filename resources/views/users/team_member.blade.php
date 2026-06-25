

  @extends('layouts.app')
  @section('content')
    <div class="row d-flex justify-content-center">
      <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header">
                <h3 class="mb-5">Invite New Team Member</h3>
            </div>

          <div class="card-body ">
            <form action="{{ route('users.store') }}" method="POST">
              @csrf
            <div class="mb-3">
              <label class="form-label" >Name</label>
              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" />
              @error('name')<small class="invalid-feedback">{{ $message }}</small>@enderror
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"/>
              @error('email') <small class="invalid-feedback"> {{ $message }} </small> @enderror
            </div>

            <div class="mb-3">
                <label class="block">Role</label>
                <select name="role" class="dropdown rounded-md">
                    <option value="member" @selected(old('role') === 'member')>Member</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
            </div>

            <button class="btn btn-primary btn-lg btn-block" type="submit">Send Invitation</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    @endsection
 