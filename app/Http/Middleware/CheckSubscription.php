<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Subscription;

class CheckSubscription
{
   public function handle($request, Closure $next)
{
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    $hasSubscription = Subscription::where('user_id', $user->id)
        ->where('status', 'active')
        ->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        })
        ->exists();

    if (!$hasSubscription) {
        return redirect('/prime-video/subscription')
            ->with('error', 'Subscription required');
    }

    return $next($request);
}
}