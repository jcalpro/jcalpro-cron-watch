# JCALPRO Cron Watch

A read-only WordPress cron diagnostic for developers, hosting administrators and site owners.

## Features

- Count scheduled, overdue, recently due and future native WP-Cron events.
- View the oldest observed overdue event and the next observed future event.
- List up to 100 earliest hook/time groups, with counts and available recurrence intervals.
- Review DISABLE_WP_CRON, ALTERNATE_WP_CRON and the site timezone.
- Use the shared JCALPRO menu alongside Header Check and Table Radar. Older standalone releases of Pulse Deck continue to appear in their existing menu.

## Install

Requires WordPress 6.2 or newer and PHP 7.4 or newer on a single-site installation.

1. Upload the installable ZIP from **Plugins > Add New Plugin > Upload Plugin**.
2. Activate the plugin.
3. Go to **JCALPRO > Cron Watch** and click **Inspect cron queue**.

## Interpretation

An event is overdue when its scheduled timestamp is at least five minutes before the inspection time. This is a diagnostic convention, not proof that cron failed. Counts represent valid individual event records. The hook table combines records with the same hook and timestamp. A recurring group can contain several recurrence intervals. Overdue results are a reason to inspect the relevant logs and runner, not to remove events.

Cron Watch reads the raw version-2 cron option via WordPress. Retrieving and decoding this existing option may use memory; traversal stops at 20,000 timestamp/hook/event nodes or approximately 250 milliseconds after retrieval, whichever comes first. Up to 100 groups are kept in a bounded heap. Partial counts and times refer only to the records inspected. Legacy and malformed option structures are handled without upgrade or repair.

It cannot see operating-system cron jobs, Action Scheduler table contents, past execution history, task durations, or disk activity. Normal WordPress requests can trigger core or third-party processing independently of this plugin.

## Security and data

Administrator capability (manage_options) and a WordPress nonce are required for inspection. No event arguments or hashes are rendered. No plugin-owned database writes, external requests, telemetry, scheduled jobs, automatic fixes, activation actions or uninstall actions.

## Developer check

Run the standalone inspector regression fixture on a PHP CLI host:

```sh
php tests/cron-watch-test.php
```

The fixture uses synthetic queues only; it does not load WordPress or access a database. For integration verification, activate on a staging single-site WordPress install with the other JCALPRO plugins, verify one shared menu, run an inspection, and compare against the site's cron list. Test the page with a non-admin account and confirm direct access is denied.

Author: Joseph (Joe) Calcagno  
Website: https://jcal.pro/  
License: GPL-2.0-or-later
