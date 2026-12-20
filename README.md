# Portifolio
 This show cases my work and the tech stack i do

## Contact messages

The public contact form asks for a name, phone number, and message, then emails it to `CONTACT_NOTIFICATION_EMAIL` without storing it in the database. The private inbox at `/messages` contains messages saved before database storage was removed; set `CONTACT_INBOX_PASSWORD` before using it.

Configure these values in the deployment environment (do not commit `.env` or mail credentials):

- `MAIL_MAILER=smtp`
- `MAIL_HOST=smtp.gmail.com`
- `MAIL_PORT=587`
- `MAIL_SCHEME=smtp`
- `MAIL_USERNAME` and `MAIL_PASSWORD` with the Gmail account and a newly generated app password
- `MAIL_FROM_ADDRESS` with the sender address
- `CONTACT_NOTIFICATION_EMAIL` with the destination inbox (defaults to `MAIL_USERNAME`)
- `CONTACT_INBOX_PASSWORD` with a strong, unique password for `/messages`

The contact route is rate-limited to reduce mail abuse. If mail delivery fails, the form tells the sender the message was not sent or stored and provides the urgent contact number.
