<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .otp-box {
            font-size: 24px;
            font-weight: bold;
            background-color: #f0f0f0;
            padding: 15px;
            text-align: center;
            letter-spacing: 4px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .footer {
            font-size: 12px;
            color: #888;
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <h2>One-Time Password (OTP)</h2>
        <p>Hi ,{{ $name?? null }}</p>
        <p>Your OTP code is:</p>
        <div class="otp-box">{{$msg ?? $otp}}</div>
        <p>Please use this code to proceed. It is valid for 5 minutes.</p>
        <p>If you did not request this, please ignore this email.</p>

        <div class="footer">
            &copy; 2025 Your Company Name. All rights reserved.
        </div>
    </div>
</body>
</html>