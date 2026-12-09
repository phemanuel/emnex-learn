<?php
// Run from the Laravel project root. Fail closed before any destructive test.
chdir(dirname(__DIR__));
function run(array $args): void {
    $cmd=implode(' ',array_map('escapeshellarg',$args));
    echo "\n> $cmd\n";
    passthru($cmd,$status);
    if ($status !== 0) throw new RuntimeException("Check failed (exit $status). Stop and inspect output.");
}
try {
    foreach (['vendor/autoload.php','bootstrap/app.php','.env.testing','phpunit.stage313.xml','scripts/check-compiled-views.php'] as $file) {
        if (!is_file($file)) throw new RuntimeException("Missing $file");
    }
    if (is_file('bootstrap/cache/config.php')) throw new RuntimeException('Run php artisan config:clear first.');
    foreach (['APP_ENV'=>'testing','DB_CONNECTION'=>'mysql','DB_DATABASE'=>'eduvelis_testing','DB_URL'=>'','SESSION_DRIVER'=>'array','CACHE_STORE'=>'array','QUEUE_CONNECTION'=>'sync','MAIL_MAILER'=>'array'] as $key=>$value) {
        putenv("$key=$value"); $_ENV[$key]=$value; $_SERVER[$key]=$value;
    }
    require 'vendor/autoload.php';
    $app=require 'bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $db=$app->make('db')->connection();
    if (!$app->environment('testing') || $db->getDriverName() !== 'mysql' || $db->getDatabaseName() !== 'eduvelis_testing' || ($db->selectOne('SELECT DATABASE() AS db')->db ?? null) !== 'eduvelis_testing') {
        throw new RuntimeException('Database safety check failed.');
    }
    echo "Confirmed disposable database: eduvelis_testing. Tests will erase its contents.\n";
    run([PHP_BINARY,'scripts/check-compiled-views.php']);
    run([PHP_BINARY,'vendor/bin/phpunit','--configuration','phpunit.stage313.xml']);
    echo "\nAutomated platform checks passed. Complete browser and mail checks before marking stage complete.\n";
} catch (Throwable $e) { fwrite(STDERR,$e->getMessage()."\n"); exit(1); }
