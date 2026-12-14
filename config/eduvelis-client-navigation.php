<?php
// Register actual route names here when delivering new modules. Never link to a planned page.
return [
 ['group'=>'Workspace','label'=>'Dashboard','icon'=>'dashboard','route'=>'admin.dashboard','permission'=>'admin.dashboard','feature'=>null],
 ['group'=>'Organisation','label'=>'Users','icon'=>'users','route'=>'admin.users.index','permission'=>'tenant.users.view','feature'=>null],
 ['group'=>'Organisation','label'=>'Roles & permissions','icon'=>'users','route'=>'admin.roles.index','permission'=>'tenant.roles.view','feature'=>null],
 ['group'=>'Organisation','label'=>'Activity logs','icon'=>'clock','route'=>'admin.activity.index','permission'=>'tenant.activity.view','feature'=>null],
 ['group'=>'Organisation','label'=>'Settings','icon'=>'settings','route'=>'admin.settings.edit','permission'=>'tenant.settings.edit','feature'=>null],
 ['group'=>'Organisation','label'=>'Academic structure','icon'=>'layers','route'=>'admin.academic.index','permission'=>'tenant.academic.view','feature'=>null],
 ['group'=>'CBT','label'=>'Candidates','icon'=>'users','route'=>'admin.cbt.candidates.index','permission'=>'cbt.candidates.view','feature'=>'cbt.candidates'],
 ['group'=>'CBT','label'=>'Question bank','icon'=>'exam','route'=>'admin.cbt.questions.index','permission'=>'cbt.question_bank.view','feature'=>'cbt.question_bank'],
 ['group'=>'CBT','label'=>'Subjects & banks','icon'=>'layers','route'=>'admin.cbt.questions.taxonomy','permission'=>'cbt.question_bank.view','feature'=>'cbt.question_bank'],
 ['group'=>'CBT','label'=>'Practice tests','icon'=>'exam','route'=>'admin.cbt.practice.index','permission'=>'cbt.practice_tests.view','feature'=>'cbt.practice_tests'],
 ['group'=>'CBT','label'=>'Examinations','icon'=>'exam','route'=>'admin.cbt.exams.index','permission'=>'cbt.scheduled_exams.view','feature'=>'cbt.scheduled_exams'],
 ['group'=>'CBT','label'=>'Results & reports','icon'=>'exam','route'=>'admin.cbt.results.home','permission'=>'cbt.core.results_view','feature'=>'cbt.core'],
 ['group'=>'Organisation','label'=>'Document branding','icon'=>'settings','route'=>'admin.branding.edit','permission'=>'tenant.settings.edit','feature'=>null],
 ['group'=>'CBT','label'=>'Live Monitoring','icon'=>'exam','route'=>'admin.cbt.monitoring.index','permission'=>'cbt.exam_monitoring.monitor','feature'=>'cbt.exam_monitoring'],
 ['group'=>'CBT','label'=>'Examination centres','icon'=>'exam','route'=>'admin.cbt.centres.index','permission'=>'cbt.exam_centres.view','feature'=>'cbt.exam_centres'],
 ['group'=>'CBT','label'=>'My invigilation duties','icon'=>'exam','route'=>'admin.cbt.duties.index','permission'=>'cbt.exam_centres.duty_view','feature'=>'cbt.exam_centres'],
];
