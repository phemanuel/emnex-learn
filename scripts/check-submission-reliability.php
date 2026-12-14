<?php
$root=dirname(__DIR__);$routes=file_get_contents($root.'/routes/eduvelis-candidate.php');$js=file_get_contents($root.'/public/js/eduvelis-candidate.js');$n=0;
function check($ok,$label){global $n;if(!$ok){fwrite(STDERR,"FAIL: $label\n");exit(1);}echo "PASS: $label\n";$n++;}
$rules=[];foreach(['start'=>10,'save'=>120,'heartbeat'=>30,'submit'=>10] as $action=>$limit){
 $pattern="~->middleware\\('throttle:(\\d+),1,([^']+)'\\)->name\\('".$action."'\\)~";
 check(preg_match($pattern,$routes,$m)===1 && (int)$m[1]===$limit && $m[2]==='eduvelis-candidate-'.$action.':',"$action has isolated $limit/min quota");$rules[$action]=[(int)$m[1],1,$m[2]];
}
check(count(array_unique(array_column($rules,2)))===4,'All four prefixes are distinct');
check(str_contains($routes,"['auth',EnsureActiveAccount::class,'tenant',EnsureCandidate::class]"),'Authentication and tenant middleware preserved');
check(str_contains($js,'pending?await pending')&&str_contains($js,'if(dirty){const result=await save()'),'Pending and dirty answer saves still precede submission');
check(str_contains($js,"EduvelisDialog.confirm('Submit this assessment?")&&str_contains($js,'Date.now()<submitRetryAt'),'Custom confirmation and retry guard retained');
check(str_contains($js,"r.headers.get('Retry-After')")&&str_contains($js,'retry.disabled=true'),'429 honours server cooldown');
check(str_contains($js,"'error',false);notice(")&&str_contains($js,'if(error&&notify)'),'Submission uses one detailed toast');
check(str_contains($js,'clearTimeout(submitRetryTimer);clearInterval(retryTimer)'),'Cooldown cleanup on leaving attempt');
echo "$n structural checks passed.\n";
// Real framework middleware test, isolated in-memory cache; no DB or application records touched.
if(!in_array('--laravel',$argv,true)){echo "Run again with --laravel to exercise the installed Laravel middleware.\n";exit;}
require $root.'/vendor/autoload.php';
$app=require $root.'/bootstrap/app.php';
// No kernel boot needed: bind an isolated container/config and use the actual middleware.
$app->instance('config',new Illuminate\Config\Repository(['cache'=>['default'=>'array']]));
$limiter=new Illuminate\Cache\RateLimiter(new Illuminate\Cache\Repository(new Illuminate\Cache\ArrayStore()));
$middleware=new Illuminate\Routing\Middleware\ThrottleRequests($limiter);
$send=function(string $op,int $user=101)use($middleware,$rules){
 $r=Illuminate\Http\Request::create('/test/'.$op,'POST');
 $r->setUserResolver(fn()=>new class($user){public function __construct(private int $id){}public function getAuthIdentifier(){return $this->id;}});
 try{return $middleware->handle($r,fn()=>new Symfony\Component\HttpFoundation\Response('OK'),...$rules[$op])->getStatusCode();}
 catch(Illuminate\Http\Exceptions\ThrottleRequestsException $e){return $e->getStatusCode();}
};
check($send('start')===200,'Real middleware: start allowed');
$ok=true;for($i=0;$i<120;$i++)$ok=$ok&&$send('save')===200;check($ok,'Real middleware: 120 saves accepted independently');
check($send('save')===429,'Real middleware: excessive saves still throttled');
$ok=true;for($i=0;$i<30;$i++)$ok=$ok&&$send('heartbeat')===200;check($ok,'Real middleware: heartbeat independent of save quota');
check($send('heartbeat')===429,'Real middleware: excessive heartbeats still throttled');
check($send('submit')===200,'Real middleware: first final submit survives exhausted save and heartbeat quotas');
$ok=true;for($i=0;$i<9;$i++)$ok=$ok&&$send('submit')===200;check($ok&&$send('submit')===429,'Real middleware: repeated submissions retain abuse limit');
check($send('submit',102)===200,'Real middleware: separate authenticated user unaffected');
echo "Real Laravel middleware isolation checks passed; no exam data touched.\n";
