"""Optional real Chromium UI checks with mocked HTTP; no live institutional data.
Requires Python playwright and Chromium; CHROMIUM_PATH may override browser binary.
Run after the installer: python scripts/check-interface-dialogs-browser.py
"""
import os, shutil, re
from pathlib import Path
from playwright.sync_api import sync_playwright
root=Path(__file__).resolve().parents[1]
read=lambda p:(root/p).read_text(encoding='utf-8')
js=read('public/js/eduvelis-dialog.js')
css=read('public/css/eduvelis-dialog.css')+read('public/css/eduvelis-contrast.css')
view=read('resources/views/client-admin/cbt/results/grading.blade.php')
grade=re.search(r'<script>(document\.getElementById\(\'grade-form\'\).*?)</script>',view,re.S).group(1)
view=read('resources/views/client-admin/cbt/results/index.blade.php')
results=re.search(r'<script>(document\.addEventListener\(\'DOMContentLoaded\'.*?)</script>',view,re.S).group(1)
with sync_playwright() as p:
 browser=p.chromium.launch(executable_path=os.environ.get('CHROMIUM_PATH') or shutil.which('chromium'),headless=True,args=['--no-sandbox','--disable-dev-shm-usage'])
 page=browser.new_page();page.set_default_timeout(4000);errors=[];native=[]
 page.on('pageerror',lambda e:errors.append(str(e)))
 def reject(d):native.append(d.type);d.dismiss()
 page.on('dialog',reject)
 def fixture(html,script='',style=''):
  page.set_content('<!doctype html><head><style>'+style+css+'</style><script>'+js+'</script></head><body>'+html+'<script>'+script+'</script></body>')
 def visible():return page.locator('.ev-ui-dialog[open]')
 # Actual grading form handler: cancel/approve, native required validation and original submitter.
 fixture('<form id="grade-form"><input required name="reason" id="reason"><button type="submit" name="intent" value="grade">Save marks</button></form>',grade+";window.saves=[];document.querySelector('#grade-form').addEventListener('submit',e=>{if(!e.defaultPrevented){e.preventDefault();window.saves.push(e.submitter.value)}});")
 page.get_by_role('button',name='Save marks').click();assert visible().count()==0
 page.locator('#reason').fill('Moderation');page.get_by_role('button',name='Save marks').click();assert visible().is_visible();assert page.locator('.ev-ui-dialog-cancel').evaluate('(e)=>e===document.activeElement')
 page.keyboard.press('Escape');assert visible().count()==0;assert page.evaluate('saves.length')==0
 page.get_by_role('button',name='Save marks').click();visible().get_by_role('button',name='Save marks').click();assert page.evaluate('saves')==['grade'];assert page.locator('#grade-form button').is_disabled();print('PASS: grading validation, safe cancel, focus and exactly one normal submit')
 # Real results bulk selection handler, no selection and confirmation.
 fixture('<input type="checkbox" id="er-select-all"><form id="er-release"><input type="checkbox" class="er-select" name="ids[]" value="1"><button>Apply</button></form>',results+";window.calls=0;document.addEventListener('DOMContentLoaded',()=>document.querySelector('#er-release').addEventListener('submit',e=>{if(!e.defaultPrevented){e.preventDefault();calls++}}));")
 page.get_by_role('button',name='Apply').click();assert 'Select at least one' in visible().inner_text();visible().get_by_role('button',name='OK').click();assert page.evaluate('calls')==0
 page.locator('.er-select').check();page.get_by_role('button',name='Apply').click();visible().get_by_role('button',name='Cancel').click();assert page.evaluate('calls')==0
 page.get_by_role('button',name='Apply').click();visible().get_by_role('button',name='Apply change').click();assert page.evaluate('calls')==1;print('PASS: result selection alert and release confirmation')
 # Academic bulk enrolment uses its actual inline handler and custom alert.
 view=read('resources/views/client-admin/academic/enrolments.blade.php')
 academic=re.search(r'<script>\s*(\(\(\)=>\{const form=.*?)</script>',view,re.S).group(1)
 fixture('<form id="academic-bulk"><input id="select-page" type="checkbox"><select id="enrol-action"><option>correct</option></select><input type="checkbox" id="all-matching"><input type="checkbox" name="ids[]" value="1"><button>Apply enrolment</button></form>',academic+";window.calls=0;document.querySelector('#academic-bulk').addEventListener('submit',e=>{if(!e.defaultPrevented){e.preventDefault();calls++}});")
 page.get_by_role('button',name='Apply enrolment').click();assert 'Select at least one enrolment' in visible().inner_text();visible().get_by_role('button',name='OK').click();assert page.evaluate('calls')==0;page.locator('input[name="ids[]"]').check();page.get_by_role('button',name='Apply enrolment').click();assert page.evaluate('calls')==1;print('PASS: academic enrolment selection alert and valid submission')
 # Actual AI handler with mock request; verify disclosure before request and no grade writes.
 fixture('<form id="grade-form"><input name="_token" value="test"><input id="mark" name="mark"></form><div><button class="ev-ai-suggest" data-url="/suggest">Request AI suggestion</button><p class="ev-ai-output"></p></div>',"window.calls=0;window.fetch=async()=>{calls++;return {ok:false,json:async()=>({message:'AI not configured'})}};"+read('public/js/eduvelis-ai-grading.js'))
 page.get_by_role('button',name='Request AI suggestion').click();assert page.evaluate('calls')==0;visible().get_by_role('button',name='Cancel').click();assert page.evaluate('calls')==0
 page.get_by_role('button',name='Request AI suggestion').click();visible().get_by_role('button',name='Authorise and request').click();page.wait_for_function('document.querySelector(".ev-ai-output").textContent.includes("not configured")');assert page.evaluate('calls')==1;assert page.locator('#mark').input_value()=='';print('PASS: AI disclosure cancellation and provider failure without marks')
 # Fullscreen dialog, confirmation cancellation when fullscreen exits; ordinary markup cannot inject HTML.
 fixture('<button id="fs">Enter fullscreen</button><button id="ask">Confirm</button>',"document.querySelector('#fs').onclick=()=>document.documentElement.requestFullscreen();window.answer=null;document.querySelector('#ask').onclick=async()=>answer=await EduvelisDialog.confirm('<img src=x onerror=alert(1)>',{title:'Submit assessment'});")
 page.locator('#fs').click();page.wait_for_function('!!document.fullscreenElement');page.locator('#ask').click();assert visible().is_visible();assert visible().locator('img').count()==0;page.evaluate('document.exitFullscreen()');page.wait_for_function('answer===false');assert visible().count()==0;print('PASS: fullscreen modal, safe text rendering, cancellation on fullscreen exit')
 # Real CSS classes on both light and dark surfaces, save-state colours preserved.
 style=''.join(read('public/css/'+x) for x in ['eduvelis-admin.css','eduvelis-candidate.css','eduvelis-compact.css','eduvelis-questions.css','eduvelis-results.css','eduvelis-recovery.css'])
 fixture('<div class="ev-sidebar"><span class="ev-nav-label" id="nav">Navigation</span></div><main class="ev-content"><p class="qb-muted" id="muted">Help text</p><p class="er-muted" id="report">Report</p><input placeholder="Name" id="field"></main><div class="cp-main"><p id="cp-save-status" class="cp-save-indicator" data-state="saved" data-error="false">Answer saved</p></div>',style=style)
 color=lambda selector:page.locator(selector).evaluate('(e)=>getComputedStyle(e).color')
 assert color('#muted')=='rgb(0, 0, 0)';assert color('#report')=='rgb(0, 0, 0)';assert color('#nav')=='rgb(255, 255, 255)';assert color('#cp-save-status')=='rgb(6, 95, 70)';print('PASS: black help/report text, white dark navigation and green saved status')
 assert not errors,errors;assert not native,native;print('PASS: zero native JavaScript popup events or JavaScript errors in tested flows')
 browser.close()
