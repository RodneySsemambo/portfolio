# Portifolio
 This show cases my work and the tech stack i do

## Contact messages

The public contact form stores submissions in the `contacts` table and sends an email notification to `CONTACT_NOTIFICATION_EMAIL`. The private inbox is available at `/messages`; set `CONTACT_INBOX_PASSWORD` before using it.

Configure these values in the deployment environment (do not commit `.env` or mail credentials):

- `MAIL_MAILER=smtp`
- `MAIL_HOST=smtp.gmail.com`
- `MAIL_PORT=587`
- `MAIL_SCHEME=smtp`
- `MAIL_USERNAME` and `MAIL_PASSWORD` with the Gmail account and a newly generated app password
- `MAIL_FROM_ADDRESS` with the sender address
- `CONTACT_NOTIFICATION_EMAIL` with the destination inbox (defaults to `MAIL_USERNAME`)
- `CONTACT_INBOX_PASSWORD` with a strong, unique password for `/messages`

Run `php artisan migrate --force` after deployment to ensure the contacts table exists. The contact route is rate-limited to reduce mail abuse.
