<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInput
{
    public function handle(Request $request, Closure $next): Response
    {
        $sanitized = $request->all();
        
        foreach ($sanitized as $key => $value) {
            if (is_string($value)) {
                $sanitized[$key] = $this->sanitizeString($value);
            }
        }
        
        $request->merge($sanitized);
        
        return $next($request);
    }
    
    private function sanitizeString(string $value): string
    {
        $value = strip_tags($value);
        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        $value = preg_replace('/[\x00-\x1F\x7F]/', '', $value);
        return trim($value);
    }
}