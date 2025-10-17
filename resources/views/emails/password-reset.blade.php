
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Your Password</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f6f6f6;
      margin: 0;
      padding: 30px;
    }

    .email-wrapper {
      max-width: 600px;
      margin: auto;
      background-color: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    h2 {
      text-align: center;
      color: #333;
    }

    p {
      font-size: 16px;
      color: #555;
      line-height: 1.6;
    }

    .button {
      display: inline-block;
      background-color: #007bff;
      color: #fff;
      padding: 12px 20px;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      margin: 20px 0;
    }

    .footer {
      font-size: 13px;
      color: #999;
      text-align: center;
      margin-top: 40px;
    }
  </style>
</head>
<body>
  <div class="email-wrapper">
    <h2>Password Reset Request</h2>

    <p>Hi {{ $name }},</p>

    <p>We received a request to reset your password. Click the button below to set a new one:</p>

    <p style="text-align:center;">
      <a href="{{ $resetUrl }}" class="button">Reset Password</a>
    </p>

    <p>This password reset link will expire in 60 minutes.</p>

    <p>If you did not request a password reset, no further action is required.</p>

    <div class="footer">
      &copy; {{ date('Y') }} Intileo Technology. All rights reserved.
    </div>
  </div>
</body>
</html>
