<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Your ShioriList Password</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #0f172a; color: #e2e8f0; padding: 24px;">
    <div style="max-width: 520px; margin: 0 auto; background-color: #1e293b; border-radius: 12px; padding: 24px; border: 1px solid #334155;">
        <h2 style="color: #818cf8; margin-top: 0;">ShioriList Password Reset</h2>
        <p>Hi {{ $user->name }},</p>
        <p>We received a request to reset your ShioriList account password. Click the button below to choose a new password:</p>
        <p style="margin: 24px 0;">
            <a href="{{ $resetUrl }}" style="display: inline-block; background-color: #4f46e5; color: #ffffff; text-decoration: none; padding: 12px 20px; border-radius: 8px; font-weight: bold;">
                Reset Password
            </a>
        </p>
        <p style="font-size: 13px; color: #94a3b8;">This link will expire in 60 minutes. If you did not request a password reset, you can safely ignore this email.</p>
    </div>
</body>
</html>
