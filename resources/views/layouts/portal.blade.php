@php
    $redesignedPortal = \App\Support\PortalRedesign::enabled(request());
@endphp
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'پنل بلوکام') · بلوکام</title>
    @include('shared.brand-icons')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @class(['portal-redesign' => $redesignedPortal, 'min-h-screen bg-[#f5f8fd] text-[#0f172a]'])>
@php
    $panelUser = auth()->user();
    $canUseWizard = ! $panelUser->isAdmin()
        && $panelUser->hasPermission('providers.manage')
        && $panelUser->hasPermission('numbers.manage')
        && $panelUser->hasPermission('phones.manage')
        && $panelUser->hasPermission('lines.view');
    $overview = ['label' => 'داشبورد', 'route' => 'dashboard', 'permission' => 'dashboard.view', 'icon' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z'];
    $live = ['label' => 'نمای زنده', 'route' => 'live.index', 'active' => ['live.*'], 'permission' => 'live.view', 'icon' => 'M3 12h4l3-8 4 16 3-8h4'];
    $calls = ['label' => 'تماس‌ها', 'route' => 'calls.index', 'permission' => 'calls.view', 'icon' => 'M6 3h12v18H6z M9 7h6 M9 11h6 M9 15h4'];
    $recordings = ['label' => 'صدای تماس‌ها', 'route' => 'recordings.index', 'active' => ['recordings.index'], 'permission' => 'recordings.view', 'icon' => 'M12 3v18 M8 7v10 M4 10v4 M16 7v10 M20 10v4'];
    $recordingSettings = ['label' => 'تنظیم ضبط تماس', 'route' => 'recordings.settings', 'active' => ['recordings.settings', 'recordings.numbers.*'], 'permission' => 'recordings.manage', 'icon' => 'M12 8v4l3 2 M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0'];
    $navigationSections = $panelUser->isAdmin() ? [
        ['label' => 'نمای کلی', 'items' => [$overview, ['label' => 'کارهای نیازمند رسیدگی', 'route' => 'admin.work.index', 'active' => ['admin.work.*'], 'icon' => 'M5 4h14v16H5z M8 8h8 M8 12h8 M8 16h4'], $live, $calls, $recordings, $recordingSettings]],
        ['label' => 'اتصال‌ها و شماره‌ها', 'items' => [
            ['label' => 'راه‌اندازی سریع خط', 'route' => 'admin.setup.index', 'active' => ['admin.setup.*'], 'icon' => 'M4 12l5 5L20 6 M12 3v4 M4 19h16'],
            ['label' => 'درخواست‌های بررسی', 'route' => 'admin.customer-connections.index', 'icon' => 'M4 12l5 5L20 6'],
            ['label' => 'دروازه‌های SIP', 'route' => 'sip-gateways.index', 'active' => ['sip-gateways.*'], 'icon' => 'M4 7h16v10H4z M8 10h8 M8 14h4'],
            ['label' => 'موجودی شماره‌ها', 'route' => 'admin.inventory.index', 'active' => ['admin.inventory.*'], 'icon' => 'M4 9h16 M4 15h16 M9 4 7 20 M17 4l-2 16'],
            ['label' => 'خط‌های مشتریان', 'route' => 'admin.sip-numbers.index', 'active' => ['admin.sip-numbers.*'], 'icon' => 'M4 9h16 M4 15h16 M9 4 7 20 M17 4l-2 16'],
            ['label' => 'مقصد تماس‌های ورودی', 'route' => 'inbound-routes.index', 'icon' => 'M4 4v6h6 M4 10c3-4 7-5 11-2 M12 17h8 M17 14l3 3-3 3'],
            ['label' => 'شرایط زمانی', 'route' => 'admin.time-conditions.index', 'icon' => 'M12 8v4l3 2 M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0'],
            ['label' => 'مسیرهای خروجی', 'route' => 'outbound-routes.index', 'icon' => 'M20 20v-6h-6 M20 14c-3 4-7 5-11 2 M12 7H4 M7 4 4 7l3 3'],
        ]],
        ['label' => 'پاسخ‌گویی', 'items' => [
            ['label' => 'داخلی‌ها', 'route' => 'sip-extensions.index', 'active' => ['sip-extensions.*'], 'icon' => 'M7 3h10v18H7z M10 6h4 M10 17h4'],
            ['label' => 'تیم‌های پاسخ‌گویی', 'route' => 'teams.index', 'available' => config('voip.queues_enabled'), 'icon' => 'M4 18v-2a4 4 0 0 1 4-4h2 M16 12a4 4 0 0 1 4 4v2 M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M8 21h8'],
            ['label' => 'منوهای تماس', 'route' => 'ivr-menus.index', 'active' => ['ivr-menus.*'], 'icon' => 'M4 4h16v16H4z M8 8h2 M8 12h2 M8 16h2 M14 8h2 M14 12h2'],
        ]],
        ['label' => 'مدیریت', 'items' => [
            ['label' => 'درگاه‌های پرداخت', 'route' => 'admin.payment-gateways.index', 'active' => ['admin.payment-gateways.*'], 'icon' => 'M3 5h18v14H3z M3 9h18 M7 15h4'],
            ['label' => 'تخصیص سفارش‌ها', 'route' => 'admin.fulfillment.index', 'active' => ['admin.fulfillment.*'], 'icon' => 'M5 3h14v18H5z M8 7h8 M8 11h8 M8 15h4'],
            ['label' => 'رزرو شماره‌ها', 'route' => 'admin.reservations.index', 'active' => ['admin.reservations.*'], 'icon' => 'M5 3h14v18H5z M8 7h8 M8 11h8 M8 15h4'],
            ['label' => 'بررسی پرداخت‌ها', 'route' => 'admin.payments.index', 'active' => ['admin.payments.*'], 'icon' => 'M5 3h14v18H5z M8 7h8 M8 11h8 M8 15h4'],
            ['label' => 'پلن‌های ماهانه', 'route' => 'admin.plans.index', 'active' => ['admin.plans.*'], 'icon' => 'M4 4h16v16H4z M8 8h8 M8 12h8 M8 16h4'],
            ['label' => 'مشتریان', 'route' => 'admin.customers.index', 'active' => ['admin.customers.*'], 'icon' => 'M4 21V3h16v18 M8 7h8 M8 11h8 M8 15h8'],
            ['label' => 'کاربران', 'route' => 'users.index', 'icon' => 'M16 20H4v-2a6 6 0 0 1 12 0z M10 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M18 8a3 3 0 0 1 0 6 M19 20h2v-2a5 5 0 0 0-3-4.6'],
        ]],
    ] : [
        ['label' => 'نمای کلی', 'items' => [$overview, $live]],
        ['label' => 'خرید و پرداخت', 'items' => [
            ['label' => 'خرید شماره', 'route' => 'customer.numbers.index', 'active' => ['customer.numbers.*'], 'available' => config('commerce.catalog_enabled'), 'permission' => 'numbers.purchase', 'icon' => 'M4 7h16v14H4z M8 7V5a4 4 0 0 1 8 0v2'],
            ['label' => 'صورتحساب و خریدها', 'route' => 'customer.billing.index', 'active' => ['customer.billing.*', 'customer.orders.*', 'customer.payments.*'], 'permission' => 'billing.view', 'icon' => 'M5 3h14v18H5z M8 7h8 M8 11h8 M8 15h4'],
        ]],
        ['label' => 'شروع و راه‌اندازی', 'items' => [
            ['label' => 'افزودن خط', 'route' => 'customer.start', 'active' => ['customer.start', 'customer.setup.wizard', 'customer.setup.provider', 'customer.setup.number', 'customer.setup.numbers.*'], 'permission' => 'lines.view', 'icon' => 'M12 4v16 M4 12h16'],
        ]],
        ['label' => 'مدیریت تماس', 'items' => [
            ['label' => 'خط‌های من', 'route' => 'customer.lines.index', 'active' => ['customer.lines.*', 'customer.setup.lines', 'customer.setup.answer*', 'customer.setup.phone*'], 'permission' => 'lines.view', 'icon' => 'M4 6h16 M4 12h16 M4 18h16 M7 6v12'],
            ['label' => 'داخلی‌ها', 'route' => 'customer.extensions.index', 'active' => ['customer.extensions.*'], 'permission' => 'phones.manage', 'icon' => 'M7 3h10v18H7z M10 6h4 M10 17h4'],
            ['label' => 'منوهای تماس', 'route' => 'ivr-menus.index', 'active' => ['ivr-menus.*'], 'permission' => 'phones.manage', 'icon' => 'M4 4h16v16H4z M8 8h2 M8 12h2 M8 16h2 M14 8h2 M14 12h2'],
            ['label' => 'کتابخانه صوتی', 'route' => 'customer.media.index', 'active' => ['customer.media.*'], 'available' => $panelUser->hasPermission('phones.manage') || $panelUser->hasPermission('outbound.manage') || $panelUser->hasPermission('outbound.initiate'), 'icon' => 'M4 6h16v12H4z M8 12h2l2-3v6l2-3h2'],
            ['label' => 'تیم‌های پاسخ‌گویی', 'route' => 'teams.index', 'active' => ['teams.*'], 'available' => config('voip.queues_enabled'), 'permission' => 'phones.manage', 'icon' => 'M4 18v-2a4 4 0 0 1 4-4h2 M16 12a4 4 0 0 1 4 4v2 M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M8 21h8'],
            ['label' => 'وضعیت پاسخ‌گویی', 'route' => 'availability.index', 'available' => config('voip.queue_availability_visible') || $panelUser->sip_extension_id !== null, 'permission' => 'queues.work', 'icon' => 'M12 3a7 7 0 0 0-7 7v4l-2 2v2h18v-2l-2-2v-4a7 7 0 0 0-7-7z M9 21h6'],
        ]],
        ['label' => 'تماس خروجی', 'items' => [
            ['label' => 'تماس صوتی', 'route' => 'customer.audio-calls.index', 'active' => ['customer.audio-calls.*'], 'permission' => 'outbound.initiate', 'icon' => 'M4 10v4h4l5 4V6l-5 4H4 M16 9a4 4 0 0 1 0 6 M19 6a8 8 0 0 1 0 12'],
            ['label' => 'تماس دوطرفه', 'route' => 'customer.two-party.index', 'active' => ['customer.two-party.*'], 'permission' => 'outbound.initiate', 'icon' => 'M4 4h6v6H4z M14 14h6v6h-6z M7 14v3h3 M17 10V7h-3'],
        ]],
        ['label' => 'گزارش‌ها', 'items' => [['label' => 'نمای کلی گزارش‌ها', 'route' => 'reports.index', 'permission' => 'calls.view', 'icon' => $calls['icon']], $calls, $recordings, $recordingSettings]],
    ];
    $navigationSections[] = ['label' => 'توسعه‌دهندگان', 'items' => [
        ['label' => 'مستندات API', 'route' => 'api.docs', 'icon' => 'M8 6l-5 6 5 6 M16 6l5 6-5 6 M14 4l-4 16'],
    ]];
    $compactCustomerNav = $redesignedPortal && $panelUser instanceof \App\Models\Customer;
    if ($compactCustomerNav) {
        $preferredRoutes = [
            'dashboard' => 'داشبورد', 'live.index' => 'نمای زنده',
            'customer.lines.index' => 'خط‌های سازمانی', 'customer.extensions.index' => 'داخلی‌ها',
            'teams.index' => 'تیم‌ها و اپراتورها', 'ivr-menus.index' => 'منوهای صوتی IVR',
            'calls.index' => 'گزارش‌ها و تماس‌ها', 'recordings.index' => 'ضبط مکالمات',
            'customer.billing.index' => 'صورتحساب و تعرفه',
        ];
        $itemsByRoute = collect($navigationSections)->pluck('items')->flatten(1)->keyBy('route');
        $primaryItems = collect($preferredRoutes)->map(
            fn ($label, $route) => array_replace($itemsByRoute[$route], ['label' => $label]),
        )->values()->all();
        foreach ($navigationSections as &$section) {
            $section['items'] = array_filter($section['items'], fn ($item) => ! isset($preferredRoutes[$item['route']]));
        }
        unset($section);
    }
    $quickCreate = $panelUser->isAdmin() ? [
        ['label' => 'راه‌اندازی کامل خط', 'route' => 'admin.setup.index', 'anchor' => 'start'],
        ['label' => 'دروازه SIP جدید', 'route' => 'sip-gateways.create'],
        ['label' => 'افزودن موجودی شماره', 'route' => 'admin.inventory.create'],
        ['label' => 'منوی تماس جدید', 'route' => 'ivr-menus.index', 'anchor' => 'new-menu'],
    ] : ($panelUser->hasPermission('lines.view') ? [
        ['label' => 'افزودن خط', 'route' => 'customer.start'],
    ] : []);
    $currentLabel = trim($__env->yieldContent('title'));
    $breadcrumbs = [['label' => 'خانه', 'url' => $panelUser->homePath()]];
    if (! request()->routeIs('dashboard')) {
        foreach ($navigationSections as $section) {
            foreach ($section['items'] as $item) {
                if (request()->routeIs(...($item['active'] ?? [$item['route']]))) {
                    $breadcrumbs[] = ['label' => $section['label']];
                    $breadcrumbs[] = ['label' => $currentLabel ?: $item['label']];
                    break 2;
                }
            }
        }
        if (count($breadcrumbs) === 1) {
            $breadcrumbs[] = ['label' => $currentLabel ?: 'صفحه فعلی'];
        }
    }
    $recentNotifications = $panelUser->notifications()->latest()->limit(6)->get();
    $unreadNotificationCount = $panelUser->unreadNotifications()->count();
@endphp
<div class="min-h-screen lg:flex">
    <aside class="portal-sidebar sticky top-0 hidden h-screen w-[256px] shrink-0 flex-col bg-[#031B4E] text-white lg:flex">
        <a href="{{ $panelUser->homePath() }}" class="flex h-[84px] items-center gap-3 border-b border-white/10 px-6 text-xl font-black">
            @if ($redesignedPortal)
                <img class="portal-wordmark" src="{{ asset('assets/brand/blucom-wordmark.webp') }}" alt="بلوکام">
                <small class="portal-brand-caption">سامانه یکپارچه مدیریت ارتباطات و تماس</small>
            @else
            @include('shared.brand-mark')
            <span>بلوکام<small class="mt-0.5 block text-[10px] font-medium tracking-wide text-blue-100/60">پنل مدیریت تماس</small></span>
            @endif
        </a>
        <div class="sidebar-scroll min-h-0 flex-1 overflow-y-auto px-4 py-7">
            @if ($compactCustomerNav)
                @include('layouts.partials.compact-sidebar-nav', ['mobile' => false])
            @else
                @include('layouts.partials.sidebar-nav', ['mobile' => false])
            @endif
        </div>
        <details class="group relative border-t border-white/10 px-4 py-4">
            <summary class="menu-summary flex cursor-pointer items-center gap-3 rounded-xl px-2 py-2 transition hover:bg-white/10">
                <span class="grid size-9 shrink-0 place-items-center rounded-full bg-[#0069ff] text-sm font-black text-white">{{ mb_substr($panelUser->name, 0, 1) }}</span>
                <span class="min-w-0 flex-1"><span class="block truncate text-xs font-bold">{{ $panelUser->name }}</span><span class="mt-1 block truncate text-[10px] text-blue-100/55">{{ $panelUser->mobile ?: $panelUser->email ?: ($panelUser->isAdmin() ? 'مدیر' : 'اپراتور') }}</span></span>
                <svg aria-hidden="true" class="size-4 text-blue-100/60 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
            </summary>
            <div class="absolute bottom-full right-4 z-30 mb-2 w-[calc(100%-2rem)] overflow-hidden rounded-xl border border-slate-200 bg-white p-2 text-slate-800 shadow-[0_16px_40px_rgba(15,23,42,0.22)]">
                <div class="border-b border-slate-100 px-3 py-3"><p class="truncate text-sm font-bold">{{ $panelUser->name }}</p><p class="mt-1 truncate text-xs text-slate-500">{{ $panelUser->mobile ?: $panelUser->email }}</p></div>
                <form method="POST" action="{{ route(request()->attributes->get('customer_portal') ? 'customer.logout' : 'logout') }}">@csrf<button class="mt-2 flex w-full items-center gap-2 rounded-xl px-3 py-2.5 text-right text-sm font-bold text-red-600 transition hover:bg-red-50"><svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>خروج از حساب</button></form>
            </div>
        </details>
    </aside>
    <div class="min-w-0 flex-1">
        <header class="portal-header sticky top-0 z-20 flex min-h-[68px] items-center justify-between gap-3 border-b border-[#e2e8f0] bg-white px-4 sm:px-6 xl:px-10">
            <details class="portal-menu group shrink-0 lg:hidden">
                <summary aria-label="باز کردن فهرست" class="menu-summary grid size-9 cursor-pointer place-items-center rounded-xl border border-[#e2e8f0] text-[#475569] hover:bg-[#eef5ff]"><svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></summary>
                <div class="portal-drawer sidebar-scroll fixed inset-x-0 top-[68px] z-50 max-h-[calc(100vh-68px)] overflow-y-auto bg-[#031B4E] px-5 py-6 text-white shadow-xl">
                    <div class="mb-6 flex items-center gap-3">@include('shared.brand-mark', ['brandMarkClass' => 'size-9 shrink-0'])<span class="text-lg font-black">بلوکام</span></div>
                    @if ($compactCustomerNav)
                        @include('layouts.partials.compact-sidebar-nav', ['mobile' => true])
                    @else
                        @include('layouts.partials.sidebar-nav', ['mobile' => true])
                    @endif
                    <div class="mt-7 flex items-center justify-between gap-3 border-t border-white/10 pt-5"><div class="min-w-0"><p class="truncate text-sm font-bold">{{ $panelUser->name }}</p><p class="mt-1 truncate text-xs text-blue-100/55">{{ $panelUser->mobile ?: $panelUser->email }}</p></div><form method="POST" action="{{ route(request()->attributes->get('customer_portal') ? 'customer.logout' : 'logout') }}">@csrf<button class="rounded-xl border border-white/15 px-3 py-2 text-xs font-bold text-white hover:bg-white/10">خروج</button></form></div>
                </div>
            </details>
            @if ($redesignedPortal && $panelUser->hasPermission('calls.view'))
                <a class="portal-mobile-brand lg:hidden" href="{{ $panelUser->homePath() }}">تماس ابری</a>
                <form action="{{ route('calls.index') }}" method="GET" role="search" data-portal-search class="portal-search flex min-w-0 flex-1 items-center">
                    <label for="dashboard-phone-search" class="sr-only">جستجوی تماس با شماره تلفن</label>
                    <input id="dashboard-phone-search" name="phone" type="tel" dir="ltr" pattern="[+0-9]+" maxlength="32" required placeholder="شماره تماس مورد نظر خود را جستجو کنید ..." class="min-w-0 flex-1 rounded-lg border border-slate-200 px-2 py-2 text-xs placeholder:text-right">
                    <button type="submit" class="grid size-9 shrink-0 place-items-center rounded-lg border border-slate-200 text-blue-700" aria-label="جستجوی تماس">
                        <svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
                    </button>
                </form>
            @else
            <nav class="flex min-w-0 items-center gap-2 overflow-x-auto py-2" aria-label="مسیر فعلی">
                @foreach ($breadcrumbs as $index => $crumb)
                    @if ($index > 0)<svg aria-hidden="true" class="size-3.5 shrink-0 text-slate-300" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m7 4 6 6-6 6"/></svg>@endif
                    @if (isset($crumb['url']) && $index < count($breadcrumbs) - 1)
                        <a href="{{ $crumb['url'] }}" class="shrink-0 rounded-full bg-[#f1f5f9] px-3 py-1.5 text-[11px] font-semibold text-[#475569] transition hover:bg-[#eef5ff] hover:text-[#0069ff]">{{ $crumb['label'] }}</a>
                    @elseif ($index < count($breadcrumbs) - 1)
                        <span class="shrink-0 text-[11px] font-semibold text-slate-500">{{ $crumb['label'] }}</span>
                    @else
                        <span aria-current="page" class="portal-current-crumb shrink-0 rounded-full bg-[#eef5ff] px-3 py-1.5 text-[11px] font-bold text-[#0050d0]">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
            @endif
            <div class="portal-toolbar flex shrink-0 items-center gap-3">
                @if ($redesignedPortal)
                    <time class="portal-clock" data-portal-clock data-timezone="{{ config('voip.display_timezone', 'Asia/Tehran') }}" datetime="{{ now()->toIso8601String() }}">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="4" y="6" width="16" height="14" rx="2"/><path d="M4 11h16M8 3v5m8-5v5"/></svg>
                        <span>{{ now(config('voip.display_timezone', 'Asia/Tehran'))->format('Y/m/d H:i') }}</span>
                    </time>
                    <a class="portal-support" href="{{ route('contact') }}" aria-label="پشتیبانی" title="پشتیبانی">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 13v-2a8 8 0 0 1 16 0v5a4 4 0 0 1-4 4h-3M4 12h2a2 2 0 0 1 2 2v3H6a2 2 0 0 1-2-2zm16 0h-2a2 2 0 0 0-2 2v3h2a2 2 0 0 0 2-2z"/></svg>
                    </a>
                @endif
                @if (!$redesignedPortal && count($quickCreate))
                    <details class="group relative">
                        <summary class="portal-create menu-summary inline-flex h-9 cursor-pointer items-center gap-2 rounded-xl bg-[#0069ff] px-3 text-[11px] font-bold text-white shadow-[0_4px_12px_rgba(0,105,255,0.16)] transition hover:bg-[#0050d0] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0069ff] sm:px-4"><svg aria-hidden="true" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>ایجاد<svg aria-hidden="true" class="size-3 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg></summary>
                        <nav aria-label="ایجاد مورد جدید" class="absolute left-0 z-40 mt-3 w-48 rounded-xl border border-slate-200 bg-white p-1.5 text-right shadow-[0_16px_40px_rgba(15,23,42,0.16)]">
                            @foreach ($quickCreate as $action)
                                <a href="{{ route($action['route']).(isset($action['anchor']) ? '#'.$action['anchor'] : '') }}" class="block rounded-lg px-3 py-2.5 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-700 focus-visible:outline-2 focus-visible:outline-blue-600">{{ $action['label'] }}</a>
                            @endforeach
                        </nav>
                    </details>
                @endif
                <details class="portal-notifications group relative">
                    <summary aria-label="اعلان‌ها، {{ $unreadNotificationCount }} خوانده‌نشده" class="menu-summary relative grid size-9 cursor-pointer place-items-center rounded-xl border border-[#e2e8f0] bg-white text-[#475569] transition hover:border-[#bfd9ff] hover:bg-[#eef5ff] hover:text-[#0069ff] group-open:border-[#bfd9ff] group-open:bg-[#eef5ff] group-open:text-[#0069ff]">
                        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
                        @if ($unreadNotificationCount)<span class="absolute -left-1.5 -top-1.5 grid min-w-5 place-items-center rounded-full border-2 border-white bg-red-500 px-1 text-[10px] font-black leading-4 text-white">{{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}</span>@endif
                    </summary>
                    <div class="absolute left-0 z-40 mt-3 w-[min(23rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white text-right shadow-[0_18px_48px_rgba(15,23,42,0.18)]">
                        <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4"><div><h2 class="text-sm font-black text-slate-800">اعلان‌ها</h2><p class="mt-1 text-[11px] text-slate-500">{{ $unreadNotificationCount ? $unreadNotificationCount.' اعلان خوانده‌نشده' : 'همه اعلان‌ها خوانده شده‌اند' }}</p></div>@if ($unreadNotificationCount)<form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="shrink-0 rounded-lg px-2 py-1.5 text-[11px] font-bold text-blue-600 hover:bg-blue-50">خواندن همه</button></form>@endif</div>
                        <div class="max-h-80 overflow-y-auto">
                            @forelse ($recentNotifications as $notification)
                                @php($notificationData = $notification->data)
                                <div class="border-b border-slate-100 px-5 py-4 last:border-b-0 {{ $notification->read_at ? 'bg-white' : 'bg-blue-50/50' }}">
                                    <div class="flex items-start gap-3"><span class="mt-1.5 size-2 shrink-0 rounded-full {{ $notification->read_at ? 'bg-slate-200' : 'bg-blue-500' }}"></span><div class="min-w-0 flex-1">@if (!empty($notificationData['url']))<a href="{{ $notificationData['url'] }}" class="block text-sm font-bold leading-6 text-slate-800 hover:text-blue-700">{{ $notificationData['title'] ?? 'اعلان جدید' }}</a>@else<p class="text-sm font-bold leading-6 text-slate-800">{{ $notificationData['title'] ?? 'اعلان جدید' }}</p>@endif
                                    @if (!empty($notificationData['message']))<p class="mt-1 text-xs leading-5 text-slate-500">{{ $notificationData['message'] }}</p>@endif
                                    <div class="mt-3 flex items-center justify-between gap-3"><time class="text-[10px] text-slate-400">{{ $notification->created_at?->diffForHumans() }}</time>@unless($notification->read_at)<form method="POST" action="{{ route('notifications.read', $notification->id) }}">@csrf<button class="rounded-lg px-2 py-1 text-[10px] font-bold text-blue-600 hover:bg-blue-100">خواندم</button></form>@endunless</div></div></div>
                                </div>
                            @empty
                                <div class="px-6 py-10 text-center"><span class="mx-auto grid size-11 place-items-center rounded-full bg-slate-100 text-slate-400"><svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg></span><p class="mt-3 text-sm font-bold text-slate-700">اعلانی ندارید</p><p class="mt-1 text-xs text-slate-500">اعلان‌های جدید اینجا نمایش داده می‌شوند.</p></div>
                            @endforelse
                        </div>
                    </div>
                </details>
                @if ($redesignedPortal && count($quickCreate))
                    <a class="portal-add-line" href="{{ route($quickCreate[0]['route']).(isset($quickCreate[0]['anchor']) ? '#'.$quickCreate[0]['anchor'] : '') }}">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 5v14M5 12h14"/></svg>
                        <span>افزودن خط یا شماره</span>
                    </a>
                @endif
            </div>
        </header>
        <main class="portal-main mx-auto max-w-[1280px] p-4 sm:p-6 xl:p-10">
            @if (session('status'))<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-800" role="status">{{ session('status') }}</div>@endif
            @if ($errors->any())<div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-800" role="alert"><p class="font-bold">لطفاً موارد زیر را بررسی کنید:</p><ul class="mt-2 list-disc space-y-1 pr-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @if (request()->attributes->get('customer_portal') && session()->has('impersonator_id'))
                <div role="status" class="mb-5 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm">
                    شما به‌عنوان {{ auth()->user()->name }} وارد پنل مشتری شده‌اید.
                    <form method="POST" action="{{ route('customer.logout') }}" class="inline">@csrf<button class="font-bold underline">پایان ورود به‌جای مشتری</button></form>
                </div>
            @endif
            @yield('before-content')
            @yield('content')
        </main>
        @if ($redesignedPortal)
            @include('layouts.partials.portal-mobile-nav')
        @endif
    </div>
</div>
@if(request()->attributes->get('customer_portal') && ($panelUser->hasPermission('phones.manage') || $panelUser->hasPermission('outbound.manage') || $panelUser->hasPermission('outbound.initiate')))
    @include('media-library.picker')
@endif
</body>
</html>
