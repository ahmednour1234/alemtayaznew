@extends('admin.layouts.app')
@section('title', 'تقارير السوشيال')
@section('content')

<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div>
        <h2 class="text-xl font-bold text-slate-800">تقارير السوشيال — Meta (فيسبوك وانستجرام)</h2>
        <p class="text-xs text-slate-400 mt-1">
            آخر مزامنة: {{ $lastSync ? $lastSync->diffForHumans() . ' (' . $lastSync->format('Y-m-d H:i') . ')' : 'لم تتم بعد' }}
        </p>
    </div>
    @if($configured || $leadsReady)
    <form method="POST" action="{{ route('admin.marketing.social.sync') }}">
        @csrf
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-5 py-2.5 rounded-lg">مزامنة الآن</button>
    </form>
    @endif
</div>

@if(! $configured)
<div class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-5 text-sm text-amber-900 leading-relaxed">
    <p class="font-bold mb-2">الربط مع Meta لسه مش مضبوط</p>
    <p>حط القيم دي في ملف <code dir="ltr">.env</code> على السيرفر، وبعدها شغّل <code dir="ltr">php artisan config:clear</code>:</p>
    <pre dir="ltr" class="bg-white border border-amber-200 rounded-lg p-3 mt-2 text-xs text-left overflow-x-auto">META_ACCESS_TOKEN=...        # System User token (ads_read, leads_retrieval, pages_read_engagement)
META_AD_ACCOUNT_ID=123456789  # رقم الحساب الإعلاني بدون act_
META_PAGE_ID=...              # صفحة فيسبوك (لسحب Leads الفورمات)
META_PAGE_TOKEN=...           # Page access token للصفحة دي</pre>
</div>
@elseif(! $leadsReady)
<div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-5 text-xs text-slate-600">
    سحب Leads فورمات الإعلانات متوقف — ضيف <code dir="ltr">META_PAGE_ID</code> و <code dir="ltr">META_PAGE_TOKEN</code> في <code dir="ltr">.env</code>.
</div>
@endif

{{-- الفترة --}}
<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-5 flex flex-wrap items-end gap-3">
    <label class="text-xs text-slate-500">من
        <input type="date" name="from" value="{{ $from->toDateString() }}" class="block border border-slate-300 rounded-lg px-3 py-2 text-sm mt-1">
    </label>
    <label class="text-xs text-slate-500">إلى
        <input type="date" name="to" value="{{ $to->toDateString() }}" class="block border border-slate-300 rounded-lg px-3 py-2 text-sm mt-1">
    </label>
    <button class="bg-slate-800 text-white text-sm font-bold px-5 py-2 rounded-lg">عرض</button>
</form>

{{-- الإجماليات --}}
@php
    $cpl = $totals['system_leads'] ? $totals['spend'] / $totals['system_leads'] : null;
    $cpc = $totals['contracts'] ? $totals['spend'] / $totals['contracts'] : null;
@endphp
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-5">
    <div class="bg-white rounded-xl shadow-sm p-4"><p class="text-xs text-slate-400">الصرف</p><p class="text-xl font-bold">{{ number_format($totals['spend'], 0) }} <span class="text-xs text-slate-400">ر.س</span></p></div>
    <div class="bg-white rounded-xl shadow-sm p-4"><p class="text-xs text-slate-400">الظهور</p><p class="text-xl font-bold">{{ number_format($totals['impressions']) }}</p></div>
    <div class="bg-white rounded-xl shadow-sm p-4"><p class="text-xs text-slate-400">الضغطات</p><p class="text-xl font-bold">{{ number_format($totals['clicks']) }}</p></div>
    <div class="bg-blue-50 rounded-xl p-4"><p class="text-xs text-blue-500">Leads في السيستم</p><p class="text-xl font-bold text-blue-700">{{ number_format($totals['system_leads']) }}</p><p class="text-[11px] text-blue-400">المنصّة: {{ number_format($totals['platform_leads']) }}</p></div>
    <div class="bg-green-50 rounded-xl p-4"><p class="text-xs text-green-600">عقود</p><p class="text-xl font-bold text-green-700">{{ number_format($totals['contracts']) }}</p></div>
    <div class="bg-amber-50 rounded-xl p-4"><p class="text-xs text-amber-600">تكلفة العقد</p><p class="text-xl font-bold text-amber-700">{{ $cpc ? number_format($cpc, 0) : '—' }}</p><p class="text-[11px] text-amber-500">تكلفة الـ Lead: {{ $cpl ? number_format($cpl, 1) : '—' }}</p></div>
