# Start a project: internal notification email

Notification sent to the dig.id team (hello@dig.id) when someone submits the
"Projekt starten / Start a project" form. It is the **main Mail** (the first one) of each form.
The text is in German for the team; the badge shows which form (DE / EN) it came from.

| File | Badge | CF7 form |
|---|---|---|
| `index.mjml` | DE | Start a Project Multistep (DE) |
| `en/index.mjml` | EN | Start a Project Multistep EN |
| `../images/dig-id-logo.png` | | Logo (shared by all emails) |

## Build

```
npx mjml emails/start-project-notification/index.mjml -o emails/start-project-notification/index.html
npx mjml emails/start-project-notification/en/index.mjml -o emails/start-project-notification/en/index.html
```

## Setup in Contact Form 7 (Mail tab, the first "Mail")

| Setting | Value |
|---|---|
| To | `hello@dig.id` |
| From | `dig.id <hello@dig.id>` |
| Subject | `Neue Projektanfrage von [your-company]` (EN form: same, it is for the team) |
| Additional headers | `Reply-To: [your-name] <[your-email]>` |
| Use HTML content type | on |
| Body | compiled `index.html` (DE form) / `en/index.html` (EN form) |

## Notes

- Mail-tags used: `[your-name]`, `[your-email]`, `[your-company]`, `[checkbox-484]`, `[more-info]`,
  plus CF7 special tags `[_date]`, `[_time]`, `[_url]` (page the form was sent from).
- With `Reply-To` set, replying in the mail app goes straight to the client.
