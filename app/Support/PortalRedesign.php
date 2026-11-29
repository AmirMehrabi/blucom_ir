<?php

namespace App\Support;

use App\Models\Customer;
use Illuminate\Http\Request;

class PortalRedesign
{
    public static function enabled(Request $request): bool
    {
        $host = $request->getHost();
        if ($host === config('portal.admin_domain')) {
            return config('portal.redesigned_admin_portal', false);
        }

        if ($host !== config('portal.customer_domain')) {
            return false;
        }

        $customer = $request->user('customer');

        return $customer instanceof Customer
            && in_array((string) $customer->tenant_id, config('portal.redesigned_dashboard_tenant_ids', []), true);
    }
}
