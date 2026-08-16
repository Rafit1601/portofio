<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Message</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f7f7f7; padding: 30px; color: #222;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 10px;">
        <h2 style="margin-top: 0; color: #0b3d91;">New Contact Message</h2>

        <p><strong>Name:</strong> {{ $name }}</p>
        <p><strong>Email:</strong> {{ $email }}</p>
        <p><strong>Subject:</strong> {{ $subject }}</p>

        <div style="margin-top: 20px; padding: 20px; background: #f4f8ff; border-left: 4px solid #0b3d91; border-radius: 6px;">
            <p style="margin: 0; white-space: pre-line;">{{ $message }}</p>
        </div>
    </div>
</body>
</html>
