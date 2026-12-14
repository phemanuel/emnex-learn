# Eduvelis Stage 4.9.4.1 — navigation and statistical presentation

Install after Stage 4.9.4. This is a presentation-only patch, no database changes, permission sync or new dependencies. The installer verifies original file hashes and creates backups under storage/app/eduvelis-ui-backups. If a local file differs, do not force overwrite: reconcile first.

Extract into the Laravel project root and run:

    php eduvelis-stage-4.9.4.1/install.php . --check
    php eduvelis-stage-4.9.4.1/install.php .
    php artisan optimize:clear

Hard-refresh the browser. Run `php artisan view:cache` to verify Blade compilation, if desired; `php artisan view:clear` clears it afterward.

The patch adds clear arrow return buttons to existing labelled return/cancel links, clickable workspace breadcrumbs in the administrative layouts, and underline treatment to unclassed content links. Existing route expressions and permission guards are retained. It intentionally does not introduce browser-history navigation or new exit actions during examinations. It enhances existing KPI containers and converts identified prose summaries into labelled responsive metrics. It does not change calculations, filtering, exports, result visibility, or timing. Print summaries use compact monochrome cards and return buttons are hidden on paper.

Acceptance: verify incidents overview, latest attempts including zero counts, attendance permission suppression, attendance and incident print, candidate and administrative results, practice details, exam schedules, import previews, centre planning and platform oversight. Check narrow screen wrapping, keyboard focus, actual parent destinations and student active exam navigation/answer counter.

Validation: installer dry run, install and repeated dry run passed against reconstructed Stage 4.9.4. PHP raw syntax checks passed; Blade compilation and actual browser/database testing remain outstanding. Incident (32), attendance (33), duty monitoring (30), centres (31), centre workspace (16), attempt review (10), report refinements (24) checks passed. Three existing checks fail identically on baseline and patched code: check-compact-interface (Screen-only readable shared styles), check-module-guides (Missing video), check-assessment-results (Safe defaults). Investigate separately; this package does not change their underlying logic. The supplied archive lacks Artisan and installed Composer dependencies. No claim of exhaustive runtime visual coverage.
