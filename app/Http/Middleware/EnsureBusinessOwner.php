<?php

namespace App\Http\Middleware;

use App\Models\Business;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureBusinessOwner
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        if ($user->status !== 'active') {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Only active business owners can access the dashboard.']);
        }

        if ($user->role === 'superadmin') {
            $impersonation = $request->session()->get('business_impersonation');

            if (! $impersonation || $impersonation['admin_id'] !== $user->id) {
                return redirect()->route('admin.dashboard');
            }

            $business = Business::with('owner')->find($impersonation['business_id']);

            if (! $business?->hasActiveDashboardOwner() || $business->owner->id !== $impersonation['owner_id']) {
                $request->session()->forget('business_impersonation');
                $request->session()->regenerate(true);

                return redirect()->route('admin.businesses.index')
                    ->with('error', 'Dashboard access ended because the business or owner account changed.');
            }

            $request->attributes->set('impersonated_business', $business);
            $business->owner->setRelation('business', $business);

            // Apply owner permissions to this request while keeping the admin session signed in.
            Auth::setUser($business->owner);

            try {
                return $next($request);
            } finally {
                Auth::setUser($user);
            }
        }

        if (! in_array($user->role, ['owner', 'admin'], true)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Only active business owners can access the dashboard.']);
        }

        $business = $user->business_id ? $user->business()->first() : null;
        if ($user->business_id && (! $business || $business->status !== 'active')) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'This business account is not active.']);
        }

        return $next($request);
    }
}
