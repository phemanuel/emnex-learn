# Report presentation and export standard

- Separate fully correct, partial, incorrect and unanswered counts; do not equate question counts to weighted scores.
- Use the frozen question version and grading snapshot, never a later edited question, when displaying attempt-level grading criteria.
- Suggested marks populate an editable field only; saving and any regrading retain explicit authorisation, reasons and audit controls.
- Render delimited mathematical expressions on HTML report pages with the local trusted KaTeX renderer and escaped source text.
- Use readable, high-contrast text, compact collapsible report sections, and distinct action buttons.
- CSV exports should write a UTF-8 BOM once, preserve numeric data and neutralise untrusted spreadsheet formulas. Importers must accept BOM-bearing files. Keep CSV field contracts stable when possible.
- Excel exports use explicit text types for untrusted text, numeric cells for quantities, proper percentage formats, readable column widths, and worksheet headings. Never embed answer keys in reports not authorised to contain them.
- Keep institutional document branding centralised. Render the current institution logo when the document format supports it. Keep print-only documents free of screen navigation and provide a readable elapsed duration.