</div>

{{-- لكل حملة --}}
<div class="bg-white rounded-xl shadow-sm overflow-x-auto border border-slate-100">
    <table class="w-full text-sm text-right">
        <thead class="bg-slate-50 text-xs text-slate-500">
            <tr>
                <th class="px-4 py-3 font-medium">الحملة</th>
                <th class="px-4 py-3 font-medium">الصرف</th>
                <th class="px-4 py-3 font-medium">الظهور</th>
                <th class="px-4 py-3 font-medium">الضغطات</th>
                <th class="px-4 py-3 font-medium">CTR</th>
                <th class="px-4 py-3 font-medium">Leads المنصّة</th>
                <th class="px-4 py-3 font-medium">Leads السيستم</th>
                <th class="px-4 py-3 font-medium">العقود</th>
                <th class="px-4 py-3 font-medium">تكلفة الـ Lead</th>
                <th class="px-4 py-3 font-medium">تكلفة العقد</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($rows as $r)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-medium text-slate-800">
                    @if($r->campaign)
                    <a href="{{ route('admin.marketing.campaigns.show', $r->campaign) }}" class="hover:text-blue-600">{{ $r->name }}</a>
                    @else {{ $r->name }} @endif
                </td>
                <td class="px-4 py-3">{{ number_format($r->spend, 0) }}</td>
                <td class="px-4 py-3">{{ number_format($r->impressions) }}</td>
                <td class="px-4 py-3">{{ number_format($r->clicks) }}</td>
                <td class="px-4 py-3">{{ $r->ctr }}%</td>
                <td class="px-4 py-3">{{ $r->platform_leads }}</td>
                <td class="px-4 py-3 font-bold text-blue-700">{{ $r->system_leads }}</td>
                <td class="px-4 py-3 font-bold text-green-700">{{ $r->contracts }}</td>
                <td class="px-4 py-3">{{ $r->cost_per_lead !== null ? number_format($r->cost_per_lead, 1) : '—' }}</td>
                <td class="px-4 py-3 font-bold">{{ $r->cost_per_contract !== null ? number_format($r->cost_per_contract, 0) : '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="10" class="px-4 py-10 text-center text-slate-400">مفيش بيانات للفترة دي{{ $configured ? ' — جرّب «مزامنة الآن».' : '.' }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- الصرف اليومي --}}
@if($daily->isNotEmpty())
@php $maxSpend = max(1, (float) $daily->max('spend')); @endphp
<div class="bg-white rounded-xl shadow-sm p-5 mt-5">
    <p class="text-sm font-bold text-slate-700 mb-4">الصرف اليومي</p>
    <div class="flex items-end gap-1 h-40" dir="ltr">
        @foreach($daily as $d)
        <div class="flex-1 bg-blue-500/80 hover:bg-blue-600 rounded-t"
             style="height: {{ max(2, $d->spend / $maxSpend * 100) }}%"
             title="{{ \Carbon\Carbon::parse($d->date)->format('m-d') }} — {{ number_format($d->spend, 0) }} ر.س · {{ $d->leads }} Lead"></div>
        @endforeach
    </div>
    <div class="flex justify-between text-[11px] text-slate-400 mt-1" dir="ltr">
        <span>{{ $from->format('m-d') }}</span><span>{{ $to->format('m-d') }}</span>
    </div>
</div>
@endif

<p class="text-xs text-slate-400 mt-4 leading-relaxed">
    «Leads المنصّة» = حسب Meta. «Leads السيستم» = اللي دخلت قايمة العملاء المحتملين من الحملة دي.
    العقود = عقود العملاء اللي جم من Leads الحملة. الحملات بتتعمل في «الحملات» تلقائياً أول مزامنة — حدّد لها الفرع من هناك علشان Leads الفورم تروح للفرع الصح.
</p>
@endsection
