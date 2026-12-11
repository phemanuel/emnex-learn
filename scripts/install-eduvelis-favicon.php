<?php
$root=dirname(__DIR__);$count=0;
$tag=<<<'HTML'
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}"><link rel="alternate icon" href="{{ asset('favicon.ico') }}">
HTML;
$files=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/resources/views',FilesystemIterator::SKIP_DOTS));
foreach($files as $file){if(!$file->isFile()||!str_ends_with($file->getFilename(),'.blade.php'))continue;$path=$file->getPathname();$s=file_get_contents($path);if(!preg_match('/<head(?:\s[^>]*)?>/i',$s)||str_contains($s,"asset('favicon.svg')"))continue;
 $s=preg_replace('~<link\b(?=[^>]*\brel\s*=\s*["\'](?:shortcut icon|icon|alternate icon)["\'])[^>]*>~i','',$s);
 $s=preg_replace_callback('/<head(?:\s[^>]*)?>/i',fn($m)=>$m[0].$tag,$s,1);
 if(file_put_contents($path,$s)===false)throw new RuntimeException('Cannot update '.$path);$count++;}
echo "Updated favicon declarations in $count view(s).\n";
