<?php
// Run from Laravel project root: php scripts/check-compiled-views.php
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$compiler=$app->make('blade.compiler');$failed=0;$count=0;
foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator(resource_path('views'),FilesystemIterator::SKIP_DOTS)) as $file){
 if(!$file->isFile()||!str_ends_with($file->getFilename(),'.blade.php'))continue;
 $path=$file->getPathname();$count++;
 try{$compiler->compile($path);$compiled=$compiler->getCompiledPath($path);passthru(escapeshellarg(PHP_BINARY).' -l '.escapeshellarg($compiled),$status);if($status){$failed++;fwrite(STDERR,"Source: $path\n");}}catch(Throwable $e){$failed++;fwrite(STDERR,"$path: {$e->getMessage()}\n");}
}
echo "$count templates checked; $failed failed.\n";exit($failed?1:0);
