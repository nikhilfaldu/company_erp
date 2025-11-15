<?php 

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateCareerKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $clientKey = $request->header('x-career-key');
        $serverKey = "allowonly-uest.in-domain-super-key";

        if ($clientKey !== $serverKey) {
            return response()->json(['error' => 'Unauthorized access.'], 403);
        }

        return $next($request);
    }
}