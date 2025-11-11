@extends('pages.layouts.app')

@section('title', 'Expiring Domains')

@section('content')

<div class="container mt-4">
  <h3 class="fw-bold text-center text-md-start mb-3">Domains Expiring In Next 15 Days</h3>

  @if ($expiringDomains && $expiringDomains->count())
  <div class="d-flex justify-content-end mb-3">
    <form action="{{ route('domains.sendMail') }}" method="POST">
      @csrf
      <button type="submit" class="btn btn-primary">
        Send Mail
      </button>
    </form>
  </div>
  @endif

  <div class="card shadow-sm">
    <div class="card-body p-0">

      @if ($expiringDomains->isEmpty())
        <p class="p-3 mb-0">No domains are expiring within the next 15 days.</p>
      @else
     
        <div class="table-responsive">
          <table class="table table-striped mb-0 align-middle">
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
              @foreach ($expiringDomains as $index => $domain)
                <tr>
                  <td>{{ $index + 1 }}</td>
                  <td>{{ $domain->name }}</td>
                  <td>{{ $domain->type }}</td>
                  <td><a href="{{ $domain->url }}" target="_blank">{{ $domain->url }}</a></td>
                 <td>{{ $domain->expiration_date->format('d, M Y') }}</td>

                  <td>{{ $domain->company }}</td>
                  <td>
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
          {{ $expiringDomains->links() }}
        </div>
      @endif

    </div>
  </div>
 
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

</div>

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
