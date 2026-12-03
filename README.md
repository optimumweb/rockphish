# rockphish

A self-hosted **phishing simulation** tool for security-awareness testing. Build an
email campaign, send it to a list of targets, and track who opened the message and
who clicked through ("got hooked") — all from the command line.

Built with [Laravel 10](https://laravel.com) (PHP 8.1+).

> ⚠️ **Authorized use only.** This tool is intended for internal security-awareness
> training and sanctioned penetration testing. Only send simulated phishing emails to
> people/organizations who have consented to being tested.

## How it works

The app models three things:

| Model | What it is |
| --- | --- |
| **Account** | A tenant/owner that groups campaigns. Each user belongs to an account. |
| **Campaign** | A phishing template: subject, HTML `body`, sender details, the landing-page content (`hooked_title` / `hooked_body`), a sending `domain`, and a `targets` list (emails separated by commas, semicolons, or newlines). |
| **Email** | One campaign email addressed to one target. Records `sent_at`, `opened_at`, and `hooked_at` timestamps. |

### The campaign lifecycle

1. **Create a campaign** (via the database / Tinker — there is no admin UI yet),
   including its `targets` list and `domain`.
2. **Send it** with `php artisan app:campaign:send {uuid}`. For each target the command
   creates an `Email` record and delivers a `CampaignEmail` mailable.
3. **Track opens.** Each email embeds a 1×1 tracking pixel pointing at
   `/open/{email}`. When the recipient's mail client loads it, `PhishController@opened`
   stamps `opened_at`.
4. **Track hooks.** Links in the body use the `%hook%` placeholder, which is replaced
   with a `/hook/{email}` URL. Clicking it hits `PhishController@hooked`, which stamps
   `hooked_at` and shows the landing page (`resources/views/phish/hooked.blade.php`).
5. **Report** with `php artisan app:campaign:report {uuid}` to see targets grouped into
   **Hooked**, **Opened**, and **Unopened**.

### Routing & domains

Tracking links are served from the campaign's own `domain` via a wildcard route group
(`Route::domain('{domain}')` in `routes/web.php`), so a single install can host tracking
URLs for many look-alike domains.

## Artisan commands

```bash
# Send (or resend) a campaign's emails to its targets
php artisan app:campaign:send {campaign-uuid} [--force] [--resend]
#   --force    skip the confirmation prompt
#   --resend   re-send even to targets already marked sent_at

# Print a hooked / opened / unopened report for a campaign
php artisan app:campaign:report {campaign-uuid}
```

Emails already marked as sent are skipped unless `--resend` is passed, so the send
command is safe to re-run.

## Getting started

```bash
# 1. Install dependencies
composer install

# 2. Configure environment
cp .env.example .env
php artisan key:generate
#   set DB_* credentials and your MAIL_* (SMTP) settings in .env

# 3. Create the schema
php artisan migrate

# 4. Serve the app (or point a web server at public/)
php artisan serve
```

Then create a campaign and run the send command above. Mail delivery uses Laravel's
mailer, so configure your `MAIL_*` settings for a real SMTP relay before sending.

## Key files

```
app/
  Console/Commands/SendCampaign.php    # app:campaign:send
  Console/Commands/ReportCampaign.php  # app:campaign:report
  Http/Controllers/PhishController.php  # /open and /hook tracking endpoints
  Mail/CampaignEmail.php               # the mailable (body + tracking pixel)
  Models/{Account,Campaign,Email}.php  # domain models
routes/web.php                         # home + domain-based tracking routes
resources/views/
  mail/campaign-email.blade.php        # email template + tracking pixel
  phish/hooked.blade.php               # landing page shown after a click
database/migrations/                   # accounts, campaigns, emails schema
```

## Tech stack

- **Laravel 10** / PHP 8.1+
- **Sentry** for error reporting (`sentry/sentry-laravel`)
- Models use UUID route keys and soft deletes
