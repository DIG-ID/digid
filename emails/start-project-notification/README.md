# Start a project: internal notification email

Notification sent to the dig.id team (hello@dig.id) when someone submits the
"Projekt starten / Start a project" form. It is the **main Mail** (the first one) of each form.
The text is in German for the team. **One template for both forms**: the badge shows which
form (DE / EN) it came from via the theme's `[_form_language]` mail-tag (see functions.php).

| File | Used in |
|---|---|
| `index.mjml` | Start a Project Multistep (DE) **and** Start a Project Multistep EN |
| `../images/dig-id-logo.png` | Logo (shared by all emails) |

## Build

```
npx mjml emails/start-project-notification/index.mjml -o emails/start-project-notification/index.html
```

## Setup in Contact Form 7 (Mail tab, the first "Mail")

| Setting | Value |
|---|---|
| To | `hello@dig.id` |
| From | `dig.id <hello@dig.id>` |
| Subject | `Neue Projektanfrage von [your-company]` (EN form: same, it is for the team) |
| Additional headers | `Reply-To: [your-name] <[your-email]>` |
| Use HTML content type | on |
| Body | compiled `index.html` (same file in both forms) |

## Notes

- Mail-tags used: `[your-name]`, `[your-email]`, `[your-company]`, `[checkbox-484]`, `[more-info]`,
  plus CF7 special tags `[_date]`, `[_time]`, `[_url]` (page the form was sent from)
  and the theme tag `[_form_language]` (DE / EN, from the form's WPML language).
- With `Reply-To` set, replying in the mail app goes straight to the client.
