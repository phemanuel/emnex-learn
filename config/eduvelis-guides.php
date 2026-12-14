<?php
return array (
  'platform.dashboard' => 
  array (
    'title' => 'Platform dashboard',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Sign in and select the platform workspace if prompted.',
      1 => 'Review organisation, subscription and feature statistics.',
      2 => 'Open Clients to inspect an organisation or Oversight to review operational activity.',
      3 => 'Use the sidebar to open catalogue, security and settings pages.',
    ),
    'notes' => 'Sidebar items depend on platform permissions. Statistics do not grant operational access.',
    'example' => '',
    'troubleshooting' => 'Missing menu: check the platform role and whether the route is installed.',
    'video' => 'platform-dashboard.mp4',
    'video_label' => 'Illustrated walkthrough — Platform dashboard',
  ),
  'client.dashboard' => 
  array (
    'title' => 'Organisation dashboard',
    'scope' => 'Client Admin',
    'steps' => 
    array (
      0 => 'Sign in and choose your organisation workspace if prompted.',
      1 => 'Review your organisation statistics and available features.',
      2 => 'Use Academic Structure to configure institutional records if needed.',
      3 => 'Open Candidates, Question Bank or Examinations from the CBT section if subscribed.',
    ),
    'notes' => 'A subscription feature and the appropriate permission are both needed.',
    'example' => '',
    'troubleshooting' => 'Missing CBT menu: ask the owner to check subscription and role permissions.',
    'video' => 'client-dashboard.mp4',
    'video_label' => 'Illustrated walkthrough — Organisation dashboard',
  ),
  'clients' => 
  array (
    'title' => 'Client management',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Clients and choose Create client.',
      1 => 'Enter organisation details and the initial owner information. Use an unused owner email.',
      2 => 'Select the billing cycle and desired features. Review included dependencies, limits and calculated quote.',
      3 => 'Confirm provisioning. Securely copy the temporary owner password if generated.',
      4 => 'Open the client details to review the subscription, edit organisation details or change status.',
    ),
    'notes' => 'Provisioning is manual; it does not collect a payment. Existing global accounts are not duplicated.',
    'example' => 'Create a demo institution with CBT Core, Candidates, Question Bank and Scheduled Examinations.',
    'troubleshooting' => 'If a quote fails, check that every required feature has an active price for the billing cycle.',
    'video' => 'clients.mp4',
    'video_label' => 'Illustrated walkthrough — Client management',
  ),
  'modules' => 
  array (
    'title' => 'Module catalogue',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Modules and choose Create module.',
      1 => 'Enter name, unique permanent code and description; select active status.',
      2 => 'Save and verify the entry in the directory.',
      3 => 'Use Edit to change permitted details or deactivate a retired module.',
    ),
    'notes' => 'Do not change established machine-readable codes. Deactivation is not deletion.',
    'example' => 'CBT is a module; scheduled examinations is a feature within it.',
    'troubleshooting' => '',
    'video' => 'modules.mp4',
    'video_label' => 'Illustrated walkthrough — Module catalogue',
  ),
  'features' => 
  array (
    'title' => 'Feature catalogue',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Features and select Create feature.',
      1 => 'Choose the parent module, enter name and permanent code, and set available defaults and limits.',
      2 => 'Select prerequisite features, avoiding circular dependencies.',
      3 => 'Save the feature and open its pricing page to configure billing.',
    ),
    'notes' => 'Feature dependencies are included when quoting subscriptions. Planned code does not become operational simply by creating a feature.',
    'example' => '',
    'troubleshooting' => 'If saving dependencies fails, check for a circular dependency or inactive prerequisite.',
    'video' => 'features.mp4',
    'video_label' => 'Illustrated walkthrough — Feature catalogue',
  ),
  'features.prices' => 
  array (
    'title' => 'Feature pricing and revisions',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Features & pricing and choose Pricing for the feature.',
      1 => 'Review the separate monthly and annual cards. Publish a first price or expand Revise price.',
      2 => 'Choose immediate publication or a future effective date in the displayed platform timezone. Enter recurring fee, setup fee and reason.',
      3 => 'Edit or cancel a scheduled replacement before scheduling another. Retire only when you intend to stop new quotations for that cycle.',
      4 => 'Review Price history and platform Activity Logs. Generate a fresh quote after any effective change.',
    ),
    'notes' => 'Existing subscriptions retain their original price snapshots. Subscription modification or renewal generates a new quote under the existing lifecycle rules. Zero fee is not the same as a missing price.',
    'example' => 'Revise a monthly price from NGN 5,000 to NGN 7,500. The earlier price remains effective until the scheduled replacement begins.',
    'troubleshooting' => 'Missing price: publish a valid price for the billing cycle. Scheduled replacement: edit or cancel it before another revision. Stale form: refresh and review the latest values.',
    'video' => 'price-revisions.mp4',
    'video_label' => 'Illustrated walkthrough — Price revisions',
  ),
  'subscriptions' => 
  array (
    'title' => 'Subscription management',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Subscriptions and select a record.',
      1 => 'Review features, limits, price snapshots, period and status.',
      2 => 'Use Renew or Modify when available; select the new configuration and review the quote.',
      3 => 'Confirm the successor subscription, or use Cancel when appropriate.',
    ),
    'notes' => 'Replacement is not automatically prorated. Historical records remain intact; activation is manual.',
    'example' => '',
    'troubleshooting' => 'Review entitlement status and dependency pricing if a feature is missing.',
    'video' => 'subscriptions.mp4',
    'video_label' => 'Illustrated walkthrough — Subscription management',
  ),
  'platform.users' => 
  array (
    'title' => 'Platform users',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Users in the platform workspace.',
      1 => 'Create a staff account using a unique email and select an appropriate platform role.',
      2 => 'Save and open the account to update its permitted details or active status.',
      3 => 'If authorised, use Reset password, confirm with your own password and deliver the generated credential securely.',
    ),
    'notes' => 'Platform roles do not grant tenant staff membership. Never share temporary credentials in public channels.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'platform-users.mp4',
    'video_label' => 'Illustrated walkthrough — Platform users',
  ),
  'client.users' => 
  array (
    'title' => 'Organisation users',
    'scope' => 'Client Admin',
    'steps' => 
    array (
      0 => 'Open Users in your organisation workspace.',
      1 => 'Create a staff membership and assign an appropriate organisation role.',
      2 => 'Review the user list and use Edit to manage membership status and role assignment.',
      3 => 'If authorised, reset the password and securely give the temporary credential to the account holder.',
    ),
    'notes' => 'Suspending a membership does not suspend the global account. Shared accounts may require global recovery.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'client-users.mp4',
    'video_label' => 'Illustrated walkthrough — Organisation users',
  ),
  'platform.roles' => 
  array (
    'title' => 'Platform roles',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Roles and choose Create role.',
      1 => 'Enter role details and select only the implemented permissions needed by that job.',
      2 => 'Save the role and assign it to platform staff through Users.',
      3 => 'Review permissions after changes and test with a non-super-admin account.',
    ),
    'notes' => 'Platform roles are separate from organisation roles; planned permissions do not grant access.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'platform-roles.mp4',
    'video_label' => 'Illustrated walkthrough — Platform roles',
  ),
  'client.roles' => 
  array (
    'title' => 'Organisation roles',
    'scope' => 'Client Admin',
    'steps' => 
    array (
      0 => 'Open Roles and create an organisation role.',
      1 => 'Choose only the implemented permissions needed by staff from subscribed features.',
      2 => 'Save and assign the role in Users.',
      3 => 'Test with a staff account and adjust privileges if needed.',
    ),
    'notes' => 'An organisation role cannot grant an unsubscribed feature or bypass owner-only restrictions.',
    'example' => 'A question author may need view and create but not purge.',
    'troubleshooting' => '',
    'video' => 'client-roles.mp4',
    'video_label' => 'Illustrated walkthrough — Organisation roles',
  ),
  'permissions' => 
  array (
    'title' => 'Permission registry',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Permissions in the platform workspace.',
      1 => 'Review permission codes, scope and implementation status.',
      2 => 'Open Roles to grant relevant implemented permissions to staff.',
      3 => 'Recheck the role after changes.',
    ),
    'notes' => 'The registry is not a substitute for feature entitlement. Planned actions remain unavailable.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'permissions.mp4',
    'video_label' => 'Illustrated walkthrough — Permission registry',
  ),
  'platform.activity-logs' => 
  array (
    'title' => 'Platform activity logs',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Activity logs.',
      1 => 'Use available filters to locate an actor, module or action.',
      2 => 'Open a record to inspect its scope and changes.',
      3 => 'Export records if your permission allows it.',
    ),
    'notes' => 'Support actions may appear in both platform and organisation logs. Logs should not contain passwords.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'platform-activity-logs.mp4',
    'video_label' => 'Illustrated walkthrough — Platform activity logs',
  ),
  'client.activity' => 
  array (
    'title' => 'Organisation activity logs',
    'scope' => 'Client Admin',
    'steps' => 
    array (
      0 => 'Open Activity logs in your organisation.',
      1 => 'Find the relevant event using available filters.',
      2 => 'Open its details to inspect actor, action and changes.',
      3 => 'Use the record to investigate an unexpected update.',
    ),
    'notes' => 'Organisation logs are tenant-scoped; platform support actions identify the actual administrator.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'client-activity.mp4',
    'video_label' => 'Illustrated walkthrough — Organisation activity logs',
  ),
  'platform.settings' => 
  array (
    'title' => 'Platform settings',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Settings in the platform workspace.',
      1 => 'Review support email, phone, announcement and default organisation configuration.',
      2 => 'Update permitted values and save.',
      3 => 'Verify the saved settings and check the relevant client-facing display.',
    ),
    'notes' => 'Defaults for new organisations do not automatically rewrite existing clients.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'platform-settings.mp4',
    'video_label' => 'Illustrated walkthrough — Platform settings',
  ),
  'client.settings' => 
  array (
    'title' => 'Organisation settings',
    'scope' => 'Client Admin',
    'steps' => 
    array (
      0 => 'Open Settings from the organisation sidebar.',
      1 => 'Review organisation information and available settings.',
      2 => 'Update permitted values and save.',
      3 => 'Verify changes in the organisation workspace.',
    ),
    'notes' => 'Settings apply only to the current organisation.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'client-settings.mp4',
    'video_label' => 'Illustrated walkthrough — Organisation settings',
  ),
  'oversight' => 
  array (
    'title' => 'Client oversight',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Client oversight.',
      1 => 'Select an organisation to review its operational counts and subscription status.',
      2 => 'Use an available module directory to investigate records.',
      3 => 'For changes, select the specific organisation and open its operational workspace.',
    ),
    'notes' => 'Global directories are read-only; operational access requires appropriate authority and entitlement.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'oversight.mp4',
    'video_label' => 'Illustrated walkthrough — Client oversight',
  ),
  'global.academic' => 
  array (
    'title' => 'Academic organisation selection',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Academic structure in the platform sidebar.',
      1 => 'Choose the organisation you want to manage.',
      2 => 'Verify the organisation name before editing.',
      3 => 'Use the academic guide in the selected organisation for curriculum and enrolment tasks.',
    ),
    'notes' => 'Academic records are organisation-specific.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'global-academic.mp4',
    'video_label' => 'Illustrated walkthrough — Academic organisation selection',
  ),
  'global.candidates' => 
  array (
    'title' => 'Global candidate directory',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Candidates in the platform oversight section.',
      1 => 'Review the candidate directory and narrow it to the relevant organisation.',
      2 => 'Select the organisation operational workspace to register, edit or import candidates.',
      3 => 'Return to the global directory to inspect another organisation.',
    ),
    'notes' => 'Global oversight is read-only. Candidate capacity and permissions apply in the selected organisation.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'global-candidates.mp4',
    'video_label' => 'Illustrated walkthrough — Global candidate directory',
  ),
  'global.questions' => 
  array (
    'title' => 'Global question directory',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Question bank in the platform sidebar.',
      1 => 'Review grouped organisation question counts.',
      2 => 'Choose the organisation to open its operational repository.',
      3 => 'Use its subject, topic or bank directory to manage questions.',
    ),
    'notes' => 'Global oversight is read-only; operational drill-down requires entitlement.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'global-questions.mp4',
    'video_label' => 'Illustrated walkthrough — Global question directory',
  ),
  'global.exams' => 
  array (
    'title' => 'Global examination directory',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Examinations in the platform sidebar.',
      1 => 'Review examination records and filter by organisation where available.',
      2 => 'Select the organisation to manage its exams.',
      3 => 'Check the organisation name before creating or publishing an examination.',
    ),
    'notes' => 'Global oversight is read-only; scheduled examination entitlement applies to operations.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'global-exams.mp4',
    'video_label' => 'Illustrated walkthrough — Global examination directory',
  ),
  'operational.select' => 
  array (
    'title' => 'Organisation selection',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open an operational module from the platform sidebar.',
      1 => 'Select the organisation whose records you need to manage.',
      2 => 'Verify the selected organisation in the page header.',
      3 => 'Return to the platform directory to switch organisations.',
    ),
    'notes' => 'Operations use the real administrator identity and remain subject to entitlement and audit logging.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'operational-select.mp4',
    'video_label' => 'Illustrated walkthrough — Organisation selection',
  ),
  'academic' => 
  array (
    'title' => 'Academic structure',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Open Academic Structure and configure the institution terminology.',
      1 => 'Create faculties, departments, programmes and levels where required.',
      2 => 'Apply the institution preset or select individual academic components. Create sessions and periods only if enabled; periods require sessions.',
      3 => 'Create courses and map them to enabled academic dimensions under Curriculum. A training academy can map courses to programmes alone. A CBT centre can use candidate groups without formal enrolments.',
      4 => 'Click Edit on an existing row to correct its details and save.',
      5 => 'Register candidates before adding academic enrolments and course registrations; use the enrolment import for bulk registration.',
    ),
    'notes' => 'Referenced curriculum cannot be remapped. Preserve enrolment history by deactivating incorrect entries and creating appropriate replacements.',
    'example' => 'DEMO-BA / 100L / MATH / 2026/2027 / First Semester.',
    'troubleshooting' => 'Check that each enabled academic dimension is active and belongs to the current organisation. Leave disabled dimensions blank. Existing incompatible academic history blocks configuration changes.',
    'video' => 'academic.mp4',
    'video_label' => 'Illustrated walkthrough — Academic structure',
    'extra_videos' => 
    array (
      0 => 
      array (
        'file' => 'flexible-academic.mp4',
        'label' => 'Flexible academic structure and period-free registration',
      ),
      1 => 
      array (
        'file' => 'academic-edit.mp4',
        'label' => 'Editing a programme (original walkthrough)',
      ),
      2 => 
      array (
        'file' => 'academic-enrolment.mp4',
        'label' => 'Academic enrolment and course registration',
      ),
    ),
  ),
  'academic.enrolment' => 
  array (
    'title' => 'Academic enrolment, updates and course registration',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Create programmes, levels, sessions and curriculum; register candidates first.',
      1 => 'For new enrolments use Academic Structure > Candidate enrolments. Leave both Academic Period Name and Subject Code blank for enrolment only.',
      2 => 'Open Manage academic enrolments when formal enrolment is enabled. Filter by enabled academic components, group or candidate. Click View / Edit or select records on the current page.',
      3 => 'Choose Register selected courses or Register all curriculum courses and select a period only when periods are enabled. Confirm the operation.',
      4 => 'Choose Correct only for records without course or relevant examination history. Choose Transfer for a different programme or Promote for a different level in a later session.',
      5 => 'For Excel updates download the update template and reference codes. Keep the enrolment ID and candidate number; enter one action per row.',
      6 => 'Use correct, transfer, promote, register, register_all, remove_course, deactivate or reactivate. For destination actions specify the changed programme/level/session; leave unused fields blank. For course actions specify Subject Code (except register_all) and Academic Period Name only when periods are enabled. Leave disabled fields blank.',
      7 => 'Validate and preview the upload, resolve every issue and confirm. Verify the resulting registrations or successor enrolments.',
    ),
    'notes' => 'Transfers deactivate the source enrolment; promotions retain the source session. Course removal deactivates the registration. No courses are copied automatically. Bulk operations are atomic. Maximum 200 records per update upload.',
    'example' => 'Select all five demo enrolments, choose Register selected courses, select First Semester and MATH, confirm.',
    'troubleshooting' => 'Use exact codes and period names. Direct corrections are blocked when registrations or relevant exam history exist. Use an active curriculum and ensure the destination does not conflict with another enrolment.',
    'video' => 'academic-enrolment-updates.mp4',
    'video_label' => 'Illustrated walkthrough — Managing academic enrolments',
    'extra_videos' => 
    array (
      0 => 
      array (
        'file' => 'academic-enrolment.mp4',
        'label' => 'Original enrolment and registration walkthrough',
      ),
    ),
  ),
  'cbt.candidates' => 
  array (
    'title' => 'Candidate management',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Open Candidates and choose Create candidate.',
      1 => 'Enter full name and student / candidate number. Email is optional; if supplied, it must be unique.',
      2 => 'Save and verify the candidate appears in the directory.',
      3 => 'Use Edit or status controls to manage candidate details and activation.',
      4 => 'Use Export or bulk actions when authorised; reset passwords securely where needed.',
      5 => 'Share the student sign-in link displayed on the Candidates page, the assigned student login ID and temporary password. Students enter their email or login ID and password; no institution code is required. The login ID may differ from the institutional student number. Students without email must contact an authorised administrator for password resets.',
    ),
    'notes' => 'Candidate group membership is not academic enrolment. Candidate status is separate from the global user account.',
    'example' => '',
    'troubleshooting' => 'If creation fails, check duplicate non-empty email, candidate number and remaining subscription capacity. For login issues, verify the assigned login ID in Candidates.',
    'video' => 'cbt-candidates.mp4',
    'video_label' => 'Illustrated walkthrough — Candidate management',
    'extra_videos' => 
    array (
      0 => 
      array (
        'file' => 'student-portal-sign-in.mp4',
        'label' => 'Student login ID sign-in and student portal',
      ),
    ),
  ),
  'cbt.groups' => 
  array (
    'title' => 'Candidate groups',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Open Candidate groups and create a group with a unique code.',
      1 => 'Open the group to inspect its members.',
      2 => 'Select or remove candidate memberships and save.',
      3 => 'Verify the membership list before assigning examinations to that group.',
    ),
    'notes' => 'Groups are for operational assignment, not academic programmes. Changing a group does not rewrite existing examination assignments.',
    'example' => 'TEST-A: three candidates; TEST-B: two candidates.',
    'troubleshooting' => '',
    'video' => 'cbt-groups.mp4',
    'video_label' => 'Illustrated walkthrough — Candidate groups',
  ),
  'cbt.candidates.import' => 
  array (
    'title' => 'Candidate import',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Create any required candidate groups first.',
      1 => 'Open Import candidates and download the CSV or XLSX template.',
      2 => 'Fill Full Name, Email, Candidate Number and Group Code. Email is optional, and blank candidate numbers are generated. Use existing group codes separated by semicolons; Group Code is optional.',
      3 => 'Upload the file and validate the preview; correct rejected records.',
      4 => 'Confirm valid rows within remaining capacity and inspect imported candidates.',
    ),
    'notes' => 'Duplicate non-empty email addresses and duplicate candidate numbers are rejected. Empty email cells are supported. Use Reset password to issue credentials and share the assigned student login ID. Use Export CSV to retrieve login IDs after import.',
    'example' => 'Daniel Adewale / daniel@example.test / EDTEST001 / TEST-A.',
    'troubleshooting' => 'Check exact headers, group codes and capacity; previews expire.',
    'video' => 'cbt-candidates-import.mp4',
    'video_label' => 'Illustrated walkthrough — Candidate import',
    'extra_videos' => 
    array (
      0 => 
      array (
        'file' => 'student-portal-sign-in.mp4',
        'label' => 'Student login ID sign-in and student portal',
      ),
    ),
  ),
  'cbt.questions.taxonomy' => 
  array (
    'title' => 'Subjects, topics and banks',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Open Question Bank and choose Manage Classifications.',
      1 => 'Create a subject or course with a unique code.',
      2 => 'Create topics under the appropriate subject.',
      3 => 'Create a question bank for that subject.',
      4 => 'Return to the grouped repository and open a classification to add questions.',
    ),
    'notes' => 'A topic and bank must belong to the correct subject. Use Academic Structure to map courses to programmes.',
    'example' => 'MATH / Mathematics; Algebra; General Mathematics.',
    'troubleshooting' => '',
    'video' => 'cbt-questions-taxonomy.mp4',
    'video_label' => 'Illustrated walkthrough — Subjects, topics and banks',
  ),
  'cbt.questions' => 
  array (
    'title' => 'Question bank',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Open Question Bank and choose Subjects, Topics or Question banks.',
      1 => 'Apply academic filters if appropriate and click View questions on the desired classification.',
      2 => 'Add a question or import a spreadsheet; configure type, answers, marks and explanation. For short answers and essays, expand Grading configuration and choose manual, accepted answers, structured criteria or hybrid.',
      3 => 'Preview questions and use Edit to correct content; a new version is created.',
      4 => 'Use Lock or Unlock to protect content, and Enable or Disable to control selection.',
      5 => 'Select questions on the current page, choose Change access mode, select the desired mode and Apply selected. Check each question’s effective practice and exam eligibility. Delete only eligible unused questions.',
    ),
    'notes' => 'Locked questions can still be available for exams. Parent restrictions are inherited; referenced question versions cannot be permanently deleted.',
    'example' => '',
    'troubleshooting' => 'If a question cannot be changed, check individual and parent locks; if unavailable, check status and access mode.',
    'video' => 'cbt-questions.mp4',
    'video_label' => 'Illustrated walkthrough — Question bank',
  ),
  'cbt.questions.import' => 
  array (
    'title' => 'Question import',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Create the subject, topics and bank before importing.',
      1 => 'Open Import questions and download the template for the intended classification.',
      2 => 'Populate the template with exact subject code, bank and topic names, type, question text, difficulty, marks and answer details.',
      3 => 'Separate options and correct option positions with pipes; use one-based correct positions. Optional Grading Method and Marking Criteria columns support flexible grading. Old templates remain valid.',
      4 => 'Upload, validate and review rejected rows, then confirm eligible rows.',
      5 => 'Open the target classification and verify question types and answers.',
    ),
    'notes' => 'Locked classifications reject imports. Duplicate checks and subscription capacity apply; do not upload the same file twice to add new questions.',
    'example' => 'Single choice: 2 + 2? Options: 3|4|5; correct position: 2.',
    'troubleshooting' => 'Download a fresh template; check exact headers and classification names.',
    'video' => 'cbt-questions-import.mp4',
    'video_label' => 'Illustrated walkthrough — Question import',
  ),
  'cbt.exams' => 
  array (
    'title' => 'Examination setup',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Open Examinations and create a draft with code, title, type, duration, attempts and pass percentage.',
      1 => 'Choose a curriculum mapping for an institutional exam if required.',
      2 => 'Open the draft and add one or more sections.',
      3 => 'Open Browse & add more questions. Select manual questions individually or tick multiple eligible questions on the current page and use Add selected questions. Choose a section and optional common marks before submitting; blank uses each bank mark. Add selections before switching pages. After a successful save the question browser closes and returns you to the selected section. Already-added questions are hidden when you reopen it. Alternatively create random pools. Enter marks per question; manual defaults come from the Question Bank. Use Edit marks or apply marks to all manual questions in a section.',
      4 => 'Use the live availability report to check each pool. Counts exclude inactive, disabled or restricted questions; avoid overlapping pools.',
      5 => 'Configure schedules and assignments in the same examination management page. Published content stays locked. Open Schedules and assignments to reschedule unused windows, extend a used window or create another schedule. Enter a reason for published schedule changes. Existing attempts retain their original deadlines.',
      6 => 'Review and publish only when all required checks pass.',
      7 => 'Open Results & Reports to view recorded attempts and configure result visibility. Published assessments can retain or change result release settings without changing questions or marks.',
    ),
    'notes' => 'Publication freezes question versions and marks. Scheduled candidate delivery is provided by Stage 5.1/5.2; verify installation before use.',
    'example' => 'MATH-TEST-01: 15 minutes, five random Mathematics questions, two marks each.',
    'troubleshooting' => 'Check active examination-enabled questions, overlapping pools and assigned candidates if publication fails.',
    'video' => 'cbt-exams.mp4',
    'video_label' => 'Illustrated walkthrough — Examination setup',
  ),
  'cbt.exams.show' => 
  array (
    'title' => 'Examination management, scheduling and assignment',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Open a draft examination from the examination directory.',
      1 => 'Add sections, then open Browse & add more questions for manual selection or add non-overlapping pools. After manual addition or marks editing, review the selected section directly. Reopen the browser to add more; it hides already-added questions. Review maximum marks before publication.',
      2 => 'Enter opening and closing times using the organisation timezone; ensure the window covers the duration.',
      3 => 'Assign candidates to a schedule by all eligible candidates, candidate numbers, group, academic criteria or course registration.',
      4 => 'Check every schedule has eligible assigned candidates and that no candidate is assigned to two windows.',
      5 => 'Publish the examination after validation; use permitted suspension, resumption or archive controls when required.',
      6 => 'Open Results & Reports to view recorded attempts and configure result visibility. Published assessments can retain or change result release settings without changing questions or marks.',
    ),
    'notes' => 'Published content and marks are frozen. Blank negative marks inherit the question version deduction capped at allocated marks; zero explicitly disables it. Deductions apply only when negative marking is enabled. Published schedules can be managed by authorised administrators. Reschedule unused windows or extend closing times of used windows; candidate assignments, attempt counts and original attempt deadlines are retained.',
    'example' => 'Batch A: 09:00–10:00; Batch B: 11:00–12:00; 15-minute individual duration.',
    'troubleshooting' => 'Check schedule dates, eligibility and registration mapping. Dates display in the institution timezone. If a window has closed, open Reschedule window or Extend closing time in Schedules and assignments. If a deduction exceeds awarded marks, edit the affected allocation before saving or publishing.',
    'video' => 'cbt-exam-marks.mp4',
    'video_label' => 'Illustrated walkthrough — Examination management, scheduling and assignment',
    'extra_videos' => 
    array (
      0 => 
      array (
        'file' => 'cbt-rescheduling.mp4',
        'label' => 'Reschedule published examinations',
      ),
    ),
  ),
  'password' => 
  array (
    'title' => 'Account security',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'For a personal change, open Change password and enter the current password and a new password of at least 12 characters.',
      1 => 'For an administrative reset, open the target account Reset password action and confirm with your own administrator login password (not the account holder’s password). Your own password remains unchanged.',
      2 => 'Copy the generated credential securely before leaving the page.',
      3 => 'Ask the account holder to change the temporary password at next login.',
    ),
    'notes' => 'Administrative resets invalidate previous credentials. Shared accounts may require global recovery.',
    'example' => '',
    'troubleshooting' => 'Use the global account recovery path if an organisation reset is blocked for a shared account.',
    'video' => 'password.mp4',
    'video_label' => 'Illustrated walkthrough — Account security',
  ),
  'workspace' => 
  array (
    'title' => 'Workspace selection',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Sign in with your account.',
      1 => 'If you have multiple eligible workspaces, select the platform or organisation card you need.',
      2 => 'Use the profile menu to switch workspaces when available.',
      3 => 'Sign out when using a shared computer.',
    ),
    'notes' => 'A single eligible workspace can open automatically. Inactive memberships and missing permissions may prevent access.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'workspace.mp4',
    'video_label' => 'Illustrated walkthrough — Workspace selection',
  ),
  'dashboard' => 
  array (
    'title' => 'Organisation dashboard',
    'scope' => 'Client Admin',
    'steps' => 
    array (
      0 => 'Sign in and choose your organisation workspace if prompted.',
      1 => 'Review your organisation statistics and available features.',
      2 => 'Use Academic Structure to configure institutional records if needed.',
      3 => 'Open Candidates, Question Bank or Examinations from the CBT section if subscribed.',
    ),
    'notes' => 'A subscription feature and the appropriate permission are both needed.',
    'example' => '',
    'troubleshooting' => 'Missing CBT menu: ask the owner to check subscription and role permissions.',
    'video' => 'client-dashboard.mp4',
    'video_label' => 'Illustrated walkthrough — Organisation dashboard',
  ),
  'users' => 
  array (
    'title' => 'Organisation users',
    'scope' => 'Client Admin',
    'steps' => 
    array (
      0 => 'Open Users in your organisation workspace.',
      1 => 'Create a staff membership and assign an appropriate organisation role.',
      2 => 'Review the user list and use Edit to manage membership status and role assignment.',
      3 => 'If authorised, reset the password and securely give the temporary credential to the account holder.',
    ),
    'notes' => 'Suspending a membership does not suspend the global account. Shared accounts may require global recovery.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'client-users.mp4',
    'video_label' => 'Illustrated walkthrough — Organisation users',
  ),
  'roles' => 
  array (
    'title' => 'Organisation roles',
    'scope' => 'Client Admin',
    'steps' => 
    array (
      0 => 'Open Roles and create an organisation role.',
      1 => 'Choose only the implemented permissions needed by staff from subscribed features.',
      2 => 'Save and assign the role in Users.',
      3 => 'Test with a staff account and adjust privileges if needed.',
    ),
    'notes' => 'An organisation role cannot grant an unsubscribed feature or bypass owner-only restrictions.',
    'example' => 'A question author may need view and create but not purge.',
    'troubleshooting' => '',
    'video' => 'client-roles.mp4',
    'video_label' => 'Illustrated walkthrough — Organisation roles',
  ),
  'activity-logs' => 
  array (
    'title' => 'Platform activity logs',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Activity logs.',
      1 => 'Use available filters to locate an actor, module or action.',
      2 => 'Open a record to inspect its scope and changes.',
      3 => 'Export records if your permission allows it.',
    ),
    'notes' => 'Support actions may appear in both platform and organisation logs. Logs should not contain passwords.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'platform-activity-logs.mp4',
    'video_label' => 'Illustrated walkthrough — Platform activity logs',
  ),
  'activity' => 
  array (
    'title' => 'Organisation activity logs',
    'scope' => 'Client Admin',
    'steps' => 
    array (
      0 => 'Open Activity logs in your organisation.',
      1 => 'Find the relevant event using available filters.',
      2 => 'Open its details to inspect actor, action and changes.',
      3 => 'Use the record to investigate an unexpected update.',
    ),
    'notes' => 'Organisation logs are tenant-scoped; platform support actions identify the actual administrator.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'client-activity.mp4',
    'video_label' => 'Illustrated walkthrough — Organisation activity logs',
  ),
  'settings' => 
  array (
    'title' => 'Organisation settings',
    'scope' => 'Client Admin',
    'steps' => 
    array (
      0 => 'Open Settings from the organisation sidebar.',
      1 => 'Review organisation information and available settings.',
      2 => 'Update permitted values and save.',
      3 => 'Verify changes in the organisation workspace.',
    ),
    'notes' => 'Settings apply only to the current organisation.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'client-settings.mp4',
    'video_label' => 'Illustrated walkthrough — Organisation settings',
  ),
  'candidates' => 
  array (
    'title' => 'Global candidate directory',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Candidates in the platform oversight section.',
      1 => 'Review the candidate directory and narrow it to the relevant organisation.',
      2 => 'Select the organisation operational workspace to register, edit or import candidates.',
      3 => 'Return to the global directory to inspect another organisation.',
    ),
    'notes' => 'Global oversight is read-only. Candidate capacity and permissions apply in the selected organisation.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'global-candidates.mp4',
    'video_label' => 'Illustrated walkthrough — Global candidate directory',
  ),
  'questions' => 
  array (
    'title' => 'Global question directory',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Question bank in the platform sidebar.',
      1 => 'Review grouped organisation question counts.',
      2 => 'Choose the organisation to open its operational repository.',
      3 => 'Use its subject, topic or bank directory to manage questions.',
    ),
    'notes' => 'Global oversight is read-only; operational drill-down requires entitlement.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'global-questions.mp4',
    'video_label' => 'Illustrated walkthrough — Global question directory',
  ),
  'exams' => 
  array (
    'title' => 'Global examination directory',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Examinations in the platform sidebar.',
      1 => 'Review examination records and filter by organisation where available.',
      2 => 'Select the organisation to manage its exams.',
      3 => 'Check the organisation name before creating or publishing an examination.',
    ),
    'notes' => 'Global oversight is read-only; scheduled examination entitlement applies to operations.',
    'example' => '',
    'troubleshooting' => '',
    'video' => 'global-exams.mp4',
    'video_label' => 'Illustrated walkthrough — Global examination directory',
  ),
  'cbt.practice' => 
  array (
    'title' => 'Practice tests',
    'scope' => 'Shared administration',
    'steps' => 
    array (
      0 => 'Enable Practice Tests in the organisation subscription and grant management permissions.',
      1 => 'Set a question bank and its questions to practice or both access modes; check inherited subject and topic restrictions.',
      2 => 'Create a draft. Choose learning mode for immediate feedback or mock mode for feedback after submission. Set duration and attempts; zero means untimed or unlimited respectively.',
      3 => 'Select a bank, optional topic and difficulty. Read the live eligible count and exclusion summary before choosing the quantity and marks. Select an optional curriculum mapping if appropriate.',
      4 => 'Select an audience and optional availability dates. Save and review the candidate count.',
      5 => 'Publish to freeze eligible question versions. Disable to suspend access, or duplicate to revise published content.',
      6 => 'Open Results & Reports to view recorded attempts and configure result visibility. Published assessments can retain or change result release settings without changing questions or marks.',
    ),
    'notes' => 'Candidate attempts and scoring are future work. Short answer and essay questions are excluded. Audiences are snapshots, not live groups.',
    'example' => 'Five Mathematics questions, learning mode, untimed, unlimited attempts.',
    'troubleshooting' => 'Use the live pool availability report before publishing. It lists filter exclusions, inactive or disabled records, access restrictions, missing versions and unsupported question types. In the Question Bank select questions on the current page, choose Change access mode, select Practice only or Examination and practice, then Apply selected. Check parent access separately.',
    'video' => 'practice-pool-availability.mp4',
    'video_label' => 'Illustrated walkthrough — Practice pool availability',
  ),
  'practice' => 
  array (
    'title' => 'Global practice directory',
    'scope' => 'Super Admin',
    'steps' => 
    array (
      0 => 'Open Practice tests in oversight.',
      1 => 'Filter by organisation or search title.',
      2 => 'Select an entitled organisation to manage its tests.',
    ),
    'notes' => 'Global directory is read-only.',
    'example' => 'Select a demo academy.',
    'troubleshooting' => 'Check oversight permissions and subscription entitlement.',
    'video' => 'practice-tests.mp4',
    'video_label' => 'Illustrated walkthrough — Practice tests',
  ),
  'cbt.results' => 
  array (
    'title' => 'Assessment results and release controls',
    'scope' => 'Client Admin and organisation-specific Super Admin',
    'steps' => 
    array (
      0 => 'Open CBT → Results & Reports and select Examination results or Practice test results.',
      1 => 'Filter by assessment, candidate name or number, and status. Review scores, percentage and correct-answer counts separately.',
      2 => 'Choose one assessment to change automatic release, breakdown or question review settings. Save a reason for any change.',
      3 => 'Select eligible graded attempts and release or withdraw them, or open an individual attempt.',
      4 => 'Use Export filtered CSV when the Advanced Results feature and export permission are available.',
      5 => 'Open a submitted attempt and choose View marked script, Candidate response sheet or Printable result summary. Use Print / Save as PDF. Upload the institution logo under Organisation → Document branding. Enable answer review in the assessment result policy when disclosure is appropriate.',
      6 => 'Switch marked script, candidate response sheet and result summary directly in the document viewer. Only the marked script includes grading criteria and marks.',
    ),
    'notes' => 'Enabling immediate release releases existing graded results; disabling it withdraws them. Neither operation changes scores. Previously viewed results cannot be recalled. Practice attempts are supported.',
    'example' => 'Five questions worth two marks each: four correct gives 8/10, 80% and 4/5 correct.',
    'troubleshooting' => 'If results are missing, clear filters and check that candidates have submitted. If grading is pending, wait for authorised manual grading. If the release controls are missing, ask your role administrator to grant cbt.core.results_release.',
    'video' => 'assessment-results.mp4',
    'video_label' => 'Illustrated results and release walkthrough',
    'extra_videos' => 
    array (
      0 => 
      array (
        'file' => 'answer-review-and-branding.mp4',
        'label' => 'Illustrated answer review and branded scripts',
      ),
      1 => 
      array (
        'file' => 'report-refinements.mp4',
        'label' => 'Illustrated grading, Excel export and script formats',
      ),
    ),
  ),
  'branding' => 
  array (
    'title' => 'Institution document branding',
    'scope' => 'Client Admin and organisation-specific Super Admin',
    'steps' => 
    array (
      0 => 'Open Organisation → Document branding, or the branding link in Results & Reports.',
      1 => 'Choose a PNG, JPEG or WebP logo up to 2 MB and 2000 × 2000 pixels.',
      2 => 'Upload and save, then inspect the document header preview.',
      3 => 'Open a submitted result and print a script or summary. Replace or remove the logo whenever required.',
    ),
    'notes' => 'Documents use current branding. Previously printed or downloaded copies do not change.',
    'troubleshooting' => 'If the logo is missing, check the file format, size and organisation settings permission.',
    'video' => 'answer-review-and-branding.mp4',
    'video_label' => 'Illustrated answer review and document branding',
  ),
  'cbt.monitoring' => 
  array (
    'title' => 'Live examination monitoring',
    'scope' => 'Client Admin and organisation-specific Super Admin',
    'steps' => 
    array (
      0 => 'Open CBT → Live Monitoring. Select a scheduled examination and Apply filters.',
      1 => 'Review attendance and per-attempt progress. Auto-refresh pauses while intervention details are open.',
      2 => 'Fullscreen is mandatory for examinations and practice. Configure optional browser activity recording; notify candidates first.',
      3 => 'Open Intervene to record an incident, send a warning, grant extra time or force submission, depending on your role. Enter a reason and confirm.',
      4 => 'Extra time is limited to 1–30 minutes per intervention and cannot exceed the schedule closing time.',
      5 => 'Filter by candidate to review the activity timeline; export attendance or activity CSV using the export permission.',
    ),
    'notes' => 'Browser signals are not proof of malpractice. Question navigation uses AJAX and stays fullscreen. Candidates restore fullscreen if they exit or reopen an attempt; it is not a secure browser. Force submission uses server-saved responses only.',
    'troubleshooting' => 'Missing menu: activate Exam Monitoring and Scheduled Exams, then check your role. No recent contact: check connectivity. If extra time exceeds the window, ask an authorised scheduler to reschedule before the attempt expires.',
    'video' => 'live-monitoring.mp4',
    'video_label' => 'Illustrated live monitoring walkthrough',
  ),
  'cbt.results.grading' => 
  array (
    'title' => 'Manual grading',
    'scope' => 'Client Admin and organisation-specific Super Admin',
    'steps' => 
    array (
      0 => 'Open Results & Reports → Examination results → Manual grading queue.',
      1 => 'Open Grade script for a submitted attempt. Compare each frozen response to the available marking guidance. Hybrid questions show a rule-based suggestion. If AI-assisted grading is entitled and configured, an authorised examiner can request an external suggestion after confirming permission to share the response.',
      2 => 'Inspect matched and unmatched weighted answer points. Accept suggested marks fills the mark field only; review it, provide a reason and save to award marks.',
      3 => 'Review any suggested score and enter the final marks yourself from zero to the question maximum. Leave ungraded answers blank to skip. Save the current page before navigating.',
      4 => 'Enter a reason and save. Once all subjective responses have marks, the final result is recalculated.',
      5 => 'To correct existing marks, use a role with regrading permission. Corrected final results must be released again.',
    ),
    'notes' => 'Objective marks and candidate responses are not changed. Blank subjective responses already score zero. Grader feedback follows answer-review visibility.',
    'troubleshooting' => 'Missing Grade script: check scheduled examination entitlement and manual-grade permission. Stale mark: reopen the script to retrieve current grades before retrying.',
    'video' => 'flexible-grading.mp4',
    'video_label' => 'Illustrated flexible grading walkthrough',
    'extra_videos' => 
    array (
      0 => 
      array (
        'file' => 'report-refinements.mp4',
        'label' => 'Illustrated grading, Excel export and script formats',
      ),
    ),
  ),
  'cbt.results.analytics' => 
  array (
    'title' => 'Advanced result analytics',
    'scope' => 'Client Admin and organisation-specific Super Admin',
    'steps' => 
    array (
      0 => 'Open examination or practice results and select Advanced analytics.',
      1 => 'Choose an assessment and generate analytics.',
      2 => 'Review graded attempt counts, unique candidates, mean score, pass rate and distribution.',
      3 => 'Review question version performance and exposures. Retakes count separately.',
      4 => 'Expand or collapse score distribution and question performance. Question types, grading methods and mathematical expressions are displayed.',
      5 => 'Choose Export analytics CSV or Download Excel (.xlsx). Excel includes three worksheets and supported institution branding; export permission is required.',
    ),
    'notes' => 'Pending and active attempts are excluded; item credit is normalised by the allocated marks and may be negative.',
    'troubleshooting' => 'Missing analytics: enable Advanced Results and grant generate permission. Empty report: select an assessment with fully graded attempts. Excel export needs PhpSpreadsheet. If the report exceeds 10,000 question versions, use CSV. CSV exports contain a UTF-8 BOM for Excel compatibility.',
    'video' => 'manual-grading.mp4',
    'video_label' => 'Illustrated grading and analytics walkthrough',
    'extra_videos' => 
    array (
      0 => 
      array (
        'file' => 'report-refinements.mp4',
        'label' => 'Illustrated grading, Excel export and script formats',
      ),
    ),
  ),
  'cbt.centres.operations' => [
    'title'=>'Examination centre operational dashboard',
    'scope'=>'Authorised organisation examination administrators and Super Admin',
    'steps'=>['Choose Current schedules or All schedules and find the examination.','Open a schedule to inspect readiness, candidate allocations and invigilator coverage.','Expand the hall breakdown and use the management buttons to investigate warnings.','Review latest attempt, attendance and incident statistics where authorised. Refresh to retrieve a new snapshot.'],
    'notes'=>'This read-only dashboard does not approve, block or start examinations. Physical venues are optional. Staff coverage counts active staff with duty access; a duty is not proof of physical presence. Historical readiness reflects current records, not a preserved historical snapshot.','troubleshooting'=>'Check examination centre permissions and feature access. Attendance and incidents require their separate management permissions.','video'=>null,
  ],
  'cbt.centres' => 
  array (
    'title' => 'Examination centre management',
    'scope' => 'Client Admin and organisation-specific Super Admin',
    'steps' => 
    array (
      0 => 'Centres & halls: use Add centre, Add hall, Edit centre or Deactivate centre. No schedule selection is needed.',
      1 => 'Schedule planning: select an upcoming schedule and choose Open schedule. Reserve a hall / create batch, specifying the seat limit.',
      2 => 'Candidate allocations: choose individual candidates or Select page for bulk allocation. Explicitly choose a destination batch or Unallocate selected candidates.',
      3 => 'Invigilator duties: assign active staff to a reserved hall or the entire schedule. Grant duty_view separately.',
      4 => 'Use All schedules for historical review. Started schedules cannot be replanned. Duties can still be revoked.',
    ),
    'notes' => 'Centres are optional. Reservations are logistical and cover the entire schedule window. They do not change examination access or duration.',
    'troubleshooting' => 'If no editable schedule is listed, create an upcoming schedule without attempts. If capacity is exceeded, select fewer candidates or another hall. Remove unused reservations and duties before rescheduling.',
    'video' => 'centre-planning.mp4',
    'video_label' => 'Stage 4.9.1 illustrated walkthrough (previous layout; use the updated written steps)',
  ),
  'cbt.duties' => 
  array (
    'title' => 'My invigilation duties',
    'scope' => 'Assigned staff only',
    'steps' => 
    array (
      0 => 'Open My invigilation duties and select View roster.',
      1 => 'If Live Monitoring is subscribed, status updates automatically every 15 seconds.',
      2 => 'Open Intervene beside an active candidate if your role permits it. Select an action, enter a reason and confirm.',
      3 => 'Extra time is limited to 1–30 minutes per request and cannot exceed the schedule close. Force submission uses server-saved answers.',
      4 => 'Select Manage attendance on the assigned roster. Choose a status, select eligible candidates, enter a reason and save. Attendance is independent of Live Monitoring.',
      5 => 'Print or download the full authorised attendance roster if your role permits exports. Corrections require separate permission.',
    ),
    'notes' => 'Only assigned schedules or halls are accessible. No marks or answer content is shown. Connection and fullscreen indicators are not proof of malpractice. Without Live Monitoring, examination attempt controls are read-only; attendance is available separately with attendance permissions.',
    'troubleshooting' => 'Check the exact examination and schedule, staff duty, feature subscription and role permissions. If updates fail, refresh manually. Revoked duties stop access.',
    'video' => 'centre-planning.mp4',
    'video_label' => 'Earlier illustrated roster walkthrough (live controls not shown)',
  ),
  'cbt.duties.attendance' => [
    'title'=>'Examination attendance','scope'=>'Assigned staff only',
    'steps'=>['Choose an attendance status, select eligible candidates, enter a reason and save.','Use the search and status filters to locate candidates.','Print or download CSV if attendance export is permitted.'],
    'notes'=>'Present opens 60 minutes before the exam; absent opens when the examination starts. After closing, corrections need separate permission. Attendance does not change attempt status or access.','troubleshooting'=>'Check your attendance permissions, assigned duty and scheduled window. Refresh if a record has changed.','video'=>null,
  ],
  'cbt.centres.attendance' => [
    'title'=>'Examination attendance','scope'=>'Authorised schedule administrators',
    'steps'=>['Review the entire schedule roster.','Filter by name, number or attendance status.','Record or correct attendance with a reason if your permissions allow it.','Use Print or Download CSV for the full schedule report.'],
    'notes'=>'Attendance is independent of Live Monitoring. All changes are audited and records are protected from reallocation.','troubleshooting'=>'Check Examination centres entitlement and attendance permissions.','video'=>null,
  ],
  'cbt.duties.incidents'=>['title'=>'Examination incidents and reports','scope'=>'Assigned invigilators','steps'=>['Open Incidents & reports from your duty roster.','During an active examination, report an incident using a candidate number or assigned hall.','Review existing records and export the authorised report if permitted.'],'notes'=>'Record observable facts. Incidents do not change exam access, marks or attendance. Intervention events are read-only.','troubleshooting'=>'Check incident permissions and assigned duty. Recording begins at examination opening.','video'=>null],
  'cbt.centres.incidents'=>['title'=>'Examination incidents and reports','scope'=>'Authorised schedule administrators','steps'=>['Choose a schedule and open Incidents & reports.','Record candidate, hall or schedule incidents.','Open incident details to change review status and document the reason.','Print or download the authorised report.'],'notes'=>'Attendance requires its own export permission. Reviews are audited; earlier monitoring actions are not duplicated.','troubleshooting'=>'Check incident management and review permissions.','video'=>null],
);
