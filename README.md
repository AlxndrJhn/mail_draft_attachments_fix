<!--
  - SPDX-FileCopyrightText: 2026 Alex
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->
# Mail Draft Attachments Fix

An unofficial add-on for the [Nextcloud Mail](https://github.com/nextcloud/mail) app. When you reopen a draft that has attachments, Mail can save it only once. Every later save fails. With this app they work.

You no longer need this app once Mail has fixed [nextcloud/mail#14203](https://github.com/nextcloud/mail/issues/14203) (proposed fix: [nextcloud/mail#14599](https://github.com/nextcloud/mail/pull/14599)).

## Install

You need Nextcloud 32 to 35 with the Mail app.

1. Download `mail_draft_attachments_fix.tar.gz` from the [releases](https://github.com/AlxndrJhn/mail_draft_attachments_fix/releases).
2. Unpack it into the `custom_apps` (or `apps`) folder of your Nextcloud.
3. Enable **Mail Draft Attachments Fix** in the app settings, or run `occ app:enable mail_draft_attachments_fix`.

Mail's files are not modified, so its updates work as usual. Disable the app to go back to Mail's own behaviour.

## How it works

The first save of a reopened draft copies its attachments to Nextcloud and deletes the old draft from the mail server. The editor still refers to the attachments of the deleted draft, so the next save cannot find them.

The app replaces Mail's `DraftsService` with [a subclass](lib/Service/FixedDraftsService.php) that

- uses the copies in Nextcloud for those attachments
- does not fail when the draft to be replaced is already gone

## Known limitation

Attachments are matched by file name. If a reopened draft has two attachments with the same name and you remove one of them after the first save, the wrong one of the two can be kept.

## Development

```
npm test          # unit tests, no dependencies needed
npm run package   # creates build/mail_draft_attachments_fix.tar.gz
```

After each new version of Mail, reopen a draft with an attachment, change it several times and check that it is saved.
