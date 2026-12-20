<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f4f6fa;color:#19202c;font-family:Arial,sans-serif;line-height:1.6;">
    <main style="max-width:600px;margin:0 auto;padding:28px;background:#fff;border:1px solid #e4e8ef;border-radius:12px;">
        <h1 style="margin-top:0;font-size:22px;">New portfolio message</h1>
        <p>You received a message through the contact form.</p>
        <p><strong>Name:</strong> {{ trim(($contact['first_name'] ?? '').' '.($contact['last_name'] ?? '')) }}</p>
        <p><strong>Phone:</strong> <a href="tel:{{ $contact['phone'] }}">{{ $contact['phone'] }}</a></p>
        <p><strong>Message:</strong></p>
        <p style="white-space:pre-wrap;">{{ $contact['message'] }}</p>
    </main>
</body>
</html>
