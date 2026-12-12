"""Optional actual Chromium DOM/fullscreen test with mocked HTTP, not Laravel integration.
Run: python scripts/check-ajax-assessment-browser.py (requires playwright and Chromium).
Set CHROMIUM_PATH to an installed Chromium executable, or install Playwright Chromium.
"""
import json, os, time, re, shutil, sys
from types import SimpleNamespace
from pathlib import Path
from playwright.sync_api import sync_playwright
ROOT=Path(__file__).resolve().parents[1]
JS=(ROOT/'public/js/eduvelis-candidate.js').read_text()
CSS=(ROOT/'public/css/eduvelis-candidate.css').read_text()+(ROOT/'public/css/eduvelis-dialog.css').read_text()
CUSTOM_DIALOG=(ROOT/'public/js/eduvelis-dialog.js').read_text()
ORIGIN='http://localhost:8871'; ATT=ORIGIN+'/attempts/1'
DOM_ONLY="--dom-only" in sys.argv
DIALOG='''<dialog id="cp-fullscreen-dialog"><h2 id="cp-fs-title">Enter fullscreen</h2><p id="cp-fs-description"></p><p id="cp-fs-error" hidden></p><button id="cp-fs-enter">Enter fullscreen</button><button id="cp-fs-cancel">Cancel</button></dialog>'''

MOCK_JS="""(()=>{const location={href:'http://localhost:8871/details',origin:'http://localhost:8871',assign(url){this.href=url;document.querySelector('.cp-main').innerHTML='<p id="result">Result</p>';}};const history={replaceState(a,b,url){location.href=url;}};const fetch=async(url,opts)=>{let body=opts.body instanceof FormData?[...opts.body.entries()]:opts.body;const r=await window.__mockRequest(String(url),opts.headers,body);if(r.aborted)throw Error('Network interrupted');return {ok:r.status>=200&&r.status<300,status:r.status,json:async()=>r.data};};"""
def layout(body):return '<!doctype html><html><head><meta name="csrf-token" content="csrf"><style>'+CSS+'</style><script>'+CUSTOM_DIALOG+'</script></head><body><main class="cp-main">'+body+'</main><script>'+(MOCK_JS+JS+'})();' if DOM_ONLY else JS)+'</script></body></html>'

def start_html():return layout('<form id="cp-start-assessment" method="post" action="/start"><input type="checkbox" required id="ack"><button type="submit">Start assessment</button></form>'+DIALOG)

