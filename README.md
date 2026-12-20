# Portifolio
 This show cases my work and the tech stack i do

## Contact messages

The public contact form asks for a name, phone number, and message. Submissions are stored in the `contacts` table and emailed to `CONTACT_NOTIFICATION_EMAIL`; the form confirms that the message reached the configured mail transport. The private inbox is available at `/messages`; set `CONTACT_INBOX_PASSWORD` before using it.

Configure these values in the deployment environment (do not commit `.env` or mail credentials):

- `MAIL_MAILER=smtp`
- `MAIL_HOST=smtp.gmail.com`
- `MAIL_PORT=587`
- `MAIL_SCHEME=smtp`
- `MAIL_USERNAME` and `MAIL_PASSWORD` with the Gmail account and a newly generated app password
- `MAIL_FROM_ADDRESS` with the sender address
- `CONTACT_NOTIFICATION_EMAIL` with the destination inbox (defaults to `MAIL_USERNAME`)
- `CONTACT_INBOX_PASSWORD` with a strong, unique password for `/messages`

Run `php artisan migrate --force` after deployment to add the contact phone field while retaining existing messages. The contact route is rate-limited to reduce mail abuse.
