@include('layouts.partials.sidebar-nav', [
    'navigationSections' => [['label' => 'منوی اصلی', 'items' => $primaryItems]],
    'hideSectionLabels' => true,
])
<details class="portal-sidebar-more">
    <summary>گزینه‌های بیشتر</summary>
    @include('layouts.partials.sidebar-nav')
</details>