class Mock:
 def __init__(self,practice=False,backtrack=True):
  self.practice=practice;self.backtrack=backtrack;self.rev={i:0 for i in range(1,4)};self.answers={};self.checked=set();self.flags=set();self.cursor=1;self.started=0;self.submit_count=0;self.save_calls=[];self.ops={};self.fail_load=False;self.fail_save=False;self.fail_start=False;self.delay_save=False;self.state_calls=0;self.expiry=None if practice else int(time.time())+600;self.last=0
 def state(self):return dict(status='submitted' if self.submit_count else 'in_progress',available=True,server_now=int(time.time()),expires_at=self.expiry,monitoring={'tracking':True},warnings=[])
 def fragment(self,pos):
  answered=sum(bool(x) for x in self.answers.values()); nav=''.join(f'<a class="cp-num {"current" if i==pos else ""} {"answered" if self.answers.get(i) else ""}" href="{ATT}?position={i}">{i}</a>' if self.backtrack else f'<span class="cp-num {"current" if i==pos else ""}">{i}</span>' for i in range(1,4))
  feedback='<button type="button" id="cp-check">Check answer</button><div id="cp-feedback" hidden></div>' if self.practice else ''
  opts=''.join(f'<label><input type="radio" name="response[]" value="{i}" {"checked" if self.answers.get(pos)==str(i) else ""} {"disabled" if pos in self.checked else ""}>Option {i}</label>' for i in [11,12]); prev='<button type="submit" data-action="previous">Previous</button>' if self.backtrack and pos>1 else ''; nxt='<button type="submit" data-action="next">Next</button>' if pos<3 else ''
  return f'''<noscript><style>#cp-monitor-content{{display:none}}</style></noscript><div class="cp-heading" id="cp-attempt-heading"><div id="cp-question-heading" tabindex="-1">Question {pos}</div><div id="cp-timer" data-attempt-url="{ATT}" data-heartbeat="{ATT}/heartbeat" data-untimed="{int(self.practice)}" data-server="{int(time.time())}" data-expiry="{self.expiry or ''}"></div></div><div id="cp-request-notice" hidden><p id="cp-request-message"></p><button id="cp-retry" hidden>Retry</button><button id="cp-recover" hidden>Reload saved question</button></div><div id="cp-monitor-notice" data-tracking="1" hidden><p id="cp-monitor-warning"></p></div><div class="cp-attempt-grid" id="cp-monitor-content"><article class="cp-card" id="cp-math"><form id="cp-answer" data-save-url="{ATT}/save" data-checked="{int(pos in self.checked)}"><input type="hidden" name="question" value="{pos}"><input type="hidden" name="revision" value="{self.rev[pos]}">{opts}<button type="button" id="cp-clear">Clear answer</button>{feedback}<input type="checkbox" name="flag" value="1" {'checked' if pos in self.flags else ''}><p id="cp-save-status">Answers save automatically</p>{prev}{nxt}</form></article><aside class="cp-card"><div id="cp-answered-count">{answered} of 3 answered</div><div>{nav}</div><form id="cp-submit" action="{ATT}/submit"><button>Submit</button></form></aside></div>{DIALOG}'''
 def route(self,route):
  req=route.request;u=req.url;path=u.split('?',1)[0].replace(ORIGIN,'');body=req.post_data or ''
  def respond(data,status=200):route.fulfill(status=status,content_type='application/json',body=json.dumps(data))
  def field(key):
   m=re.search(r'name="'+re.escape(key)+r'"\r\n\r\n([^\r\n]*)',body);return m.group(1) if m else None
  if path=='/details':route.fulfill(content_type='text/html',body=start_html());return
  if path=='/start':
   key=field('request_id');assert key
   if not self.started:self.started+=1;self.start_id=key
   else:assert self.start_id==key
   if self.fail_start:self.fail_start=False;route.abort();return
   respond({'url':ATT});return
  if path=='/attempts/1':
   if req.headers.get('accept','').startswith('application/json'):
    if self.fail_load:self.fail_load=False;respond({'message':'temporary load failure'},503);return
    if self.submit_count:respond({'status':'submitted','url':ORIGIN+'/result'});return
    m=re.search(r'position=(\d+)',u);pos=int(m.group(1)) if m and self.backtrack else self.cursor;self.cursor=pos
    respond({'status':'in_progress','html':self.fragment(pos),'url':ATT+f'?position={pos}','state':self.state()});return
   route.fulfill(content_type='text/html',body='<p id="result">Result</p>' if self.submit_count else layout(self.fragment(self.cursor)));return
  if path=='/attempts/1/heartbeat':self.state_calls+=1;respond(self.state());return
  if path=='/attempts/1/save':
   q=int(field('question'));action=field('action');key=field('request_id');revision=int(field('revision'));answer=field('response[]');self.save_calls.append((q,action,revision,key,answer));assert key
   if key in self.ops:respond(self.ops[key]);return
   assert revision==self.rev[q],(revision,self.rev[q]);self.rev[q]+=1
   if q not in self.checked:self.answers[q]=answer
   if field('flag'):self.flags.add(q)
   else:self.flags.discard(q)
   if action=='check':self.checked.add(q)
   pos=min(3,q+1) if action=='next' else max(1,q-1) if action=='previous' else q;self.cursor=pos
   result={'status':'in_progress','revision':self.rev[q],'position':pos,'feedback':{'correct':True,'expected':'Option 11','explanation':'Example explanation'} if q in self.checked else None};self.ops[key]=result
   if self.fail_save:self.fail_save=False;route.abort();return
   if self.delay_save:self.delay_save=False;time.sleep(.2)
   respond(result);return
  if path=='/attempts/1/submit':self.submit_count=1;respond({'status':'submitted','url':ATT});return
  if path=='/result':route.fulfill(content_type='text/html',body='<p id="result">Result</p>');return
  route.fulfill(status=404,body='not found')

def dom_request(mock,url,headers,body):
 if isinstance(body,list):body=''.join('name="'+str(k)+'"\r\n\r\n'+str(v)+'\r\n' for k,v in body)
 class Route:
  request=SimpleNamespace(url=url,headers={k.lower():v for k,v in headers.items()},post_data=body)
  result=None
  def fulfill(self,status=200,content_type='',body=''):self.result={'status':status,'data':json.loads(body) if content_type=='application/json' else body}
  def abort(self):self.result={'aborted':True}
 route=Route();mock.route(route);return route.result

def enter(page):
 if DOM_ONLY:page.set_content(start_html())
 else:page.goto(ORIGIN+'/details')
 page.evaluate('window.documentIdentity=1234');page.locator('#ack').check();page.get_by_text('Start assessment',exact=True).click();assert page.locator('#cp-fullscreen-dialog').evaluate('(d)=>d.open');page.locator('#cp-fs-cancel').click();assert not page.locator('#cp-fullscreen-dialog').evaluate('(d)=>d.open');page.get_by_text('Start assessment',exact=True).click();page.locator('#cp-fs-enter').click()

