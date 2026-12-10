<?php
return json_decode(<<<'JSON'
{
  "candidate": {
    "title": "Candidate portal and scheduled examinations",
    "scope": "Candidate workspace",
    "steps": [
      "Sign in with the email and password provided by your institution; change any temporary password when prompted.",
      "Choose the candidate workspace for the correct organisation.",
      "Open an assigned examination and read the schedule and instructions. Start only when ready: your timer begins immediately.",
      "Select or type an answer. Wait for Answer saved before leaving a question. Use Save & next and the navigator when permitted.",
      "Flag questions for review when navigation allows. If the internet disconnects, reconnect and resume the same attempt. The deadline does not pause.",
      "Submit the examination after checking your answers. Saved answers are finalized at expiry; results remain withheld until an authorised release.",
      "Practice test assignments can be viewed now; starting practice attempts is planned for the next stage."
    ],
    "notes": "Do not share passwords, open multiple exam tabs, or rely on the browser timer to extend your deadline. Your institution controls access and scheduling.",
    "example": "General Mathematics Test: open its details, start during your assigned window, save each answer and submit.",
    "troubleshooting": "If the examination is unavailable, check your assigned schedule and contact your institution. If an answer changed in another tab, reload. Only server-confirmed saved answers are retained.",
    "video": "candidate-examination.mp4",
    "video_label": "Illustrated candidate examination walkthrough"
  }
}
JSON, true, 512, JSON_THROW_ON_ERROR);
