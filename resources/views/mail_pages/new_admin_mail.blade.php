<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>New Admin Registered</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      background-color: #f4f4f4;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 20px;
    }

    .mail-box {
      max-width: 600px;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 0 15px rgba(0,0,0,0.05);
    }

    .mail-box h2 {
      color: #6f42c1;
      margin-bottom: 20px;
    }

    .info {
      font-size: 16px;
      line-height: 1.6;
      color: #333;
    }

    .info strong {
      color: #d63384;
    }

    .footer {
      margin-top: 30px;
      font-size: 12px;
      color: #888;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="mail-box">
  <h2>New Admin Registered</h2>

  <div class="info">
    <p><strong>Name:</strong> {{ $admin->name }}</p>
    <p><strong>Email:</strong> {{ $admin->email }}</p>
  </div>

  <div class="footer">
    &copy; {{ date('Y') }} Your Company. This is an automated message.
  </div>
</div>

</body>
</html>
