<?php
// Destructive integration tests: only against a dedicated disposable schema.
declare(strict_types=1);
chdir(dirname(__DIR__));
try {
 if(!in_array('--erase-eduvelis-testing',$argv,true))throw new RuntimeException('Explicit --erase-eduvelis-testing required. This suite erases the disposable database.');
 foreach(['vendor/autoload.php','bootstrap/app.php','.env.testing','vendor/bin/phpunit'] as $f)if(!is_file($f))throw new RuntimeException('Missing '.$f);
 if(is_file('bootstrap/cache/config.php'))throw new RuntimeException('Run php artisan config:clear first.');
 foreach(['APP_ENV'=>'testing','DB_CONNECTION'=>'mysql','DB_DATABASE'=>'eduvelis_testing','DB_URL'=>'','SESSION_DRIVER'=>'array','CACHE_STORE'=>'array','QUEUE_CONNECTION'=>'sync','MAIL_MAILER'=>'array'] as $key=>$value){putenv("$key=$value");$_ENV[$key]=$value;$_SERVER[$key]=$value;}
 require 'vendor/autoload.php';$app=require 'bootstrap/app.php';$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();$db=$app->make('db')->connection();
 if(!$app->environment('testing')||$db->getDriverName()!=='mysql'||$db->getDatabaseName()!=='eduvelis_testing'||($db->selectOne('SELECT DATABASE() AS db')->db??null)!=='eduvelis_testing')throw new RuntimeException('Database safety check failed.');
 echo "Confirmed disposable schema eduvelis_testing. Use credentials restricted to this schema.\n";
 foreach(['EduvelisExamAttendanceTest','EduvelisCentreIncidentsTest','EduvelisCentreOperationsTest'] as $test){
  passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg('vendor/bin/phpunit').' --no-configuration '.escapeshellarg('tests/Feature/'.$test.'.php').' --bootstrap '.escapeshellarg('vendor/autoload.php'),$status);
  if($status!==0)throw new RuntimeException('Integration suite failed: '.$test);
 }
 echo "Centre integration suites passed. Complete browser and load validation separately.\n";
} catch(Throwable $e){fwrite(STDERR,$e->getMessage().PHP_EOL);exit(1);}
