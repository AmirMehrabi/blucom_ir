<nav class="portal-mobile-nav lg:hidden" aria-label="دسترسی سریع">
    @foreach ([$overview, $calls, $live, $recordings] as $item)
        @if ($panelUser->hasPermission($item['permission']))
            <a href="{{ route($item['route']) }}" @if(request()->routeIs(...($item['active'] ?? [$item['route']]))) aria-current="page" @endif>
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $item['icon'] }}"/></svg>
                <span>{{ $item['label'] }}</span>
            </a>
        @endif
    @endforeach
</nav>
