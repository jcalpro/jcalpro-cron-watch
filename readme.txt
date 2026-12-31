=== JCALPRO Cron Watch ===
Contributors: jcalpro
Tags: wp-cron, diagnostics, scheduled events, hosting, performance
Requires at least: 6.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Inspect native WordPress scheduled events, overdue hooks and cron configuration without running or changing scheduled jobs.

== Description ==
Cron Watch reads the existing WordPress cron option only when an authorized administrator requests an inspection. It counts individual event records and groups the earliest scheduled hooks by time. It separates overdue, recently due and future events and identifies recurring and one-time schedules.

It reports DISABLE_WP_CRON and ALTERNATE_WP_CRON settings without claiming to verify server cron or successful past executions. Five minutes overdue is a diagnostic threshold rather than a WordPress-defined failure. The scan has traversal, time and display limits; incomplete inspections are labeled.

Action Scheduler's separate queues and logs are not queried. Cron Watch never invokes callbacks, deletes events, modifies schedules, sends HTTP requests or changes configuration. Normal WordPress processing remains independent of the tool. Single-site WordPress only.

== Installation ==
1. Upload the plugin ZIP through Plugins > Add New Plugin > Upload Plugin.
2. Activate JCALPRO Cron Watch.
3. Open JCALPRO > Cron Watch and select Inspect cron queue.

== Changelog ==
= 1.0.0 =
* On-demand native WordPress cron queue inspection.
* Scheduled event counts, overdue and upcoming hooks, recurrence grouping.
* Cron configuration and evidence-based troubleshooting notes.
* Shared JCALPRO administration menu.
