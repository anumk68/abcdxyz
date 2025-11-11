<!-- resources/views/layouts/app.blade.php -->
<?php

use Illuminate\Support\Facades\Session;

$adminId = Session::get('admin_id');
$adminName = Session::get('admin_name');
$adminEmail = Session::get('admin_email');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Admin Panel')</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('public/assets/images/user_fav.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- for datatable -->
   <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">


<link href="https://fonts.googleapis.com/css?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
      background-color: #8080802e;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }

    .content {
      margin-left: 240px;
      padding: 20px;
    }

    /* //styling of data table /alldomains page */
    table#myTable {
        padding: 15px;
    }

    @media (max-width: 768px) {
      .content {
        margin-left: 0;
      }

      #sidebar-wrapper {
        display: none;
      }
    }

    .bg-dark {
        background-color: rgb(17 69 120) !important;
    }
  </style>
</head>

<body>

  @include('pages.layouts.navbar')

  <div class="d-flex">
    @include('pages.layouts.sidebar')

    <div class="content w-100">
      @yield('content')
    </div>
  </div>


  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
    @if(session('success'))
    <div class="toast align-items-center text-bg-success border-0 show" role="alert">
      <div class="d-flex">
        <div class="toast-body">{{ session('success') }}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
    @endif

    @if(session('error'))
    <div class="toast align-items-center text-bg-danger border-0 show" role="alert">
      <div class="d-flex">
        <div class="toast-body">{{ session('error') }}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
    @endif
  </div>

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const toastElList = [].slice.call(document.querySelectorAll('.toast'));
      toastElList.forEach(function(toastEl) {
        new bootstrap.Toast(toastEl, {
          delay: 4000
        }).show();
      });
    });


    //toggle button functionality
    document.getElementById('auto_email_toggle').addEventListener('change', function() {
        const isEnabled = this.checked ? 1 : 0;

        $.ajax({
          url: '{{ route('settings.toggleAutoEmail') }}',
          type: 'POST',
          data:{
            _token: '{{ csrf_token() }}',
              automated_email: isEnabled
          },
          success:function(response){
            if(response.success!== ""){
              location.reload();
            }
          },
          error:function(error){
            console.log(error);
            alert('Something Went Wrong!');
          }
        });

    });
    //toggle button functionality ends
  </script>

  <!-- //for datatable -->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- //for datatable -->
   <script>
    $(document).ready(function () {
        $('#myTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search domains..."
            },
            columnDefs: [
                { orderable: false, targets: [6] } // Disable sorting on 'Action' column
            ]
        });
    });
    </script>

</body>

</html>