<?php
return json_decode(<<<'JSON'
{
  "platform.dashboard": {
    "title": "Platform dashboard",
    "scope": "Super Admin",
    "steps": [
      "Sign in and select the platform workspace if prompted.",
      "Review organisation, subscription and feature statistics.",
      "Open Clients to inspect an organisation or Oversight to review operational activity.",
      "Use the sidebar to open catalogue, security and settings pages."
    ],
    "notes": "Sidebar items depend on platform permissions. Statistics do not grant operational access.",
    "example": "",
    "troubleshooting": "Missing menu: check the platform role and whether the route is installed.",
    "video": "platform-dashboard.mp4",
    "video_label": "Illustrated walkthrough — Platform dashboard"
  },
  "client.dashboard": {
    "title": "Organisation dashboard",
    "scope": "Client Admin",
    "steps": [
      "Sign in and choose your organisation workspace if prompted.",
      "Review your organisation statistics and available features.",
      "Use Academic Structure to configure institutional records if needed.",
      "Open Candidates, Question Bank or Examinations from the CBT section if subscribed."
    ],
    "notes": "A subscription feature and the appropriate permission are both needed.",
    "example": "",
    "troubleshooting": "Missing CBT menu: ask the owner to check subscription and role permissions.",
    "video": "client-dashboard.mp4",
    "video_label": "Illustrated walkthrough — Organisation dashboard"
  },
  "clients": {
    "title": "Client management",
    "scope": "Super Admin",
    "steps": [
      "Open Clients and choose Create client.",
      "Enter organisation details and the initial owner information. Use an unused owner email.",
      "Select the billing cycle and desired features. Review included dependencies, limits and calculated quote.",
      "Confirm provisioning. Securely copy the temporary owner password if generated.",
      "Open the client details to review the subscription, edit organisation details or change status."
    ],
    "notes": "Provisioning is manual; it does not collect a payment. Existing global accounts are not duplicated.",
    "example": "Create a demo institution with CBT Core, Candidates, Question Bank and Scheduled Examinations.",
    "troubleshooting": "If a quote fails, check that every required feature has an active price for the billing cycle.",
    "video": "clients.mp4",
    "video_label": "Illustrated walkthrough — Client management"
  },
  "modules": {
    "title": "Module catalogue",
    "scope": "Super Admin",
    "steps": [
      "Open Modules and choose Create module.",
      "Enter name, unique permanent code and description; select active status.",
      "Save and verify the entry in the directory.",
      "Use Edit to change permitted details or deactivate a retired module."
    ],
    "notes": "Do not change established machine-readable codes. Deactivation is not deletion.",
    "example": "CBT is a module; scheduled examinations is a feature within it.",
    "troubleshooting": "",
    "video": "modules.mp4",
    "video_label": "Illustrated walkthrough — Module catalogue"
  },
  "features": {
    "title": "Feature catalogue",
    "scope": "Super Admin",
    "steps": [
      "Open Features and select Create feature.",
      "Choose the parent module, enter name and permanent code, and set available defaults and limits.",
      "Select prerequisite features, avoiding circular dependencies.",
      "Save the feature and open its pricing page to configure billing."
    ],
    "notes": "Feature dependencies are included when quoting subscriptions. Planned code does not become operational simply by creating a feature.",
    "example": "",
    "troubleshooting": "If saving dependencies fails, check for a circular dependency or inactive prerequisite.",
    "video": "features.mp4",
    "video_label": "Illustrated walkthrough — Feature catalogue"
  },
  "features.prices": {
  "title": "Feature pricing and revisions",
  "scope": "Super Admin",
  "steps": [
    "Open Features & pricing and choose Pricing for the feature.",
    "Review the separate monthly and annual cards. Publish a first price or expand Revise price.",
    "Choose immediate publication or a future effective date in the displayed platform timezone. Enter recurring fee, setup fee and reason.",
    "Edit or cancel a scheduled replacement before scheduling another. Retire only when you intend to stop new quotations for that cycle.",
    "Review Price history and platform Activity Logs. Generate a fresh quote after any effective change."
  ],
  "notes": "Existing subscriptions retain their original price snapshots. Subscription modification or renewal generates a new quote under the existing lifecycle rules. Zero fee is not the same as a missing price.",
  "example": "Revise a monthly price from NGN 5,000 to NGN 7,500. The earlier price remains effective until the scheduled replacement begins.",
  "troubleshooting": "Missing price: publish a valid price for the billing cycle. Scheduled replacement: edit or cancel it before another revision. Stale form: refresh and review the latest values.",
  "video": "price-revisions.mp4",
  "video_label": "Illustrated walkthrough — Price revisions"
},
  "subscriptions": {
    "title": "Subscription management",
    "scope": "Super Admin",
    "steps": [
      "Open Subscriptions and select a record.",
      "Review features, limits, price snapshots, period and status.",
      "Use Renew or Modify when available; select the new configuration and review the quote.",
      "Confirm the successor subscription, or use Cancel when appropriate."
    ],
    "notes": "Replacement is not automatically prorated. Historical records remain intact; activation is manual.",
    "example": "",
    "troubleshooting": "Review entitlement status and dependency pricing if a feature is missing.",
    "video": "subscriptions.mp4",
    "video_label": "Illustrated walkthrough — Subscription management"
  },
  "platform.users": {
    "title": "Platform users",
    "scope": "Super Admin",
    "steps": [
      "Open Users in the platform workspace.",
      "Create a staff account using a unique email and select an appropriate platform role.",
      "Save and open the account to update its permitted details or active status.",
      "If authorised, use Reset password, confirm with your own password and deliver the generated credential securely."
    ],
    "notes": "Platform roles do not grant tenant staff membership. Never share temporary credentials in public channels.",
    "example": "",
    "troubleshooting": "",
    "video": "platform-users.mp4",
    "video_label": "Illustrated walkthrough — Platform users"
  },
  "client.users": {
    "title": "Organisation users",
    "scope": "Client Admin",
    "steps": [
      "Open Users in your organisation workspace.",
      "Create a staff membership and assign an appropriate organisation role.",
      "Review the user list and use Edit to manage membership status and role assignment.",
      "If authorised, reset the password and securely give the temporary credential to the account holder."
    ],
    "notes": "Suspending a membership does not suspend the global account. Shared accounts may require global recovery.",
    "example": "",
    "troubleshooting": "",
    "video": "client-users.mp4",
    "video_label": "Illustrated walkthrough — Organisation users"
  },
  "platform.roles": {
    "title": "Platform roles",
    "scope": "Super Admin",
    "steps": [
      "Open Roles and choose Create role.",
      "Enter role details and select only the implemented permissions needed by that job.",
      "Save the role and assign it to platform staff through Users.",
      "Review permissions after changes and test with a non-super-admin account."
    ],
    "notes": "Platform roles are separate from organisation roles; planned permissions do not grant access.",
    "example": "",
    "troubleshooting": "",
    "video": "platform-roles.mp4",
    "video_label": "Illustrated walkthrough — Platform roles"
  },
  "client.roles": {
    "title": "Organisation roles",
    "scope": "Client Admin",
    "steps": [
      "Open Roles and create an organisation role.",
      "Choose only the implemented permissions needed by staff from subscribed features.",
      "Save and assign the role in Users.",
      "Test with a staff account and adjust privileges if needed."
    ],
    "notes": "An organisation role cannot grant an unsubscribed feature or bypass owner-only restrictions.",
    "example": "A question author may need view and create but not purge.",
    "troubleshooting": "",
    "video": "client-roles.mp4",
    "video_label": "Illustrated walkthrough — Organisation roles"
  },
  "permissions": {
    "title": "Permission registry",
    "scope": "Super Admin",
    "steps": [
      "Open Permissions in the platform workspace.",
      "Review permission codes, scope and implementation status.",
      "Open Roles to grant relevant implemented permissions to staff.",
      "Recheck the role after changes."
    ],
    "notes": "The registry is not a substitute for feature entitlement. Planned actions remain unavailable.",
    "example": "",
    "troubleshooting": "",
    "video": "permissions.mp4",
    "video_label": "Illustrated walkthrough — Permission registry"
  },
  "platform.activity-logs": {
    "title": "Platform activity logs",
    "scope": "Super Admin",
    "steps": [
      "Open Activity logs.",
      "Use available filters to locate an actor, module or action.",
      "Open a record to inspect its scope and changes.",
      "Export records if your permission allows it."
    ],
    "notes": "Support actions may appear in both platform and organisation logs. Logs should not contain passwords.",
    "example": "",
    "troubleshooting": "",
    "video": "platform-activity-logs.mp4",
    "video_label": "Illustrated walkthrough — Platform activity logs"
  },
  "client.activity": {
    "title": "Organisation activity logs",
    "scope": "Client Admin",
    "steps": [
      "Open Activity logs in your organisation.",
      "Find the relevant event using available filters.",
      "Open its details to inspect actor, action and changes.",
      "Use the record to investigate an unexpected update."
    ],
    "notes": "Organisation logs are tenant-scoped; platform support actions identify the actual administrator.",
    "example": "",
    "troubleshooting": "",
    "video": "client-activity.mp4",
    "video_label": "Illustrated walkthrough — Organisation activity logs"
  },
  "platform.settings": {
    "title": "Platform settings",
    "scope": "Super Admin",
    "steps": [
      "Open Settings in the platform workspace.",
      "Review support email, phone, announcement and default organisation configuration.",
      "Update permitted values and save.",
      "Verify the saved settings and check the relevant client-facing display."
    ],
    "notes": "Defaults for new organisations do not automatically rewrite existing clients.",
    "example": "",
    "troubleshooting": "",
    "video": "platform-settings.mp4",
    "video_label": "Illustrated walkthrough — Platform settings"
  },
  "client.settings": {
    "title": "Organisation settings",
    "scope": "Client Admin",
    "steps": [
      "Open Settings from the organisation sidebar.",
      "Review organisation information and available settings.",
      "Update permitted values and save.",
      "Verify changes in the organisation workspace."
    ],
    "notes": "Settings apply only to the current organisation.",
    "example": "",
    "troubleshooting": "",
    "video": "client-settings.mp4",
    "video_label": "Illustrated walkthrough — Organisation settings"
  },
  "oversight": {
    "title": "Client oversight",
    "scope": "Super Admin",
    "steps": [
      "Open Client oversight.",
      "Select an organisation to review its operational counts and subscription status.",
      "Use an available module directory to investigate records.",
      "For changes, select the specific organisation and open its operational workspace."
    ],
    "notes": "Global directories are read-only; operational access requires appropriate authority and entitlement.",
    "example": "",
    "troubleshooting": "",
    "video": "oversight.mp4",
    "video_label": "Illustrated walkthrough — Client oversight"
  },
  "global.academic": {
    "title": "Academic organisation selection",
    "scope": "Super Admin",
    "steps": [
      "Open Academic structure in the platform sidebar.",
      "Choose the organisation you want to manage.",
      "Verify the organisation name before editing.",
      "Use the academic guide in the selected organisation for curriculum and enrolment tasks."
    ],
    "notes": "Academic records are organisation-specific.",
    "example": "",
    "troubleshooting": "",
    "video": "global-academic.mp4",
    "video_label": "Illustrated walkthrough — Academic organisation selection"
  },
  "global.candidates": {
    "title": "Global candidate directory",
    "scope": "Super Admin",
    "steps": [
      "Open Candidates in the platform oversight section.",
      "Review the candidate directory and narrow it to the relevant organisation.",
      "Select the organisation operational workspace to register, edit or import candidates.",
      "Return to the global directory to inspect another organisation."
    ],
    "notes": "Global oversight is read-only. Candidate capacity and permissions apply in the selected organisation.",
    "example": "",
    "troubleshooting": "",
    "video": "global-candidates.mp4",
    "video_label": "Illustrated walkthrough — Global candidate directory"
  },
  "global.questions": {
    "title": "Global question directory",
    "scope": "Super Admin",
    "steps": [
      "Open Question bank in the platform sidebar.",
      "Review grouped organisation question counts.",
      "Choose the organisation to open its operational repository.",
      "Use its subject, topic or bank directory to manage questions."
    ],
    "notes": "Global oversight is read-only; operational drill-down requires entitlement.",
    "example": "",
    "troubleshooting": "",
    "video": "global-questions.mp4",
    "video_label": "Illustrated walkthrough — Global question directory"
  },
  "global.exams": {
    "title": "Global examination directory",
    "scope": "Super Admin",
    "steps": [
      "Open Examinations in the platform sidebar.",
      "Review examination records and filter by organisation where available.",
      "Select the organisation to manage its exams.",
      "Check the organisation name before creating or publishing an examination."
    ],
    "notes": "Global oversight is read-only; scheduled examination entitlement applies to operations.",
    "example": "",
    "troubleshooting": "",
    "video": "global-exams.mp4",
    "video_label": "Illustrated walkthrough — Global examination directory"
  },
  "operational.select": {
    "title": "Organisation selection",
    "scope": "Super Admin",
    "steps": [
      "Open an operational module from the platform sidebar.",
      "Select the organisation whose records you need to manage.",
      "Verify the selected organisation in the page header.",
      "Return to the platform directory to switch organisations."
    ],
    "notes": "Operations use the real administrator identity and remain subject to entitlement and audit logging.",
    "example": "",
    "troubleshooting": "",
    "video": "operational-select.mp4",
    "video_label": "Illustrated walkthrough — Organisation selection"
  },
  "academic": {
    "title": "Academic structure",
    "scope": "Shared administration",
    "steps": [
      "Open Academic Structure and configure the institution terminology.",
      "Create faculties, departments, programmes and levels where required.",
      "Apply the institution preset or select individual academic components. Create sessions and periods only if enabled; periods require sessions.",
      "Create courses and map them to enabled academic dimensions under Curriculum. A training academy can map courses to programmes alone. A CBT centre can use candidate groups without formal enrolments.",
      "Click Edit on an existing row to correct its details and save.",
      "Register candidates before adding academic enrolments and course registrations; use the enrolment import for bulk registration."
    ],
    "notes": "Referenced curriculum cannot be remapped. Preserve enrolment history by deactivating incorrect entries and creating appropriate replacements.",
    "example": "DEMO-BA / 100L / MATH / 2026/2027 / First Semester.",
    "troubleshooting": "Check that each enabled academic dimension is active and belongs to the current organisation. Leave disabled dimensions blank. Existing incompatible academic history blocks configuration changes.",
    "video": "academic.mp4",
    "video_label": "Illustrated walkthrough — Academic structure",
    "extra_videos": [
      {
        "file": "flexible-academic.mp4",
        "label": "Flexible academic structure and period-free registration"
      },
      {
        "file": "academic-edit.mp4",
        "label": "Editing a programme (original walkthrough)"
      },
      {
        "file": "academic-enrolment.mp4",
        "label": "Academic enrolment and course registration"
      }
    ]
  },
  "academic.enrolment": {
    "title": "Academic enrolment, updates and course registration",
    "scope": "Shared administration",
    "steps": [
      "Create programmes, levels, sessions and curriculum; register candidates first.",
      "For new enrolments use Academic Structure > Candidate enrolments. Leave both Academic Period Name and Subject Code blank for enrolment only.",
      "Open Manage academic enrolments when formal enrolment is enabled. Filter by enabled academic components, group or candidate. Click View / Edit or select records on the current page.",
      "Choose Register selected courses or Register all curriculum courses and select a period only when periods are enabled. Confirm the operation.",
      "Choose Correct only for records without course or relevant examination history. Choose Transfer for a different programme or Promote for a different level in a later session.",
      "For Excel updates download the update template and reference codes. Keep the enrolment ID and candidate number; enter one action per row.",
      "Use correct, transfer, promote, register, register_all, remove_course, deactivate or reactivate. For destination actions specify the changed programme/level/session; leave unused fields blank. For course actions specify Subject Code (except register_all) and Academic Period Name only when periods are enabled. Leave disabled fields blank.",
      "Validate and preview the upload, resolve every issue and confirm. Verify the resulting registrations or successor enrolments."
    ],
    "notes": "Transfers deactivate the source enrolment; promotions retain the source session. Course removal deactivates the registration. No courses are copied automatically. Bulk operations are atomic. Maximum 200 records per update upload.",
    "example": "Select all five demo enrolments, choose Register selected courses, select First Semester and MATH, confirm.",
    "troubleshooting": "Use exact codes and period names. Direct corrections are blocked when registrations or relevant exam history exist. Use an active curriculum and ensure the destination does not conflict with another enrolment.",
    "video": "academic-enrolment-updates.mp4",
    "video_label": "Illustrated walkthrough — Managing academic enrolments",
    "extra_videos": [
      {
        "file": "academic-enrolment.mp4",
        "label": "Original enrolment and registration walkthrough"
      }
    ]
  },
  "cbt.candidates": {
    "title": "Candidate management",
    "scope": "Shared administration",
    "steps": [
      "Open Candidates and choose Create candidate.",
      "Enter full name and student / candidate number. Email is optional; if supplied, it must be unique.",
      "Save and verify the candidate appears in the directory.",
      "Use Edit or status controls to manage candidate details and activation.",
      "Use Export or bulk actions when authorised; reset passwords securely where needed.",
      "Share the student sign-in link displayed on the Candidates page, the assigned student login ID and temporary password. Students enter their email or login ID and password; no institution code is required. The login ID may differ from the institutional student number. Students without email must contact an authorised administrator for password resets."
    ],
    "notes": "Candidate group membership is not academic enrolment. Candidate status is separate from the global user account.",
    "example": "",
    "troubleshooting": "If creation fails, check duplicate non-empty email, candidate number and remaining subscription capacity. For login issues, verify the assigned login ID in Candidates.",
    "video": "cbt-candidates.mp4",
    "video_label": "Illustrated walkthrough — Candidate management",
    "extra_videos": [
      {
        "file": "student-portal-sign-in.mp4",
        "label": "Student login ID sign-in and student portal"
      }
    ]
  },
  "cbt.groups": {
    "title": "Candidate groups",
    "scope": "Shared administration",
    "steps": [
      "Open Candidate groups and create a group with a unique code.",
      "Open the group to inspect its members.",
      "Select or remove candidate memberships and save.",
      "Verify the membership list before assigning examinations to that group."
    ],
    "notes": "Groups are for operational assignment, not academic programmes. Changing a group does not rewrite existing examination assignments.",
    "example": "TEST-A: three candidates; TEST-B: two candidates.",
    "troubleshooting": "",
    "video": "cbt-groups.mp4",
    "video_label": "Illustrated walkthrough — Candidate groups"
  },
  "cbt.candidates.import": {
    "title": "Candidate import",
    "scope": "Shared administration",
    "steps": [
      "Create any required candidate groups first.",
      "Open Import candidates and download the CSV or XLSX template.",
      "Fill Full Name, Email, Candidate Number and Group Code. Email is optional, and blank candidate numbers are generated. Use existing group codes separated by semicolons; Group Code is optional.",
      "Upload the file and validate the preview; correct rejected records.",
      "Confirm valid rows within remaining capacity and inspect imported candidates."
    ],
    "notes": "Duplicate non-empty email addresses and duplicate candidate numbers are rejected. Empty email cells are supported. Use Reset password to issue credentials and share the assigned student login ID. Use Export CSV to retrieve login IDs after import.",
    "example": "Daniel Adewale / daniel@example.test / EDTEST001 / TEST-A.",
    "troubleshooting": "Check exact headers, group codes and capacity; previews expire.",
    "video": "cbt-candidates-import.mp4",
    "video_label": "Illustrated walkthrough — Candidate import",
    "extra_videos": [
      {
        "file": "student-portal-sign-in.mp4",
        "label": "Student login ID sign-in and student portal"
      }
    ]
  },
  "cbt.questions.taxonomy": {
    "title": "Subjects, topics and banks",
    "scope": "Shared administration",
    "steps": [
      "Open Question Bank and choose Manage Classifications.",
      "Create a subject or course with a unique code.",
      "Create topics under the appropriate subject.",
      "Create a question bank for that subject.",
      "Return to the grouped repository and open a classification to add questions."
    ],
    "notes": "A topic and bank must belong to the correct subject. Use Academic Structure to map courses to programmes.",
    "example": "MATH / Mathematics; Algebra; General Mathematics.",
    "troubleshooting": "",
    "video": "cbt-questions-taxonomy.mp4",
    "video_label": "Illustrated walkthrough — Subjects, topics and banks"
  },
  "cbt.questions": {
    "title": "Question bank",
    "scope": "Shared administration",
    "steps": [
      "Open Question Bank and choose Subjects, Topics or Question banks.",
      "Apply academic filters if appropriate and click View questions on the desired classification.",
      "Add a question or import a spreadsheet; configure type, answers, marks and explanation. For short answers and essays, expand Grading configuration and choose manual, accepted answers, structured criteria or hybrid.",
      "Preview questions and use Edit to correct content; a new version is created.",
      "Use Lock or Unlock to protect content, and Enable or Disable to control selection.",
      "Select questions on the current page, choose Change access mode, select the desired mode and Apply selected. Check each question’s effective practice and exam eligibility. Delete only eligible unused questions."
    ],
    "notes": "Locked questions can still be available for exams. Parent restrictions are inherited; referenced question versions cannot be permanently deleted.",
    "example": "",
    "troubleshooting": "If a question cannot be changed, check individual and parent locks; if unavailable, check status and access mode.",
    "video": "cbt-questions.mp4",
    "video_label": "Illustrated walkthrough — Question bank"
  },
  "cbt.questions.import": {
    "title": "Question import",
    "scope": "Shared administration",
    "steps": [
      "Create the subject, topics and bank before importing.",
      "Open Import questions and download the template for the intended classification.",
      "Populate the template with exact subject code, bank and topic names, type, question text, difficulty, marks and answer details.",
      "Separate options and correct option positions with pipes; use one-based correct positions. Optional Grading Method and Marking Criteria columns support flexible grading. Old templates remain valid.",
      "Upload, validate and review rejected rows, then confirm eligible rows.",
      "Open the target classification and verify question types and answers."
    ],
    "notes": "Locked classifications reject imports. Duplicate checks and subscription capacity apply; do not upload the same file twice to add new questions.",
    "example": "Single choice: 2 + 2? Options: 3|4|5; correct position: 2.",
    "troubleshooting": "Download a fresh template; check exact headers and classification names.",
    "video": "cbt-questions-import.mp4",
    "video_label": "Illustrated walkthrough — Question import"
  },
  "cbt.exams": {
    "title": "Examination setup",
    "scope": "Shared administration",
    "steps": [
      "Open Examinations and create a draft with code, title, type, duration, attempts and pass percentage.",
      "Choose a curriculum mapping for an institutional exam if required.",
      "Open the draft and add one or more sections.",
      "Open Browse & add more questions. Select manual questions individually or tick multiple eligible questions on the current page and use Add selected questions. Choose a section and optional common marks before submitting; blank uses each bank mark. Add selections before switching pages. After a successful save the question browser closes and returns you to the selected section. Already-added questions are hidden when you reopen it. Alternatively create random pools. Enter marks per question; manual defaults come from the Question Bank. Use Edit marks or apply marks to all manual questions in a section.",
      "Use the live availability report to check each pool. Counts exclude inactive, disabled or restricted questions; avoid overlapping pools.",
      "Configure schedules and assignments in the same examination management page. Published content stays locked. Open Schedules and assignments to reschedule unused windows, extend a used window or create another schedule. Enter a reason for published schedule changes. Existing attempts retain their original deadlines.",
      "Review and publish only when all required checks pass.",
      "Open Results & Reports to view recorded attempts and configure result visibility. Published assessments can retain or change result release settings without changing questions or marks."
    ],
    "notes": "Publication freezes question versions and marks. Scheduled candidate delivery is provided by Stage 5.1/5.2; verify installation before use.",
    "example": "MATH-TEST-01: 15 minutes, five random Mathematics questions, two marks each.",
    "troubleshooting": "Check active examination-enabled questions, overlapping pools and assigned candidates if publication fails.",
    "video": "cbt-exams.mp4",
    "video_label": "Illustrated walkthrough — Examination setup"
  },
  "cbt.exams.show": {
    "title": "Examination management, scheduling and assignment",
    "scope": "Shared administration",
    "steps": [
      "Open a draft examination from the examination directory.",
      "Add sections, then open Browse & add more questions for manual selection or add non-overlapping pools. After manual addition or marks editing, review the selected section directly. Reopen the browser to add more; it hides already-added questions. Review maximum marks before publication.",
      "Enter opening and closing times using the organisation timezone; ensure the window covers the duration.",
      "Assign candidates to a schedule by all eligible candidates, candidate numbers, group, academic criteria or course registration.",
      "Check every schedule has eligible assigned candidates and that no candidate is assigned to two windows.",
      "Publish the examination after validation; use permitted suspension, resumption or archive controls when required.",
      "Open Results & Reports to view recorded attempts and configure result visibility. Published assessments can retain or change result release settings without changing questions or marks."
    ],
    "notes": "Published content and marks are frozen. Blank negative marks inherit the question version deduction capped at allocated marks; zero explicitly disables it. Deductions apply only when negative marking is enabled. Published schedules can be managed by authorised administrators. Reschedule unused windows or extend closing times of used windows; candidate assignments, attempt counts and original attempt deadlines are retained.",
    "example": "Batch A: 09:00–10:00; Batch B: 11:00–12:00; 15-minute individual duration.",
    "troubleshooting": "Check schedule dates, eligibility and registration mapping. Dates display in the institution timezone. If a window has closed, open Reschedule window or Extend closing time in Schedules and assignments. If a deduction exceeds awarded marks, edit the affected allocation before saving or publishing.",
    "video": "cbt-exam-marks.mp4",
    "video_label": "Illustrated walkthrough — Examination management, scheduling and assignment",
    "extra_videos": [
      {
        "file": "cbt-rescheduling.mp4",
        "label": "Reschedule published examinations"
      }
    ]
  },
  "password": {
    "title": "Account security",
    "scope": "Shared administration",
    "steps": [
      "For a personal change, open Change password and enter the current password and a new password of at least 12 characters.",
      "For an administrative reset, open the target account Reset password action and confirm with your own administrator login password (not the account holder’s password). Your own password remains unchanged.",
      "Copy the generated credential securely before leaving the page.",
      "Ask the account holder to change the temporary password at next login."
    ],
    "notes": "Administrative resets invalidate previous credentials. Shared accounts may require global recovery.",
    "example": "",
    "troubleshooting": "Use the global account recovery path if an organisation reset is blocked for a shared account.",
    "video": "password.mp4",
    "video_label": "Illustrated walkthrough — Account security"
  },
  "workspace": {
    "title": "Workspace selection",
    "scope": "Shared administration",
    "steps": [
      "Sign in with your account.",
      "If you have multiple eligible workspaces, select the platform or organisation card you need.",
      "Use the profile menu to switch workspaces when available.",
      "Sign out when using a shared computer."
    ],
    "notes": "A single eligible workspace can open automatically. Inactive memberships and missing permissions may prevent access.",
    "example": "",
    "troubleshooting": "",
    "video": "workspace.mp4",
    "video_label": "Illustrated walkthrough — Workspace selection"
  },
  "dashboard": {
    "title": "Organisation dashboard",
    "scope": "Client Admin",
    "steps": [
      "Sign in and choose your organisation workspace if prompted.",
      "Review your organisation statistics and available features.",
      "Use Academic Structure to configure institutional records if needed.",
      "Open Candidates, Question Bank or Examinations from the CBT section if subscribed."
    ],
    "notes": "A subscription feature and the appropriate permission are both needed.",
    "example": "",
    "troubleshooting": "Missing CBT menu: ask the owner to check subscription and role permissions.",
    "video": "client-dashboard.mp4",
    "video_label": "Illustrated walkthrough — Organisation dashboard"
  },
  "users": {
    "title": "Organisation users",
    "scope": "Client Admin",
    "steps": [
      "Open Users in your organisation workspace.",
      "Create a staff membership and assign an appropriate organisation role.",
      "Review the user list and use Edit to manage membership status and role assignment.",
      "If authorised, reset the password and securely give the temporary credential to the account holder."
    ],
    "notes": "Suspending a membership does not suspend the global account. Shared accounts may require global recovery.",
    "example": "",
    "troubleshooting": "",
    "video": "client-users.mp4",
    "video_label": "Illustrated walkthrough — Organisation users"
  },
  "roles": {
    "title": "Organisation roles",
    "scope": "Client Admin",
    "steps": [
      "Open Roles and create an organisation role.",
      "Choose only the implemented permissions needed by staff from subscribed features.",
      "Save and assign the role in Users.",
      "Test with a staff account and adjust privileges if needed."
    ],
    "notes": "An organisation role cannot grant an unsubscribed feature or bypass owner-only restrictions.",
    "example": "A question author may need view and create but not purge.",
    "troubleshooting": "",
    "video": "client-roles.mp4",
    "video_label": "Illustrated walkthrough — Organisation roles"
  },
  "activity-logs": {
    "title": "Platform activity logs",
    "scope": "Super Admin",
    "steps": [
      "Open Activity logs.",
      "Use available filters to locate an actor, module or action.",
      "Open a record to inspect its scope and changes.",
      "Export records if your permission allows it."
    ],
    "notes": "Support actions may appear in both platform and organisation logs. Logs should not contain passwords.",
    "example": "",
    "troubleshooting": "",
    "video": "platform-activity-logs.mp4",
    "video_label": "Illustrated walkthrough — Platform activity logs"
  },
  "activity": {
    "title": "Organisation activity logs",
    "scope": "Client Admin",
    "steps": [
      "Open Activity logs in your organisation.",
      "Find the relevant event using available filters.",
      "Open its details to inspect actor, action and changes.",
      "Use the record to investigate an unexpected update."
    ],
    "notes": "Organisation logs are tenant-scoped; platform support actions identify the actual administrator.",
    "example": "",
    "troubleshooting": "",
    "video": "client-activity.mp4",
    "video_label": "Illustrated walkthrough — Organisation activity logs"
  },
  "settings": {
    "title": "Organisation settings",
    "scope": "Client Admin",
    "steps": [
      "Open Settings from the organisation sidebar.",
      "Review organisation information and available settings.",
      "Update permitted values and save.",
      "Verify changes in the organisation workspace."
    ],
    "notes": "Settings apply only to the current organisation.",
    "example": "",
    "troubleshooting": "",
    "video": "client-settings.mp4",
    "video_label": "Illustrated walkthrough — Organisation settings"
  },
  "candidates": {
    "title": "Global candidate directory",
    "scope": "Super Admin",
    "steps": [
      "Open Candidates in the platform oversight section.",
      "Review the candidate directory and narrow it to the relevant organisation.",
      "Select the organisation operational workspace to register, edit or import candidates.",
      "Return to the global directory to inspect another organisation."
    ],
    "notes": "Global oversight is read-only. Candidate capacity and permissions apply in the selected organisation.",
    "example": "",
    "troubleshooting": "",
    "video": "global-candidates.mp4",
    "video_label": "Illustrated walkthrough — Global candidate directory"
  },
  "questions": {
    "title": "Global question directory",
    "scope": "Super Admin",
    "steps": [
      "Open Question bank in the platform sidebar.",
      "Review grouped organisation question counts.",
      "Choose the organisation to open its operational repository.",
      "Use its subject, topic or bank directory to manage questions."
    ],
    "notes": "Global oversight is read-only; operational drill-down requires entitlement.",
    "example": "",
    "troubleshooting": "",
    "video": "global-questions.mp4",
    "video_label": "Illustrated walkthrough — Global question directory"
  },
  "exams": {
    "title": "Global examination directory",
    "scope": "Super Admin",
    "steps": [
      "Open Examinations in the platform sidebar.",
      "Review examination records and filter by organisation where available.",
      "Select the organisation to manage its exams.",
      "Check the organisation name before creating or publishing an examination."
    ],
    "notes": "Global oversight is read-only; scheduled examination entitlement applies to operations.",
    "example": "",
    "troubleshooting": "",
    "video": "global-exams.mp4",
    "video_label": "Illustrated walkthrough — Global examination directory"
  },
  "cbt.practice": {
    "title": "Practice tests",
    "scope": "Shared administration",
    "steps": [
      "Enable Practice Tests in the organisation subscription and grant management permissions.",
      "Set a question bank and its questions to practice or both access modes; check inherited subject and topic restrictions.",
      "Create a draft. Choose learning mode for immediate feedback or mock mode for feedback after submission. Set duration and attempts; zero means untimed or unlimited respectively.",
      "Select a bank, optional topic and difficulty. Read the live eligible count and exclusion summary before choosing the quantity and marks. Select an optional curriculum mapping if appropriate.",
      "Select an audience and optional availability dates. Save and review the candidate count.",
      "Publish to freeze eligible question versions. Disable to suspend access, or duplicate to revise published content.",
      "Open Results & Reports to view recorded attempts and configure result visibility. Published assessments can retain or change result release settings without changing questions or marks."
    ],
    "notes": "Candidate attempts and scoring are future work. Short answer and essay questions are excluded. Audiences are snapshots, not live groups.",
    "example": "Five Mathematics questions, learning mode, untimed, unlimited attempts.",
    "troubleshooting": "Use the live pool availability report before publishing. It lists filter exclusions, inactive or disabled records, access restrictions, missing versions and unsupported question types. In the Question Bank select questions on the current page, choose Change access mode, select Practice only or Examination and practice, then Apply selected. Check parent access separately.",
    "video": "practice-pool-availability.mp4",
    "video_label": "Illustrated walkthrough — Practice pool availability"
  },
  "practice": {
    "title": "Global practice directory",
    "scope": "Super Admin",
    "steps": [
      "Open Practice tests in oversight.",
      "Filter by organisation or search title.",
      "Select an entitled organisation to manage its tests."
    ],
    "notes": "Global directory is read-only.",
    "example": "Select a demo academy.",
    "troubleshooting": "Check oversight permissions and subscription entitlement.",
    "video": "practice-tests.mp4",
    "video_label": "Illustrated walkthrough — Practice tests"
  },
  "cbt.results": {
    "title": "Assessment results and release controls",
    "scope": "Client Admin and organisation-specific Super Admin",
    "steps": [
      "Open CBT → Results & Reports and select Examination results or Practice test results.",
      "Filter by assessment, candidate name or number, and status. Review scores, percentage and correct-answer counts separately.",
      "Choose one assessment to change automatic release, breakdown or question review settings. Save a reason for any change.",
      "Select eligible graded attempts and release or withdraw them, or open an individual attempt.",
      "Use Export filtered CSV when the Advanced Results feature and export permission are available.",
      "Open a submitted attempt and choose View marked script, Candidate response sheet or Printable result summary. Use Print / Save as PDF. Upload the institution logo under Organisation → Document branding. Enable answer review in the assessment result policy when disclosure is appropriate.",
      "Switch marked script, candidate response sheet and result summary directly in the document viewer. Only the marked script includes grading criteria and marks."
    ],
    "notes": "Enabling immediate release releases existing graded results; disabling it withdraws them. Neither operation changes scores. Previously viewed results cannot be recalled. Practice attempts are supported.",
    "example": "Five questions worth two marks each: four correct gives 8/10, 80% and 4/5 correct.",
    "troubleshooting": "If results are missing, clear filters and check that candidates have submitted. If grading is pending, wait for authorised manual grading. If the release controls are missing, ask your role administrator to grant cbt.core.results_release.",
    "video": "assessment-results.mp4",
    "video_label": "Illustrated results and release walkthrough",
    "extra_videos": [
      {
        "file": "answer-review-and-branding.mp4",
        "label": "Illustrated answer review and branded scripts"
      },
      {
        "file": "report-refinements.mp4",
        "label": "Illustrated grading, Excel export and script formats"
      }
    ]
  },
  "branding": {
    "title": "Institution document branding",
    "scope": "Client Admin and organisation-specific Super Admin",
    "steps": [
      "Open Organisation → Document branding, or the branding link in Results & Reports.",
      "Choose a PNG, JPEG or WebP logo up to 2 MB and 2000 × 2000 pixels.",
      "Upload and save, then inspect the document header preview.",
      "Open a submitted result and print a script or summary. Replace or remove the logo whenever required."
    ],
    "notes": "Documents use current branding. Previously printed or downloaded copies do not change.",
    "troubleshooting": "If the logo is missing, check the file format, size and organisation settings permission.",
    "video": "answer-review-and-branding.mp4",
    "video_label": "Illustrated answer review and document branding"
  },
  "cbt.monitoring": {
    "title": "Live examination monitoring",
    "scope": "Client Admin and organisation-specific Super Admin",
    "steps": [
      "Open CBT → Live Monitoring. Select a scheduled examination and Apply filters.",
      "Review attendance and per-attempt progress. Auto-refresh pauses while intervention details are open.",
      "Fullscreen is mandatory for examinations and practice. Configure optional browser activity recording; notify candidates first.",
      "Open Intervene to record an incident, send a warning, grant extra time or force submission, depending on your role. Enter a reason and confirm.",
      "Extra time is limited to 1–30 minutes per intervention and cannot exceed the schedule closing time.",
      "Filter by candidate to review the activity timeline; export attendance or activity CSV using the export permission."
    ],
    "notes": "Browser signals are not proof of malpractice. Question navigation uses AJAX and stays fullscreen. Candidates restore fullscreen if they exit or reopen an attempt; it is not a secure browser. Force submission uses server-saved responses only.",
    "troubleshooting": "Missing menu: activate Exam Monitoring and Scheduled Exams, then check your role. No recent contact: check connectivity. If extra time exceeds the window, ask an authorised scheduler to reschedule before the attempt expires.",
    "video": "live-monitoring.mp4",
    "video_label": "Illustrated live monitoring walkthrough"
  },
  "cbt.results.grading": {
    "title": "Manual grading",
    "scope": "Client Admin and organisation-specific Super Admin",
    "steps": [
      "Open Results & Reports → Examination results → Manual grading queue.",
      "Open Grade script for a submitted attempt. Compare each frozen response to the available marking guidance. Hybrid questions show a rule-based suggestion. If AI-assisted grading is entitled and configured, an authorised examiner can request an external suggestion after confirming permission to share the response.",
      "Inspect matched and unmatched weighted answer points. Accept suggested marks fills the mark field only; review it, provide a reason and save to award marks.",
      "Review any suggested score and enter the final marks yourself from zero to the question maximum. Leave ungraded answers blank to skip. Save the current page before navigating.",
      "Enter a reason and save. Once all subjective responses have marks, the final result is recalculated.",
      "To correct existing marks, use a role with regrading permission. Corrected final results must be released again."
    ],
    "notes": "Objective marks and candidate responses are not changed. Blank subjective responses already score zero. Grader feedback follows answer-review visibility.",
    "troubleshooting": "Missing Grade script: check scheduled examination entitlement and manual-grade permission. Stale mark: reopen the script to retrieve current grades before retrying.",
    "video": "flexible-grading.mp4",
    "video_label": "Illustrated flexible grading walkthrough",
    "extra_videos": [
      {
        "file": "report-refinements.mp4",
        "label": "Illustrated grading, Excel export and script formats"
      }
    ]
  },
  "cbt.results.analytics": {
    "title": "Advanced result analytics",
    "scope": "Client Admin and organisation-specific Super Admin",
    "steps": [
      "Open examination or practice results and select Advanced analytics.",
      "Choose an assessment and generate analytics.",
      "Review graded attempt counts, unique candidates, mean score, pass rate and distribution.",
      "Review question version performance and exposures. Retakes count separately.",
      "Expand or collapse score distribution and question performance. Question types, grading methods and mathematical expressions are displayed.",
      "Choose Export analytics CSV or Download Excel (.xlsx). Excel includes three worksheets and supported institution branding; export permission is required."
    ],
    "notes": "Pending and active attempts are excluded; item credit is normalised by the allocated marks and may be negative.",
    "troubleshooting": "Missing analytics: enable Advanced Results and grant generate permission. Empty report: select an assessment with fully graded attempts. Excel export needs PhpSpreadsheet. If the report exceeds 10,000 question versions, use CSV. CSV exports contain a UTF-8 BOM for Excel compatibility.",
    "video": "manual-grading.mp4",
    "video_label": "Illustrated grading and analytics walkthrough",
    "extra_videos": [
      {
        "file": "report-refinements.mp4",
        "label": "Illustrated grading, Excel export and script formats"
      }
    ]
  }
}
JSON, true, 512, JSON_THROW_ON_ERROR);
