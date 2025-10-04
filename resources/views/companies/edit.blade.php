@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Company</h1>
    <a href="{{ route('companies.index') }}" class="btn btn-secondary mb-3">Back to List</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('companies.update', $company->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Company Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $company->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $company->email) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Current Logo</label><br>
            @if($company->logo)
                <img src="{{ asset('storage/' . $company->logo) }}" width="100" alt="Logo">
            @else
                <span>No logo uploaded</span>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Change Logo (jpg, png)</label>
            <input type="file" name="logo" class="form-control" accept=".jpg,.png">
            <small class="text-muted">Uploading a new logo will replace the existing one.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Website</label>
            <input type="text" name="website" class="form-control" value="{{ old('website', $company->website) }}">
        </div>

        <button type="submit" class="btn btn-success">Update Company</button>
    </form>
</div>
@endsection
