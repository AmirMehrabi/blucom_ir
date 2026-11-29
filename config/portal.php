<?php

return [
    'public_domain' => env('PUBLIC_DOMAIN', 'blucom.ir'),
    'admin_domain' => env('ADMIN_PORTAL_DOMAIN', 'admin.blucom.ir'),
    'customer_domain' => env('CUSTOMER_PORTAL_DOMAIN', 'my.blucom.ir'),
    'redesigned_admin_portal' => filter_var(env('BLUCOM_REDESIGNED_ADMIN_PORTAL', false), FILTER_VALIDATE_BOOLEAN),
    'redesigned_dashboard_tenant_ids' => array_filter(
        array_map('trim', explode(',', (string) env('BLUCOM_REDESIGNED_DASHBOARD_TENANT_IDS', ''))),
        static fn (string $id): bool => preg_match('/^[1-9][0-9]*$/D', $id) === 1,
    ),
    'phone_domain' => env('PHONE_PORTAL_DOMAIN', 'phone.blucom.ir'),
    'customer_session_cookie' => env('CUSTOMER_SESSION_COOKIE', 'blucom_customer_session'),
    'phone_session_cookie' => env('PHONE_SESSION_COOKIE', 'blucom_phone_session'),
];
