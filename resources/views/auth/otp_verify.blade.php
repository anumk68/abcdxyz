<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>OTP Verification</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #6f42c1, #d63384);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .otp-box {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      width: 100%;
      text-align: center;
    }

    .otp-input {
      width: 45px;
      height: 50px;
      font-size: 20px;
      text-align: center;
      margin: 0 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .otp-input:focus {
      border-color: #d63384;
      box-shadow: 0 0 0 0.2rem rgba(214, 51, 132, 0.25);
      outline: none;
    }

    .btn-primary {
      background-color: #6f42c1;
      border-color: #6f42c1;
    }

    .btn-primary:hover {
      background-color: #5a379e;
      border-color: #5a379e;
    }

    .resend-link {
      color: #d63384;
      text-decoration: none;
    }

    .resend-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="otp-box">
  <h4 class="mb-3">Enter OTP</h4>
  <p class="text-muted">We have sent a 4-digit verification code to your email</p>

  <form id="otpForm" action="{{ route('register.otp_verify') }}" method="post">
    @csrf
    <input type="hidden" name="email" value="{{ $email }}">
    <div class="d-flex justify-content-center mb-4">
      <input type="text" name="otp" maxlength="4" class="form-control text-center" placeholder="Enter OTP" required>
    </div>
    <button type="submit" class="btn btn-primary w-100 mb-2">Verify</button>
  </form>
 
  <form action="{{ route('register.resend_otp') }}" method="post">
    @csrf
    
    <button type="submit" class="btn btn-link resend-link p-0">Resend OTP</button>
  </form>


 
  </form>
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

  <!-- Scripts -->
  
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const toastElList = [].slice.call(document.querySelectorAll('.toast'));
      toastElList.forEach(function (toastEl) {
        new bootstrap.Toast(toastEl, { delay: 4000 }).show();
      });
    });
  </script>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    

</body>
</html>
