<?php
return json_decode(<<<'JSON'
{
  "candidate": {
    "title": "Student portal, CBT and scheduled examinations",
    "scope": "Candidate workspace",
    "steps": [
      "Open Student sign in at /login/student, or use the link supplied by your school. Enter your email address or student login ID in the same field. No institution code is needed. Enter your own password. Ask your school for a temporary password if you have no email.",
      "Choose your institution workspace, then open CBT & Examinations. E-learning is a separate module and course delivery is not available yet.",
      "Open an assigned examination and read the schedule and instructions. Click Start, then confirm Enter fullscreen. Cancel before confirmation to avoid consuming an attempt. Your timer starts when the server creates your attempt.",
      "Select or type an answer. Wait for Answer saved before leaving a question. Use Previous, Next or the question navigator when permitted. Navigation waits for pending saves and loads the next question without refreshing the page. If a request fails, use Retry; do not start another attempt.",
      "Flag questions for review when navigation allows. If the internet disconnects, reconnect and resume the same attempt. The deadline does not pause.",
      "Submit the examination after checking your answers. Saved answers are finalized at expiry; your institution controls whether graded results are displayed immediately or withheld.",
      "Open a published practice test. Learning practice allows Check answer after selecting or typing a response; checking locks that response. Mock practice withholds feedback until submission and authorised review. Untimed practice may still have a closing deadline.",
      "Open My results in CBT to view every attempt, released score, percentage and correct-answer counts where enabled.",
      "Both practice and scheduled examinations require fullscreen. Normal question navigation stays in the same fullscreen document. Use Enter fullscreen again only if you exit fullscreen, reopen the assessment, or the browser exits fullscreen independently. Warnings arrive with heartbeat updates. Your deadline continues while fullscreen is unavailable."
    ],
    "notes": "Do not share passwords, open multiple exam tabs, or rely on the browser timer to extend your deadline. Your institution controls access and scheduling.",
    "example": "General Mathematics Test: open its details, start during your assigned window, wait for automatic saving and submit.",
    "troubleshooting": "If the examination window is closed, the displayed closing time has passed. Ask your institution to reschedule it. Upcoming examinations show their opening time. If attempts are exhausted, contact your institution; rescheduling does not reset attempts. If an answer changed in another tab, use Reload saved question and confirm discarding unconfirmed local edits. If your session expired, sign in again and resume. Only server-confirmed saved answers are retained. If you cannot sign in, ask your school to confirm your student login ID or reset your password.",
    "video": "candidate-examination.mp4",
    "video_label": "Illustrated candidate examination walkthrough",
    "extra_videos": [
      {
        "file": "student-portal-sign-in.mp4",
        "label": "Student portal and student login ID sign-in"
      },
      {
        "file": "practice-attempts.mp4",
        "label": "Taking a learning or mock practice test"
      },
      {
        "file": "live-monitoring.mp4",
        "label": "Monitoring, fullscreen and invigilator warnings"
      },
      {"file":"fullscreen-entry.mp4","label":"Entering fullscreen before an assessment"},
      {"file":"ajax-assessment-navigation.mp4","label":"Single-page fullscreen navigation and recovery"}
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
  },
  "candidate.results": {
    "title": "My assessment results",
    "scope": "Student portal",
    "steps": [
      "Open My results from CBT or the student navigation.",
      "Choose Examinations or Practice tests. Each attempt is listed separately.",
      "View the released score, percentage and correct-answer count if enabled by your institution.",
      "If the result is not yet available, read the message and check again after grading or authorised release.",
      "Open View result to see the original questions and your selected or typed responses when your institution permits submitted-response review. Correct answers and grader feedback require separate authorisation; scheduled examinations also require all windows to close and active attempts to finish. Back to attempt history returns to the list of attempts."
    ],
    "notes": "Question and answer review is separate from score release. Only your own results are accessible.",
    "example": "A score of 8/10 with 4/5 correct answers is 80%. Weighted marks can differ from the correct-answer ratio.",
    "troubleshooting": "Ask your institution if results remain withheld after grading. Choose Practice tests to see submitted practice attempts.",
    "video": "assessment-results.mp4",
    "video_label": "Illustrated assessment results walkthrough",
    "extra_videos": [
      {
        "file": "answer-review-and-branding.mp4",
        "label": "Illustrated answer review and branded scripts"
      }
    ]
  }
}
JSON, true, 512, JSON_THROW_ON_ERROR);
