<?php
return json_decode(<<<'JSON'
{
  "candidate": {
    "title": "Student portal, CBT and scheduled examinations",
    "scope": "Candidate workspace",
    "steps": [
      "Open Student sign in at /login/student, or use the link supplied by your school. Enter your email address or student login ID in the same field. No institution code is needed. Enter your own password. Ask your school for a temporary password if you have no email.",
      "Choose your institution workspace, then open CBT & Examinations. E-learning is a separate module and course delivery is not available yet.",
      "Open an assigned examination and read the schedule and instructions. Start only when ready: your timer begins immediately.",
      "Select or type an answer. Wait for Answer saved before leaving a question. Use Save & next and the navigator when permitted.",
      "Flag questions for review when navigation allows. If the internet disconnects, reconnect and resume the same attempt. The deadline does not pause.",
      "Submit the examination after checking your answers. Saved answers are finalized at expiry; results remain withheld until an authorised release.",
      "Practice test assignments can be viewed now; starting practice attempts is planned for the next stage."
    ],
    "notes": "Do not share passwords, open multiple exam tabs, or rely on the browser timer to extend your deadline. Your institution controls access and scheduling.",
    "example": "General Mathematics Test: open its details, start during your assigned window, save each answer and submit.",
    "troubleshooting": "If the examination window is closed, the displayed closing time has passed. Ask your institution to reschedule it. Upcoming examinations show their opening time. If attempts are exhausted, contact your institution; rescheduling does not reset attempts. If an answer changed in another tab, reload. Only server-confirmed saved answers are retained. If you cannot sign in, ask your school to confirm your student login ID or reset your password.",
    "video": "candidate-examination.mp4",
    "video_label": "Illustrated candidate examination walkthrough",
    "extra_videos": [
      {
        "file": "student-portal-sign-in.mp4",
        "label": "Student portal and student login ID sign-in"
      }
    ]
  },
  "candidate.learning": {
    "title": "E-learning workspace",
    "scope": "Student portal",
    "steps": [
      "Open E-learning from the student home.",
      "Course delivery is not available yet. Return to CBT or contact your institution for further information."
    ],
    "notes": "No lessons or enrolments are delivered in this release.",
    "video": null
  }
}
JSON, true, 512, JSON_THROW_ON_ERROR);
