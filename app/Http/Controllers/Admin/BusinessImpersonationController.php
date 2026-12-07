<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessImpersonationController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function store(Request $request, Business $business): RedirectResponse
    {
        if (! $business->hasActiveDashboardOwner()) {
            return redirect()->route('admin.businesses.index')
                ->with('error', 'Dashboard login requires an active business and its linked, active owner.');
        }

        $admin = $request->user();
        $this->auditLogService->record($admin, $business->id, 'business.owner_dashboard.opened', $business, [
            'owner_id' => $business->owner->id,
        ]);

        $request->session()->regenerate(true);
        $request->session()->put('business_impersonation', [
            'admin_id' => $admin->id,
            'business_id' => $business->id,
            'owner_id' => $business->owner->id,
        ]);

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $impersonation = $request->session()->get('business_impersonation');
        $admin = $request->user();

        if ($impersonation && $impersonation['admin_id'] === $admin->id) {
            $business = Business::find($impersonation['business_id']);
            $this->auditLogService->record($admin, $business?->id, 'business.owner_dashboard.closed', $business, [
                'owner_id' => $impersonation['owner_id'],
            ]);

            $request->session()->forget('business_impersonation');
            $request->session()->regenerate(true);
        }

        return redirect()->route('admin.businesses.index');
    }
}
