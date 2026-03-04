# Mail setup (forgot password & other emails)

For **forgot password** and other emails to work when deployed, use a real mail driver. Below are **free** options that deliver to real inboxes.

---

## Recommended free options

### 1. **Resend** (recommended)

- **Free tier:** 3,000 emails/month, 100/day
- **Laravel:** Built-in driver (`resend`)
- **Setup:** [resend.com](https://resend.com) → Sign up → API Keys → Create key

**`.env` (production):**

```env
MAIL_MAILER=resend
RESEND_API_KEY=re_xxxxxxxxxxxx
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

**For testing (no domain verification):** use Resend’s sending address so you don’t have to verify a domain:

```env
MAIL_FROM_ADDRESS="onboarding@resend.dev"
MAIL_FROM_NAME="${APP_NAME}"
```

For production, add and verify your own domain at [resend.com/domains](https://resend.com/domains), then use e.g. `noreply@yourdomain.com`.

You must add the Resend package:

```bash
composer require resend/resend-laravel
```

Then in `config/mail.php` the `resend` driver is already defined; no extra config needed.

---

### 2. **Brevo** (formerly Sendinblue)

- **Free tier:** 300 emails/day
- **Laravel:** Use SMTP (no extra package)

**Setup:** [brevo.com](https://www.brevo.com) → Sign up → SMTP & API → SMTP

**`.env` (production):**

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME=your-login-email@example.com
MAIL_PASSWORD=your-smtp-key-from-brevo
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Use the **SMTP key** from Brevo (not your account password).

---

### 3. **Mailtrap** (testing only)

- **Free:** Inbox that catches all emails (no real delivery)
- **Use for:** Local / staging so you don’t send real emails

**`.env` (local/testing):**

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=null
```

---

## Deployed (production) checklist

To avoid **500 errors** on Forgot password when the site is live:

1. **Set these in your server `.env`:**
   - `APP_URL=https://your-domain.com` (use your real URL with `https`)
   - `MAIL_MAILER=resend`
   - `RESEND_API_KEY=re_xxxx` (your real API key)
   - `MAIL_FROM_ADDRESS=onboarding@resend.dev` (or a verified domain address)
   - `MAIL_FROM_NAME="${APP_NAME}"`

2. **Clear config cache after editing `.env`:**
   ```bash
   php artisan config:clear
   ```
   If you use `php artisan config:cache`, run it again after changing `.env`.

3. **If Forgot password still fails:** check `storage/logs/laravel.log` on the server. Mail errors are logged there instead of returning 500.

---

## After changing `.env`

```bash
php artisan config:clear
```

Then try **Forgot password** on the site; the email will be sent (or caught by Mailtrap if testing).
