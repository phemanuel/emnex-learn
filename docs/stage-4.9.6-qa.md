# Stage 4.9.6 — QA and release gate

## Changes
- Schedule/examination matching on centre roster and latest attempt queries; tie-break by attempt ID.
- Batch allocation validates existing batch IDs in one query rather than per candidate; attendance totals aggregate against the attendance join only; dashboard caches authorization per staff member for the request and groups coverage by hall. Stable roster ordering for pagination.
- Three legacy verification checks now match the black-text standard, four-field result policy (including strictly boolean response access), and five explicitly written-only guides. No tutorial videos were generated. Missing declared video assets still fail.
- Existing tenant transactions and attendance/incident revision guards retained. No schema, permission or timing changes.

## Before live acceptance
Run `php artisan optimize:clear`, `php artisan view:cache`, `php scripts/check-centre-finalisation.php`. Check `php artisan schedule:list` lists `eduvelis:attempts:expire` every minute. For production configure cron from the project root with the correct PHP binary and environment: `* * * * * cd /path/to/emnex-learn && /path/to/php artisan schedule:run >> /dev/null 2>&1`. Verify actual cron execution and expiration of a disposable attempt, not a real candidate's attempt. Never run destructive tests against production. Verify logs, queue configuration, HTTPS, database backups and restoration.

## Database integration gate
Use an isolated MySQL server or account whose grants are restricted to an empty disposable schema named `eduvelis_testing`. Configure `.env.testing` with those credentials. `php scripts/test-centre-finalisation.php --erase-eduvelis-testing` runs the three centre suites. It refuses absent dependencies, cached config, or a mismatched schema. It intentionally ignores PHPUnit configuration to avoid overriding the checked environment. Do not use this command with a production account. Review output before signing off.

## Browser acceptance gate
- With ordinary hall invigilator, check own hall roster, deny other hall URLs and POSTs; remove duty and verify refresh clears monitor. Verify cross-tenant IDs return 403/404. Verify admin access and super admin access.
- From 15 Dec 2026 09:00 WAT (test schedule), record present; at 10:00 WAT record absent, correction and stale revision rejection; test bulk mixed-hall request atomicity. Compare counts, timestamps and CSV/print. Confirm attendance works without monitoring entitlement in a separate test tenant.
- During test attempt: poll status, answer progress and connection state; issue warning, flag, extra time, forced submission; verify audit/event details and attempt state. Verify duplicate force submission does not finalize twice. Extra-time and flag/warning retries are not idempotency-key protected; do not blindly retry an ambiguous response. Check expiry and closing boundary.
- Record candidate and hall incidents; deny review by ordinary invigilator; review, resolve, reopen as authorised administrator; verify stale revision rejected and exports remain scoped. Verify post-close permissions after the schedule actually closes (or in a separate disposable schedule).
- Verify statistics, breadcrumbs, return buttons, keyboard focus, mobile layout and print reports. Verify guides on all affected routes; written-only guides are intentional, not video-complete.

## Scale gate (not executed here)
Use isolated staging, synthetic identities and representative 100, 1000 and 5000 candidate schedules. Test 15-second monitoring polling, simultaneous check-ins, exports, concurrent answer saves, submissions and expiry; include overlapping invigilator actions. Capture p50/p95/p99 latency, failure rates, DB slow queries, lock waits, CPU/memory, and submission correctness. Inspect EXPLAIN plans for exam_attempts latest lookup, exam_assignments schedule/hall lookup, and attendance/incident joins. Proposed initial targets for local staging: p95 below 1s for answer save, below 2s for monitor refresh, zero lost/duplicate submissions, zero cross-hall disclosures. Confirm targets and infrastructure before claiming capacity. Existing tenant-wide locks can become a bottleneck; do not remove them without a tested lock-ordering design. CSV cursor may still buffer at driver level; measure memory. No speculative indexes added before live testing; add measured indexes in a separate migration if necessary. No load test was run and no 5000-candidate capacity claim is made.