def verify_same(page,position):
 page.wait_for_function(f'document.querySelector("#cp-question-heading")?.textContent==="Question {position}"');assert page.evaluate('window.documentIdentity')==1234;assert page.evaluate('!!document.fullscreenElement');assert not page.locator('#cp-fullscreen-dialog').evaluate('(d)=>d.open');page.wait_for_function('!document.querySelector("#cp-monitor-content").inert');assert page.locator('#cp-monitor-content').is_visible();assert page.locator('#cp-answer').is_visible();assert page.locator('#cp-submit button').is_visible();assert page.locator('noscript').count()==0

def main():
 with sync_playwright() as p:
  executable=os.environ.get('CHROMIUM_PATH') or shutil.which('chromium')
  browser=p.chromium.launch(executable_path=executable,headless=True,args=['--no-sandbox','--disable-dev-shm-usage','--disable-gpu'],timeout=10000)
  try:
   for practice,backtrack in [(False,True),(False,False),(True,True)]:
    m=Mock(practice,backtrack);page=browser.new_page();page.set_default_timeout(5000);native=[];page.on('dialog',lambda d:(native.append(d.type),d.dismiss()));errors=[];page.on('pageerror',lambda e:errors.append(str(e)))
    if DOM_ONLY:page.expose_function('__mockRequest',lambda url,headers,body:dom_request(m,url,headers,body))
    else:page.route(ORIGIN+'/**',m.route)
    m.fail_start=not practice and backtrack
    enter(page)
    if m.fail_start is False and not practice and backtrack:
     page.wait_for_function('!document.querySelector("#cp-fs-error").hidden');page.locator('#cp-fs-enter').click()
    verify_same(page,1);assert m.started==1
    page.evaluate('window.timerIdentity=document.querySelector("#cp-timer")')
    m.delay_save=True;page.locator('input[value="11"]').check();page.get_by_role('button',name='Next',exact=True).click();verify_same(page,2);assert m.answers[1]=='11';assert page.evaluate('window.timerIdentity===document.querySelector("#cp-timer")')
    if backtrack:page.get_by_role('button',name='Previous',exact=True).click();verify_same(page,1);assert page.locator('input[value="11"]').is_checked();page.get_by_role('link',name='2',exact=True).click();verify_same(page,2)
    if practice:
     assert page.locator('#cp-timer').inner_text()=='Untimed';page.locator('input[value="11"]').check();page.get_by_role('button',name='Check answer',exact=True).click();page.wait_for_function('!document.querySelector("#cp-feedback").hidden');assert page.locator('input[value="11"]').is_disabled();assert 'Option 11' in page.locator('#cp-feedback').inner_text()
    # A committed Next whose response was lost must not advance again on retry.
    m.fail_save=True;page.get_by_role('button',name='Next',exact=True).click();page.wait_for_function('!document.querySelector("#cp-retry").hidden');key=m.save_calls[-1][3];page.locator('#cp-retry').click();verify_same(page,3);assert m.save_calls[-1][3]==key
    if backtrack:
     m.fail_load=True;page.get_by_role('button',name='Previous',exact=True).click();page.wait_for_function('!document.querySelector("#cp-retry").hidden');count=len(m.save_calls);page.locator('#cp-recover').click();page.locator('.ev-ui-dialog[open]').wait_for();page.locator('.ev-ui-dialog-cancel').click();assert len(m.save_calls)==count;page.locator('#cp-retry').click();verify_same(page,2);assert len(m.save_calls)==count
     m.fail_load=True;page.get_by_role('button',name='Previous',exact=True).click();page.wait_for_function('!document.querySelector("#cp-recover").hidden');count=len(m.save_calls);page.locator('#cp-recover').click();page.locator('.ev-ui-dialog[open]').wait_for();page.locator('.ev-ui-dialog-accept').click();verify_same(page,1);assert len(m.save_calls)==count;page.get_by_role('link',name='2',exact=True).click();verify_same(page,2)
    page.evaluate('document.exitFullscreen()');page.wait_for_function('document.querySelector("#cp-fullscreen-dialog").open');assert page.locator('#cp-monitor-content').evaluate('(e)=>e.inert');page.locator('#cp-fs-enter').click();verify_same(page,2 if backtrack else 3)
    page.get_by_role('button',name='Submit',exact=True).click();page.locator('.ev-ui-dialog[open]').wait_for();assert m.submit_count==0;page.locator('.ev-ui-dialog-cancel').click();assert m.submit_count==0;assert page.evaluate('!!document.fullscreenElement');page.get_by_role('button',name='Submit',exact=True).click();page.locator('.ev-ui-dialog-accept').click();page.locator('#result').wait_for();assert m.submit_count==1;assert not errors,errors;assert not native,native;page.close();print(f'PASS ({"mock URL/history" if DOM_ONLY else "mock HTTP"}): {"untimed learning practice" if practice else "scheduled examination"}, backtracking={backtrack}: real fullscreen, same document and timer, saved navigation, retry and submission',flush=True)
  finally:browser.close()
if __name__=='__main__':main()
