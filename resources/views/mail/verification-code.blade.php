<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify your email</title>
</head>
<body style="margin: 0; background: #f8f9fc; font-family: Arial, sans-serif; color: #1b1d29;">
<div style="max-width: 680px; margin: 40px auto; padding: 24px;">
    <div style="background: #ffffff; border: 1px solid #e0e3ed; border-radius: 24px; padding: 48px;">
        <h1>Verify your email address</h1>

        <h2>Hello, {{ $user->fullName }}</h2>

        <p>Welcome to GrowthKonnect!</p>

        <p>
            Enter the following code in the GrowthKonnect app:
        </p>

        <div
            style="margin: 32px 0; padding: 20px; background: #f0efff; border-radius: 12px; text-align: center; font-size: 36px; font-weight: bold; letter-spacing: 10px; color: #4f46e5;">
            {{ $code }}
        </div>

        <p>
            This code expires after {{ $expiresInMinutes }} minutes.
        </p>

        <p>
            If you did not create a GrowthKonnect account, you can safely ignore this email.
        </p>
    </div>
</div>
</body>
</html>
