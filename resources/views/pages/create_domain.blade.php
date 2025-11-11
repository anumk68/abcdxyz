@extends('pages.layouts.app')

@section('title', 'Register Domain')

@section('content')
  <div class="container mt-4">
    <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Create Domain / Hosting</h5>
    </div>
    <div class="card-body">
      <form action="{{ route('domains.store') }}" method="POST">
      @csrf

      <div class="row g-3">
        <div class="col-md-6">
        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
          placeholder="My Domain" value="{{ old('name') }}">
        @error('name')
      <div class="invalid-feedback">{{ $message }}</div>
      @enderror
        </div>

        <div class="col-md-6">
        <label for="type" class="form-label">Type</label>
        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror">
          <option value="">Select type</option>
          <option value="Domain" {{ old('type') == 'Domain' ? 'selected' : '' }}>Domain</option>
          <option value="Hosting" {{ old('type') == 'Hosting' ? 'selected' : '' }}>Hosting</option>
        </select>
        @error('type')
      <div class="invalid-feedback">{{ $message }}</div>
      @enderror
        </div>

        <div class="col-12">
        <label for="url" class="form-label">Site URL</label>
        <input type="text" name="url" id="url" class="form-control @error('url') is-invalid @enderror"
          placeholder="https://example.com" value="{{ old('url') }}">
        @error('url')
      <div class="invalid-feedback">{{ $message }}</div>
      @enderror
        </div>

        <div class="col-md-6">
        <label for="expiration_date" class="form-label">Expiration Date</label>
        <input type="date" name="expiration_date" id="expiration_date"
          class="form-control @error('expiration_date') is-invalid @enderror" value="{{ old('expiration_date') }}">
        @error('expiration_date')
      <div class="invalid-feedback">{{ $message }}</div>
      @enderror
        </div>

        <div class="col-md-6">
        <label for="company" class="form-label">Company</label>
        <input type="text" name="company" id="company" class="form-control @error('company') is-invalid @enderror"
          placeholder="e.g., GoDaddy, Bluehost" value="{{ old('company') }}">
        @error('company')
      <div class="invalid-feedback">{{ $message }}</div>
      @enderror
        </div>

        <div class="col-12">
        <button type="submit" class="btn btn-primary w-40">Submit</button>
        </div>
      </div>
      </form>
    </div>
    </div>
  </div>
@endsection