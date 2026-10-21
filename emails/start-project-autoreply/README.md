# Start a project: auto-reply email

Auto-reply sent to people who submit the "Projekt starten / Start a project" form.
It is used as Contact Form 7 **Mail (2)** on the project request form (one per language).

| File | Language | CF7 form |
|---|---|---|
| `index.mjml` | DE | Projektanfrage (DE) |
| `en/index.mjml` | EN | Start a project (EN) |
| `../images/dig-id-logo.png` | | Logo (shared by all emails), loaded from the live theme URL |

## Build

Compile to HTML, either online at https://mjml.io/try-it-live or with:

```
npx mjml index.mjml -o index.html
npx mjml en/index.mjml -o en/index.html
```

## Setup in Contact Form 7 (Mail > Mail (2))

| Setting | DE | EN |
|---|---|---|
| Use Mail (2) | on | on |
| To | `[your-email]` | `[your-email]` |
| From | `dig.id <hello@dig.id>` | `dig.id <hello@dig.id>` |
| Subject | Vielen Dank für Ihre Projektanfrage | Thank you for your project request |
| Use HTML content type | on | on |
| Body | compiled `index.html` | compiled `en/index.html` |

## Notes

- The mail-tags `[your-email]`, `[your-company]`, `[checkbox-484]` and `[more-info]` must match the field names in the CF7 form. Check them before going live.
- The logo URL points to the live theme (`https://dig.id/wp-content/themes/digid/emails/images/dig-id-logo.png`), so it only shows once the theme is deployed.
- Ridley Grotesk is not available in most email clients; they fall back to Helvetica/Arial.
