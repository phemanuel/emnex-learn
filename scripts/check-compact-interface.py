"""Chromium DOM fixture checks (no Laravel/database). Optional: pip install playwright; Chromium must be installed."""
from pathlib import Path
import os, shutil, sys
from playwright.sync_api import sync_playwright
ROOT=Path(__file__).resolve().parents[1]
CSS=(ROOT/'public/css/eduvelis-compact.css').read_text()
JS=(ROOT/'public/js/eduvelis-compact.js').read_text()
base=''.join((ROOT/'public/css'/f).read_text() for f in ['eduvelis-admin.css','eduvelis-exams.css','eduvelis-candidate.css','eduvelis-review.css'] if (ROOT/'public/css'/f).exists())
fixture='''<main class="ev-content"><h1>Mixed Question Grading Test</h1><div class="ex-card"><h2>Review and instructions</h2><p>Review examination instructions.</p></div><div class="ex-card" id="exam-sections"><h2>Sections and question selection</h2><p>Click a section card to view its questions and editing controls.</p><div class="ev-compact-actions" hidden><button type="button" class="ex-outline" data-ev-expand="#exam-sections .ev-exam-section">Expand all sections</button><button type="button" class="ex-outline" data-ev-collapse="#exam-sections .ev-exam-section">Collapse all sections</button></div><details class="ev-compact-native"><summary>Add section</summary><form><label>Section title <input required></label></form></details><details class="ev-exam-section ex-section-target" id="manual-section-1"><summary><span class="ev-section-title">A — Objective Questions</span><span class="ev-section-meta">3 questions · 3 manual · 0 random · 6 marks</span></summary><div class="ev-section-body"><a href="#manual-question-browser">Browse &amp; add more questions</a><h4>Selected manual questions</h4><form id="marks-form"><label>Marks <input name="marks" value="2" required></label><button type="submit">Save marks</button></form></div></details><details class="ev-exam-section ex-section-target" id="manual-section-2"><summary><span class="ev-section-title">B — Theory Questions</span><span class="ev-section-meta">2 questions · 2 manual · 0 random · 10 marks</span></summary><div class="ev-section-body"><h4>Selected manual questions</h4><p>Short answer · 5 marks</p><p>Essay · 5 marks</p></div></details></div><div class="ex-card" id="manual-question-browser"><h2>Question Bank — manual selection</h2><p>The question browser is closed.</p></div><div class="ex-card" id="exam-schedules"><h2>Schedules and assignments</h2><form><input required name="date"><button type="submit">Save</button></form></div><div class="ex-card"><h2>Publication and lifecycle</h2><button>Publish examination</button></div><div class="ex-card"><h2>Recorded attempts</h2><table><tr><th>Candidate</th><td>David Bello</td></tr></table></div><div id="monitor-data"><div class="ex-card"><h2>Activity timeline — current candidate page</h2><p>Active record</p></div></div></main>'''
def html(body,errors=False,script=True):
 return '<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="ev-compact-errors" content="'+str(int(errors))+'"><style>body{margin:0;background:#f8fafc;font-family:Arial;color:#0f172a}'+base+CSS+'</style></head><body>'+body+('<script>'+JS+'</script>' if script else '')+'</body></html>'
with sync_playwright() as pw:
 browser=pw.chromium.launch(executable_path=os.getenv('CHROMIUM_PATH') or shutil.which('chromium'),args=['--no-sandbox'])
 page=browser.new_page(viewport={'width':1200,'height':850});errors=[];page.on('pageerror',lambda e:errors.append(str(e)))
 page.set_content(html(fixture));page.wait_for_function("document.querySelector('.ev-panel-disclosure')")
 assert page.locator('#manual-section-1').evaluate('(e)=>!e.open')
 assert page.locator('#manual-section-1 summary').is_visible()
 assert not page.locator('#marks-form').is_visible()
 assert page.locator('text=Recorded attempts').is_visible()
 assert page.locator('#monitor-data details').count()==0
 assert page.locator('.ev-compact-actions').is_visible()
 if '--frames' in sys.argv:page.screenshot(path='/tmp/ev481-closed.png')
 page.locator('#manual-section-1 summary').click();assert page.locator('#marks-form').is_visible()
 page.locator('#marks-form input').fill('4');page.locator('#manual-section-1 summary').click();assert not page.locator('#marks-form').is_visible()
 assert page.locator('#marks-form').evaluate('(e)=>new FormData(e).get("marks")')=='4'
 page.get_by_text('Expand all sections',exact=True).click();assert page.locator('.ev-exam-section[open]').count()==2
 if '--frames' in sys.argv:page.screenshot(path='/tmp/ev481-open.png')
 page.get_by_text('Collapse all sections',exact=True).click();assert page.locator('.ev-exam-section[open]').count()==0
 page.locator('#marks-form input').evaluate('(e)=>{e.value="";e.form.reportValidity()}');assert page.locator('#manual-section-1').evaluate('(e)=>e.open')
 page.locator('#manual-section-2 summary').focus();page.keyboard.press('Enter');assert page.locator('#manual-section-2').evaluate('(e)=>e.open')
 page.evaluate("location.hash='exam-schedules'");page.wait_for_function("document.querySelector('#exam-schedules details').open")
 page.set_viewport_size({'width':390,'height':844});assert page.evaluate('document.documentElement.scrollWidth <= innerWidth+1');assert page.locator('#manual-section-1 summary').is_visible()
 page.set_content(html(fixture,errors=True));assert page.locator('#exam-schedules details').evaluate('(e)=>e.open')
 page.set_content(html(fixture,script=False));assert page.locator('.ev-panel-disclosure').count()==0;assert not page.locator('.ev-compact-actions').is_visible();page.locator('#manual-section-2 summary').click();assert page.locator('#manual-section-2').evaluate('(e)=>e.open')
 page.set_content(html('<main class="cp-main"><div id="cp-timer">Timer</div><div class="cp-card" id="cp-monitor-content"><h2>Previous attempts</h2><form id="cp-answer"><button>Next</button></form></div></main>'));assert page.locator('.ev-panel-disclosure').count()==0;assert page.locator('#cp-answer').is_visible()
 page.set_content(html('<main class="cp-main"><div class="cp-card" id="cp-math"><div class="ev-compact-actions" hidden><button type="button" data-ev-expand="#cp-math .ev-review-disclosure">Expand all questions</button></div><details class="ev-review-disclosure" data-review-state="correct"><summary>Question 1</summary><p>Answer</p></details><details class="ev-review-disclosure" data-review-state="incorrect" hidden><summary>Question 2</summary><p>Answer</p></details></div></main>'));page.get_by_text('Expand all questions').click();assert page.locator('.ev-review-disclosure[open]').count()==2;assert not page.locator('[data-review-state=incorrect]').is_visible()
 assert not errors,errors
 print('PASS: section summaries, expand/collapse, retained form values, keyboard, validation, deep links, mobile width, no-JS fallback, student review and active assessment/monitoring exclusions.')
 browser.close()
