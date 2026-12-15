A new message was sent through your portfolio contact form.

Name: {{ trim(($contact['first_name'] ?? '').' '.($contact['last_name'] ?? '')) }}
Email: {{ $contact['email'] }}
Subject: {{ $contact['subject'] ?? 'No subject' }}

Message:
{{ $contact['message'] }}
