@extends('pages.layouts.app')

@section('title', 'All Domains')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

@section('content')
<div class="container mt-4">
  <h3 class="mb-3">Notification Emails</h3>
  <span class="text-success">These emails will get notification of domain/hosting expiry**</span>

  <div class="card shadow-sm mt-3">
    <div class="card-body p-0">
      @if ($domains->isEmpty())
      <p class="p-3 mb-0">No domains found.</p>
      @else
      <div class="table-responsive">
        <table class="table table-striped mb-0">
          <thead class="table-light">
            <tr>
              <th>Sr.no</th>
              <th>Email</th>
              <th>Created At</th>
              <th>Updated At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($domains as $index => $domain)
            <tr>
              <td>{{ $index + 1 }}.</td>
              <td>{{ $domain->email }}</td>
              <td>{{ $domain->created_at->format('d M,y h:i:s a') }}</td>
              <td>{{ $domain->updated_at->format('d M,y h:i:s a') }}</td>
              <td>
                <form action="{{ route('notification.emails.destroy', $domain->id) }}" method="get"
                  onsubmit="return confirm('Are you sure you want to delete this email?');">
                  @csrf
                  <button type="submit" class="btn btn-sm btn-danger">
                    <i class="fas fa-trash-alt"></i>
                  </button>

                </form>
              </td>
            </tr>
            @endforeach
          </tbody>

        </table>
      </div>

      
      @endif
    </div>
  </div>
</div>
@endsection