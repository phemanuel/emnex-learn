<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use App\Services\Authorization\CandidateAccess;
final class EnsureCandidate {
 public function handle(Request $r,Closure $next){app(CandidateAccess::class)->profile();$response=$next($r);$response->headers->set('Cache-Control','private, no-store, max-age=0');$response->headers->set('X-Content-Type-Options','nosniff');$response->headers->set('Referrer-Policy','no-referrer');return $response;}
}
