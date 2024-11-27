<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Request</title>
</head>
<body>
    <h1>Hello,</h1>
    <p>You requested to reset your password. Click the link below to proceed:</p>
    <a href="{{ $resetUrl }}">{{ $resetUrl }}</a>
    <p>If you did not request a password reset, please ignore this email.</p>
    <p>Regards,<br>Your Team</p>
</body>
</html>
