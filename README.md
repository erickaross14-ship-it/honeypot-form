# honeypot-form

A clean, ready-to-use contact form with a built-in honeypot spam trap. No libraries, no dependencies — just HTML, CSS, JavaScript, and PHP.

## How it works

A hidden `<input>` field is placed off-screen using CSS. Real users never see or interact with it. Bots scan the DOM and fill every field they find — including the hidden one. When the server sees that field has a value, it silently drops the submission.

```
Real user  →  honeypot field is empty  →  message is sent  ✓
Bot        →  honeypot field is filled →  silently dropped  ✗
```

## Files

| File | Purpose |
|---|---|
| `index.html` | The contact form (with the hidden honeypot field) |
| `style.css` | Styling |
| `honeypot.js` | Client-side check + async form submission |
| `submit.php` | Server-side honeypot check, validation, and email |

## Setup

1. **Edit `submit.php`** — change `you@example.com` to your email address:
   ```php
   'to_email' => 'you@example.com',
   ```

2. **Upload all 4 files** to your PHP web host (e.g. cPanel, Hostinger, Namecheap).

3. **Visit `index.html`** in your browser — done.

> **Note:** `submit.php` requires a server with PHP and `mail()` enabled. Most shared hosting providers support this out of the box. For local testing, use [XAMPP](https://www.apachefriends.org/) or [MAMP](https://www.mamp.info/).

## Customisation

- **Change form fields** — edit `index.html`. Add or remove fields as needed; just never remove the `.honeypot` div.
- **Change styling** — all styles are in `style.css`. The honeypot CSS rule (`.honeypot`) must stay as-is.
- **Use a mail API** — replace the `mail()` call in `submit.php` with any transactional email service (Mailgun, SendGrid, Resend, etc.) for better deliverability.

## Why honeypot over CAPTCHA?

| | Honeypot | CAPTCHA |
|---|---|---|
| User friction | None | Moderate to high |
| Accessibility | Fully accessible | Can be a barrier |
| Setup | One hidden field | Third-party script + API key |
| Effectiveness | High against most bots | High, but annoying for humans |

For most contact forms, a honeypot is all you need. Combine with rate limiting (already included in `submit.php`) for extra protection.

## License

MIT — use freely in personal and commercial projects.
