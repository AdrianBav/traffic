<?php

namespace AdrianBav\Traffic\Middlewares;

use Closure;
use Illuminate\Http\Request;
use AdrianBav\Traffic\Facades\Traffic;

class RecordVisits
{
    public function handle(Request $request, Closure $next)
    {
        if (config('traffic.enabled')) {
            $ip = $request->ip() ?? 'Unknown';
            $userAgent = $request->userAgent() ?? 'Unknown';

            Traffic::record($ip, $userAgent);
        }

        return $next($request);
    }
}
