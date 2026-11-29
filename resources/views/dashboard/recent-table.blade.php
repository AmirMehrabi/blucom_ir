<div class="hidden overflow-x-auto md:block">
    <table class="w-full text-right text-xs">
        <thead class="text-[11px] text-slate-600">
            <tr>
                <th scope="col" class="px-4 py-3">زمان</th>
                <th scope="col" class="px-4 py-3">مخاطب و جهت</th>
                <th scope="col" class="px-4 py-3">خط / پاسخ‌دهنده</th>
                <th scope="col" class="px-4 py-3">وضعیت تماس</th>
                <th scope="col" class="px-4 py-3">مدت</th>
                <th scope="col" class="px-4 py-3"><span class="sr-only">جزئیات و صدای تماس</span></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($s['recentCalls']->take(5) as $call)
                @php
                    $incoming = $call->direction === 'inbound';
                    $duration = max(0, $call->billable_seconds);
                @endphp
                <tr>
                    <td class="whitespace-nowrap px-4"><bdi>{{ $call->started_at->setTimezone($s['window']['timezone'])->format($period === 'daily' ? 'H:i:s' : 'm/d H:i') }}</bdi></td>
                    <td class="whitespace-nowrap px-4">
                        <span @class(['text-emerald-700' => $incoming, 'text-blue-700' => !$incoming]) aria-hidden="true">{{ $incoming ? '↙' : '↗' }}</span>
                        <span class="sr-only">{{ $incoming ? 'ورودی' : 'خروجی' }}</span>
                        <bdi dir="ltr" class="font-bold">{{ ($incoming ? $call->source_number : $call->destination_number) ?: '—' }}</bdi>
                    </td>
                    <td class="px-4">
                        <strong>{{ $call->sipNumber?->label ?: $call->sipNumber?->number ?: '—' }}</strong>
                        <small class="block text-slate-500">{{ $call->callQueue?->name ?: $call->sipExtension?->display_name ?: $call->sipExtension?->extension }}</small>
                    </td>
                    <td class="whitespace-nowrap px-4">@include('dashboard.call-status')</td>
                    <td class="whitespace-nowrap px-4"><bdi>{{ sprintf('%02d:%02d', intdiv($duration, 60), $duration % 60) }}</bdi></td>
                    <td class="px-4">
                        <a href="{{ route('calls.show', $call) }}" class="whitespace-nowrap font-bold text-blue-700">جزئیات ←</a>
                        @if ($canViewRecordings)
                            @foreach ($call->recordings as $recording)
                                @include('dashboard.recording-action')
                            @endforeach
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
