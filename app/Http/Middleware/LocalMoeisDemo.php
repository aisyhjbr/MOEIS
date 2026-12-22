<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class LocalMoeisDemo
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless(app()->environment('local','testing'),403,'Prototaip MOEIS untuk local/testing sahaja.');
        return $next($request);
    }
}
