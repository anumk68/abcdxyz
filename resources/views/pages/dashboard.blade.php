@extends('pages.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">
  <h2 class="mb-4 fw-bold text-center text-md-start">Dashboard Overview</h2>

  <div class="row g-4">
 
    <div class="col-12 col-sm-6 col-lg-4">
      <div class="card shadow-sm border-start border-primary border-4 h-100">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-muted mb-1">Total Domains / Hosting</h6>
            <h3 class="text-primary fw-bold">{{ $total_domains ?? 0 }}</h3>
          </div>
          <div class="display-5 text-primary">
            <i class="bi bi-globe2"></i>
          </div>
        </div>
      </div>
    </div>
 
    <div class="col-12 col-sm-6 col-lg-4">
      <div class="card shadow-sm border-start border-danger border-4 h-100">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-muted mb-1">Expiring in Next 15 Days</h6>
            <h3 class="text-danger fw-bold">{{ $totalexpiringDomains ?? 0 }}</h3>
          </div>
          <div class="display-5 text-danger">
            <i class="bi bi-exclamation-triangle-fill"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
      <div class="card shadow-sm border-start border-warning border-4 h-100">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-muted mb-1">Notification Emails</h6>
            <h3 class="text-warning fw-bold">{{ $notification_emails ?? 0 }}</h3>
          </div>
          <div class="display-5 text-warning">
            <i class="bi bi-alarm-fill"></i>
          </div>
        </div>
      </div>
    </div>

  </div>
  
  

</div>
@endsection
