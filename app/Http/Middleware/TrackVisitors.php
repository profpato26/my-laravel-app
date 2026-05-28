<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Visitor;

class TrackVisitors
{
    public function handle(Request $request, Closure $next): Response
    {
        $page = $request->path();
        
        Visitor::recordVisit($page);
        
        return $next($request);
    }
}