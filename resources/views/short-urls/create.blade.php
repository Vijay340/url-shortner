@extends('layouts.app')
@section('content')

        <div class="row justify-content-center">
            <div class="col-md-12">
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Generate Short URL</h3>        
                </div>
            <div class="card-body bg-white">
                <form method="POST" action="{{ route('short-urls.store') }}" class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <input type="url" name="long_url"  placeholder="https://example.com/very/long/path" value="" class="form-control mb-3 @error('long_url') is-invalid @enderror ">
                        @error('long_url') <small class="mb-2 invalid-feedback"> {{ $message }} </small> @enderror
                        <button type="submit" class="btn btn-primary">
                            Generate
                        </button>
                    </form>
                </div>
            </div>
        </div>
        </div>

@endsection