<?php

namespace App\Http\Middleware;

use Closure;

class SanitizeInput
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $input = $request->all();

        // Sanitize the inputs
        $sanitized = array_map(function ($value) {
            if (is_string($value)) {
                // Trim whitespace and strip HTML tags
                return trim(strip_tags($value));
            }
            return $value;
        }, $input);

        // Replace the request's input
        $request->merge($sanitized);

        return $next($request);
    }
}
