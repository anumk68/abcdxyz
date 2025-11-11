@extends('pages.layouts.app')

@section('title', 'All Domains')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

@section('content')
<div class="container mt-4">
  <h3 class="mb-3">All Domains / Hosting</h3>
  <span class="text-success">Hover specific name to know registeration date.</span>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      @if ($domains->isEmpty())
      <p class="p-3 mb-0">No domains found.</p>
      @else
      <div class="table-responsive p-4">
        <table class="table table-striped mb-0" id="myTable">
          <thead class="table-light">
            <tr>
              <th>Sr.no</th>
              <th>Name</th>
              <th>Type</th>
              <th>Site URL</th>
              <th>Expiration Date</th>
              <th>Company</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($domains as $index => $domain)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td title="Registered On: {{ $domain->created_at->format('d M Y') }}">{{ $domain->name }}..</td>
              <td>{{ $domain->type }}</td>
              <td>
                <a href="{{ $domain->url }}" target="_blank" class="text-decoration-none text-primary">
                  {{ Str::limit($domain->url, 30) }}
                </a>
              </td>
              <td>
                @if ($domain->expiration_date)
                {{ $domain->expiration_date->format('d, M Y') }}
                @else
                null
                @endif
              </td>
              <td>{{ $domain->company }}</td>

              <td class="">
                <form action="{{ route('domains.destroy', $domain->id) }}" method="get"
                  onsubmit="return confirm('Are you sure you want to delete this domain?');">
                  @csrf
                  <button type="submit" class="btn btn-sm btn-danger">
                    <i class="fas fa-trash-alt"></i>
                  </button>

                </form>
                <button class="btn btn-sm btn-warning update-btn"
                            data-id="{{ $domain->id }}"
                            data-date="{{ $domain->expiration_date->format('Y-m-d') }}"
                            data-bs-toggle="modal"
                            data-bs-target="#updateDateModal">
                      <i class="bi bi-pencil-square"></i>
                    </button>
              </td>
            </tr>
            @endforeach
          </tbody>

        </table>
      </div>

      <div class="p-3">


      </div>
      <!-- //modal to updated date -->
       <div class="modal fade" id="updateDateModal" tabindex="-1" aria-labelledby="updateDateModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <form id="updateDateForm" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Update Expiration Date</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <input type="hidden" id="domainId" name="domain_id">
                <div class="mb-3">
                  <label for="expiration_date" class="form-label">New Expiration Date</label>
                  <input type="date" name="expiration_date" id="expiration_date" class="form-control" required>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <!-- //modal to updated date ends -->
      @endif
    </div>
  </div>
</div>


<!-- //script to update date -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const updateButtons = document.querySelectorAll('.update-btn');

      updateButtons.forEach(button => {
        button.addEventListener('click', function () {
          const domainId = this.dataset.id;
          const expirationDate = this.dataset.date;
          const form = document.getElementById('updateDateForm');
          form.action = `/domains/${domainId}/update-date`;
          document.getElementById('expiration_date').value = expirationDate;
        });
      });
    });
  </script>



@endsection