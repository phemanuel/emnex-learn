# Eduvelis module usability standard

Applies to all future candidate, client administration and platform administration modules. This is a development and review standard, not a claim that all previous modules have been retrofitted.

## Actionable feedback
- State what failed, why, the exact affected record/field and its current value where the user is authorised to see it.
- Explain the required value or condition, and the next step in plain language. Include the menu path or a tenant-aware GET link to the actual corrective screen when available.
- Respect the user's access: if the actor lacks permission to perform the correction, direct them to an authorised administrator. Do not silently widen access or expose credentials, answer keys, private candidate data or internal errors.
- Preserve input on recoverable errors. Allow live rechecks without losing the current draft. Revalidate on the server before mutations, even when browser validation succeeds.
- Distinguish record-level restrictions from inherited restrictions. Where several conditions fail, identify the primary blocker and recheck after correction. Do not suggest bypassing data integrity or academic history protection.
- Clearly report selected, processed, skipped and unchanged counts when supported by the operation. Explain whether selection covers the current page or all filtered records.

## Forms and workflow
- State prerequisites before creation, imports and publication. Use clear required/optional labels and provide examples and exact import header meanings.
- Show context-dependent inputs only for the operation that uses them. Keep destructive confirmations separate and explicit. Avoid irrelevant fields for disabled academic components.
- For multi-step workflows, explain what happens after Save and what remains incomplete. Use a readiness checklist before publication, including corrective paths for failures.
- Use the existing shared Help & User Guide system; update the written manual and corresponding tutorial whenever workflow changes. Avoid presenting planned functionality as available.
- Follow the established Eduvelis design palette, accessible labels, visible keyboard focus, responsive Blade layouts and understandable status text (not colour alone).

## Release review
- Verify valid and invalid paths, both administrative scopes, permission-denied behaviour, cross-tenant rejection, inherited conditions, stale changes and empty selections.
- Compile Blade using the actual Laravel compiler, run tests against an isolated database and exercise the browser. Explicitly disclose checks that have not run.
- Add regression coverage for every defect and keep database operations auditable. No automated change to a user's settings merely to make validation pass.

## Example
Instead of “Question or parent access restriction”, display “Mathematics (Subject) — Practice only. Open More actions → Access mode → select Examination only or Examination and practice, only if authorised → Save access.” Provide a link to the relevant classification and a recheck button.

## Captions and post-save navigation (Stage 4.6.5)
- Name the actor, target and consequence explicitly: “Your own administrator login password” is not “the candidate's current password”. Explain why sensitive confirmation is required, without weakening authentication.
- Use specific action labels that describe the destination or change, not generic “Save” or “Submit” where ambiguity matters.
- Put saved records and their totals before selection tools. Open long selection lists only on demand; close them after successful additions, not on validation failure. Keep search filters for reopening and hide already-added records where duplicates are forbidden.
- Redirect to the affected record or section after saving; keep confirmation visible there. Give a clear next action and retain recoverable inputs on errors. Test keyboard navigation, narrow screens and pagination.
- Provide both individual and bulk operations when appropriate. Clearly explain whether selection spans a page or the full dataset.

## Student portal and identity
- Distinguish student home, CBT and e-learning. Make entitlement and implementation status explicit; never represent pending modules as ready.
- Institutional student numbers remain tenant-scoped. Issue a stable, globally unique account login ID; prefer the institutional number when available. Enforce uniqueness with a database constraint. Never ask students for institution codes; support real optional emails without invented addresses. Display login IDs in candidate lists, profiles, exports and temporary credential screens.
- Explain how students without email recover accounts, and preserve administrator password verification and session invalidation.
- Use branded favicons, accessible responsive cards and meaningful navigation captions.

- Present distinct student and administrator entry points without making users choose an identifier format. Infer email versus student number on the server; reveal the institution field only when needed. Maintain direct institution links and existing authentication and permission enforcement.

### Asynchronous interactions
- Show a loading state on sign-in and other pending submissions; prevent duplicate submits and restore controls after errors.
- Autosaving assessment interfaces must serialize saves and navigation, retain server-confirmed responses and never imply an unsaved answer is saved.
- Student examination screens do not display marks, maximum marks or pass-mark values. Scoring and authorised administrative views retain them.
