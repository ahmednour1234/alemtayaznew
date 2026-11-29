@php
    $admin = auth('admin')->user();
    $openSettings   = request()->routeIs(['admin.branches.*', 'admin.cities.*', 'admin.settings.*', 'admin.nationalities.*', 'admin.airports.*']);
    $openFinance    = request()->routeIs(['admin.income-types.*','admin.expense-types.*','admin.incomes.*','admin.expenses.*','admin.transfers.*','admin.reports.branch-statement','admin.reports.branch-statement.export','admin.reports.income-statement','admin.reports.income-statement.export','admin.reports.type-breakdown','admin.reports.type-breakdown.excel','admin.reports.type-breakdown.pdf']);
    $openAccounting = request()->routeIs(['admin.income-types.*', 'admin.expense-types.*']);
    $openMoney      = request()->routeIs(['admin.incomes.*', 'admin.expenses.*', 'admin.transfers.*']);
    $openReports    = request()->routeIs(['admin.reports.*']);
    $openPeople     = request()->routeIs(['admin.clients.*', 'admin.agents.*']);
    $openWorkers    = request()->routeIs(['admin.workers.*']);
    $openContracts  = request()->routeIs(['admin.contracts.*', 'admin.reports.contracts-*']);
    $openCReps      = request()->routeIs(['admin.reports.contracts-*']);
    $openMarketing  = request()->routeIs(['admin.marketing.*']);
    $openComplaints = request()->routeIs(['admin.complaints.*']);
    $openST         = request()->routeIs(['admin.sponsorship-transfers.*']);
    $openOperations = request()->routeIs(['admin.housing-assignments.*', 'admin.housing-visits.*', 'admin.trips.*', 'admin.calendar.*', 'admin.reports.housing-rentals', 'admin.reports.housing-settlements']);
    $openOpsReports = request()->routeIs(['admin.reports.housing-rentals', 'admin.reports.housing-settlements', 'admin.housing-visits.reports', 'admin.calendar.index']);
    // Permission helper (arrow fn auto-captures $admin)
    $can = fn(string $perm) => $admin->isSuperAdmin() || $admin->hasPermission($perm);
    // Section group visibility
    $showSettingsGroup   = $can('branches.view')||$can('nationalities.view')||$can('airports.view')||$can('housings.view')||$can('roles.manage')||$can('admins.manage')||$can('income-types.view')||$can('expense-types.view');
    $showFinanceGroup    = $can('incomes.view')||$can('expenses.view')||$can('transfers.view')||$can('reports.view')||$can('income-types.view')||$can('expense-types.view')||$can('reports.branch-statement')||$can('reports.income-statement');
    $showPeopleGroup     = $can('clients.view')||$can('agents.view');
    $showMarketingGroup  = $can('campaigns.view')||$can('leads.view')||$can('website-leads.view')||$can('marketing.reports.view')||$can('calendar.view')||$can('banners.view');
    $showComplaintsGroup = $can('complaints.view');
    $showOpsGroup        = $can('trips.view')||$can('housing-assignments.view')||$can('housing-visits.view')||$can('housing-visits.reports')||$can('calendar.view')||$can('housing-rentals.reports')||$can('housing-settlements.reports');
    $showSTGroup         = $can('sponsorship-transfers.view');
    $showWorkersGroup    = $can('workers.view')||$can('workers.create');
    $showContractsGroup  = $can('contracts.view');
    $openHR              = request()->routeIs('admin.hr.*');
    $showHRGroup         = $can('employees.view')||$can('employee-documents.view')||$can('employee-leaves.view')||$can('employee-insurances.view');
@endphp

<div x-data="{
        s: {{ $openSettings   ? 'true' : 'false' }},
        f: {{ $openFinance    ? 'true' : 'false' }},
        a: {{ $openAccounting ? 'true' : 'false' }},
        m: {{ $openMoney      ? 'true' : 'false' }},
        r: {{ $openReports    ? 'true' : 'false' }},
        p: {{ $openPeople     ? 'true' : 'false' }},
        w: {{ $openWorkers    ? 'true' : 'false' }},
        c: {{ $openContracts  ? 'true' : 'false' }},
        cr: {{ $openCReps     ? 'true' : 'false' }},
        mk: {{ $openMarketing ? 'true' : 'false' }},
        cp: {{ $openComplaints ? 'true' : 'false' }},
        op: {{ $openOperations ? 'true' : 'false' }},
        opr: {{ $openOpsReports ? 'true' : 'false' }},
        st: {{ $openST ? 'true' : 'false' }},
        hr: {{ $openHR ? 'true' : 'false' }}
     }"
     style="display:flex;flex-direction:column;height:100%;overflow:hidden;">

    {{-- Logo --}}
    <div style="flex-shrink:0;display:flex;align-items:center;justify-content:center;
                padding:12px 16px;border-bottom:1px solid rgba(255,255,255,.08);">
        <img src="{{ asset('1759760768-33.png') }}" alt="{{ __('nav.company') }}"
             style="height:46px;max-width:190px;object-fit:contain;">
    </div>

    {{-- Scrollable nav --}}
    <nav style="flex:1;overflow-y:auto;overflow-x:hidden;padding:10px 8px 8px;
                scrollbar-width:thin;scrollbar-color:#1e293b transparent;">

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
           style="display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;
                  text-decoration:none;font-size:13px;font-weight:500;margin-bottom:6px;
                  {{ request()->routeIs('admin.dashboard') ? 'color:#1a2744;background:var(--primary);' : 'color:#c8d4e3;background:transparent;' }}"
           onmouseover="if(!this.dataset.active){this.style.background='rgba(255,255,255,.06)';this.style.color='#e2e8f0';}"
           onmouseout="if(!this.dataset.active){this.style.background='transparent';this.style.color='#94a3b8';}"
           {{ request()->routeIs('admin.dashboard') ? 'data-active=1' : '' }}>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            {{ __('nav.dashboard') }}
        </a>

        {{-- الأمن والتدقيق: مخفي من القائمة الجانبية (لا يزال يعمل عبر الروابط المباشرة) --}}
        @if(false && $can('security-logs.view'))
        {{-- Section label: الأمن والتدقيق --}}
        <div style="padding:10px 10px 4px;margin-top:4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('nav.security.group') }}</p>
        </div>
        <div x-data="{ sec: {{ request()->routeIs('admin.security.*') ? 'true' : 'false' }} }" style="margin-bottom:1px;">
            <button @click="sec=!sec"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;
                           border-radius:8px;border:none;cursor:pointer;text-align:right;
                           font-family:Cairo,sans-serif;font-size:13px;font-weight:600;background:transparent;"
                    :style="{ color: sec ? '#e2e8f0' : '#c8d4e3', background: sec ? 'rgba(255,255,255,.05)' : 'transparent' }">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                <span style="flex:1;">{{ __('nav.security.group') }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     style="flex-shrink:0;transition:transform .25s;" :style="{ transform: sec ? 'rotate(180deg)' : 'none' }">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            <div x-show="sec" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                @php $secItems = [
                    ['r'=>'admin.security.incidents',          'l'=>__('nav.security.incidents')],
                    ['r'=>'admin.security.access-logs',        'l'=>__('nav.security.access_logs')],
                    ['r'=>'admin.security.failed-logins',      'l'=>__('nav.security.failed')],
                    ['r'=>'admin.security.export-logs',        'l'=>__('nav.security.exports')],
                    ['r'=>'admin.security.permission-changes', 'l'=>__('nav.security.permissions')],
                ] @endphp
                @foreach($secItems as $it)
                    @php $on = request()->routeIs($it['r']); @endphp
                    <a href="{{ route($it['r']) }}"
                       style="display:flex;align-items:center;gap:9px;padding:7px 10px;margin:1px 0;
                              border-radius:7px;text-decoration:none;font-size:12.5px;
                              {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <circle cx="12" cy="12" r="3"/><path d="M3 12h3m12 0h3M12 3v3m0 12v3"/>
                        </svg>
                        {{ $it['l'] }}
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        @if($showContractsGroup)
        {{-- Section label: {{ __('nav.contracts.group') }} --}}
        <div style="padding:10px 10px 4px;margin-top:4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('nav.contracts.group') }}</p>
        </div>

        {{-- -- GROUP: Contracts -- --}}
        <div style="margin-bottom:1px;">
            <button @click="c=!c"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;
                           border-radius:8px;border:none;cursor:pointer;text-align:right;
                           font-family:Cairo,sans-serif;font-size:13px;font-weight:600;
                           transition:background .15s,color .15s;"
                    :style="{ color: c ? '#e2e8f0' : '#c8d4e3', background: c ? 'rgba(255,255,255,.05)' : 'transparent' }"
                    @mouseenter="$el.style.background='rgba(255,255,255,.06)';$el.style.color='#e2e8f0';"
                    @mouseleave="$el.style.background=c?'rgba(255,255,255,.05)':'transparent';$el.style.color=c?'#e2e8f0':'#c8d4e3';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 9.414V19a2 2 0 01-2 2z"/>
                </svg>
                <span style="flex:1;">{{ __('nav.contracts.group') }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     style="flex-shrink:0;transition:transform .25s;" :style="{ transform: c ? 'rotate(180deg)' : 'none' }">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            <div x-show="c" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                @php
                    $_su   = Auth::guard('admin')->user();
                    $_sdept = $_su->department;
                    $sidebarCanCreate = ($_su->isSuperAdmin() || $_su->hasPermission('contracts.create'))
                                     && ! in_array($_sdept, ['accounts', 'accountant', 'coordination']);
                    $contractItems = array_filter([
                        ['r'=>'admin.contracts.index',  'p'=>'admin.contracts.index',  'l'=>__('nav.contracts.list'),    'd'=>'M4 6h16M4 10h16M4 14h8'],
                        $sidebarCanCreate ? ['r'=>'admin.contracts.create', 'p'=>'admin.contracts.create', 'l'=>__('nav.contracts.add'), 'd'=>'M12 5v14M5 12h14'] : null,
                    ]);
                @endphp
                @foreach($contractItems as $it)
                    @php $on = request()->routeIs($it['p']); @endphp
                    <a href="{{ route($it['r']) }}"
                       style="display:flex;align-items:center;gap:9px;padding:7px 10px;margin:1px 0;
                              border-radius:7px;text-decoration:none;font-size:12.5px;
                              {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                       onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                       onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                       {{ $on ? 'data-on=1' : '' }}>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <path d="{{ $it['d'] }}"/>
                        </svg>
                        {{ $it['l'] }}
                    </a>
                @endforeach

                {{-- -- {{ __('nav.contracts.reports') }} (sub-dropdown) – permission-filtered -- --}}
                @php
                    $_crAll = [
                        ['r'=>'admin.reports.contracts-stats',    'perm'=>'reports.contracts-stats',    'l'=>__('nav.contracts.stats'), 'd'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                        ['r'=>'admin.reports.contracts-received', 'perm'=>'reports.contracts-received', 'l'=>__('nav.contracts.received'),  'd'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['r'=>'admin.reports.contracts-delayed',  'perm'=>'reports.contracts-delayed',  'l'=>__('nav.contracts.delayed'),   'd'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ];
                    $_crVisible = array_filter($_crAll, fn($it) => $_su->isSuperAdmin() || $_su->hasPermission($it['perm']));
                @endphp
                @if(count($_crVisible))
                <div style="margin-top:4px;">
                    <button @click="cr=!cr"
                            style="width:100%;display:flex;align-items:center;gap:9px;padding:7px 10px;
                                   border-radius:7px;border:none;cursor:pointer;text-align:right;
                                   font-family:Cairo,sans-serif;font-size:12.5px;font-weight:600;
                                   transition:background .15s,color .15s;"
                            :style="{ color: cr ? 'var(--primary)' : '#c8d4e3', background: cr ? 'rgba(96,165,250,.08)' : 'transparent' }"
                            @mouseenter="$el.style.background='rgba(255,255,255,.05)';$el.style.color='#cbd5e1';"
                            @mouseleave="$el.style.background=cr?'rgba(var(--primary-rgb),.12)':'transparent';$el.style.color=cr?'var(--primary)':'#c8d4e3';">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span style="flex:1;">{{ __('nav.contracts.reports') }}</span>
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                             style="flex-shrink:0;transition:transform .25s;" :style="{ transform: cr ? 'rotate(180deg)' : 'none' }">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="cr" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                        @foreach($_crVisible as $it)
                            @php $on = request()->routeIs($it['r']); @endphp
                            <a href="{{ route($it['r']) }}"
                               style="display:flex;align-items:center;gap:8px;padding:6px 10px;margin:1px 0;
                                      border-radius:6px;text-decoration:none;font-size:12px;
                                      {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                               onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                               onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                               {{ $on ? 'data-on=1' : '' }}>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;"><path d="{{ $it['d'] }}"/></svg>
                                {{ $it['l'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        @if($showSTGroup)
        {{-- Section label: {{ __('nav.sponsorship.group') }} --}}
        <div style="padding:10px 10px 4px;margin-top:4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('nav.sponsorship.group') }}</p>
        </div>

        {{-- -- GROUP: {{ __('nav.sponsorship.group') }} -- --}}
        <div style="margin-bottom:1px;">
            <button @click="st=!st"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;
                           border-radius:8px;border:none;cursor:pointer;text-align:right;
                           font-family:Cairo,sans-serif;font-size:13px;font-weight:600;
                           transition:background .15s,color .15s;"
                    :style="{ color: st ? '#e2e8f0' : '#c8d4e3', background: st ? 'rgba(255,255,255,.05)' : 'transparent' }"
                    @mouseenter="$el.style.background='rgba(255,255,255,.06)';$el.style.color='#e2e8f0';"
                    @mouseleave="$el.style.background=st?'rgba(255,255,255,.05)':'transparent';$el.style.color=st?'#e2e8f0':'#c8d4e3';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span style="flex:1;">{{ __('nav.sponsorship.group') }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     style="flex-shrink:0;transition:transform .25s;" :style="{ transform: st ? 'rotate(180deg)' : 'none' }">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            <div x-show="st" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                @php $stItems = [
                    ['r'=>'admin.sponsorship-transfers.index',   'p'=>'admin.sponsorship-transfers.index',   'l'=>__('nav.sponsorship.list'),    'perm'=>'sponsorship-transfers.view',
                     'd'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['r'=>'admin.sponsorship-transfers.reports', 'p'=>'admin.sponsorship-transfers.reports', 'l'=>__('nav.sponsorship.reports'), 'perm'=>'sponsorship-transfers.view',
                     'd'=>'M3 3v18h18 M7 14l4-4 4 4 5-5'],
                ] @endphp
                @foreach($stItems as $it)
                    @if($can($it['perm']))
                    @php $on = request()->routeIs($it['p']); @endphp
                    <a href="{{ route($it['r']) }}"
                       style="display:flex;align-items:center;gap:9px;padding:7px 10px;margin:1px 0;
                              border-radius:7px;text-decoration:none;font-size:12.5px;
                              {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                       onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                       onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                       {{ $on ? 'data-on=1' : '' }}>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <path d="{{ $it['d'] }}"/>
                        </svg>
                        {{ $it['l'] }}
                    </a>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        @if($showOpsGroup)
        {{-- Section label: {{ __('nav.housing.group') }} --}}
        <div style="padding:10px 10px 4px;margin-top:4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('nav.housing.group') }}</p>
        </div>

        {{-- -- GROUP: {{ __('nav.housing.group') }} -- --}}
        <div style="margin-bottom:1px;">
            <button @click="op=!op"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;
                           border-radius:8px;border:none;cursor:pointer;text-align:right;
                           font-family:Cairo,sans-serif;font-size:13px;font-weight:600;
                           transition:background .15s,color .15s;"
                    :style="{ color: op ? '#e2e8f0' : '#c8d4e3', background: op ? 'rgba(255,255,255,.05)' : 'transparent' }"
                    @mouseenter="$el.style.background='rgba(255,255,255,.06)';$el.style.color='#e2e8f0';"
                    @mouseleave="$el.style.background=op?'rgba(255,255,255,.05)':'transparent';$el.style.color=op?'#e2e8f0':'#c8d4e3';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/>
                </svg>
                <span style="flex:1;">{{ __('nav.housing.group') }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     style="flex-shrink:0;transition:transform .25s;" :style="{ transform: op ? 'rotate(180deg)' : 'none' }">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            <div x-show="op" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                @php $opItems = [
                    ['r'=>'admin.trips.index',                'p'=>'admin.trips.*',                'l'=>__('nav.housing.trips'),   'perm'=>'trips.view',
                     'd'=>'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064'],
                    ['r'=>'admin.housing-assignments.index',  'p'=>'admin.housing-assignments.*',  'l'=>__('nav.housing.assignments'), 'perm'=>'housing-assignments.view',
                     'd'=>'M3 21h18M3 7l9-4 9 4M4 7v14h16V7M9 21V11h6v10'],
                    ['r'=>'admin.housing-visits.index',       'p'=>'admin.housing-visits.index',    'l'=>__('nav.housing.visits'), 'perm'=>'housing-visits.view',
                     'd'=>'M3 21h18M3 7l9-4 9 4M4 7v14h16V7M8 13h8M8 17h5'],
                ] @endphp
                @foreach($opItems as $it)
                    @if($can($it['perm']))
                    @php $on = request()->routeIs($it['p']); @endphp
                    <a href="{{ route($it['r']) }}"
                       style="display:flex;align-items:center;gap:9px;padding:7px 10px;margin:1px 0;
                              border-radius:7px;text-decoration:none;font-size:12.5px;
                              {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                       onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                       onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                       {{ $on ? 'data-on=1' : '' }}>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <path d="{{ $it['d'] }}"/>
                        </svg>
                        {{ $it['l'] }}
                    </a>
                    @endif
                @endforeach

                @if($can('housing-rentals.reports') || $can('housing-settlements.reports') || $can('housing-visits.reports') || $can('calendar.view'))
                {{-- SUB: تقارير الإسكان --}}
                <div style="margin-bottom:1px;margin-top:4px;">
                    <button @click="opr=!opr"
                            style="width:100%;display:flex;align-items:center;gap:9px;padding:7px 10px;
                                   border-radius:7px;border:none;cursor:pointer;text-align:right;
                                   font-family:Cairo,sans-serif;font-size:12.5px;font-weight:600;
                                   transition:background .15s,color .15s;"
                            :style="{ color: opr ? '#cbd5e1' : '#c8d4e3', background: opr ? 'rgba(255,255,255,.04)' : 'transparent' }"
                            @mouseenter="$el.style.background='rgba(255,255,255,.05)';$el.style.color='#cbd5e1';"
                            @mouseleave="$el.style.background=opr?'rgba(255,255,255,.04)':'transparent';$el.style.color=opr?'#cbd5e1':'#c8d4e3';">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                        <span style="flex:1;">{{ __('nav.housing.reports') }}</span>
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                             style="flex-shrink:0;transition:transform .25s;" :style="{ transform: opr ? 'rotate(180deg)' : 'none' }">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="opr" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                        @php $opsRepItems = [
                            ['r'=>'admin.calendar.index',             'p'=>'admin.calendar.*',             'l'=>__('nav.housing.calendar'),               'perm'=>'calendar.view',
                             'd'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                            ['r'=>'admin.housing-visits.reports',     'p'=>'admin.housing-visits.reports', 'l'=>__('nav.housing.visits_report'),    'perm'=>'housing-visits.reports',
                             'd'=>'M9 17v-2m3 2v-4m3 4v-6M5 21h14a2 2 0 002-2V8l-5-5H7a2 2 0 00-2 2v14a2 2 0 002 2z'],
                            ['r'=>'admin.reports.housing-rentals',    'p'=>'admin.reports.housing-rentals',    'l'=>__('nav.housing.rented_report'), 'perm'=>'housing-rentals.reports',
                             'd'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                            ['r'=>'admin.reports.housing-settlements','p'=>'admin.reports.housing-settlements','l'=>__('nav.housing.settle_report'),      'perm'=>'housing-settlements.reports',
                             'd'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                        ] @endphp
                        @foreach($opsRepItems as $it)
                            @if($can($it['perm']))
                            @php $on = request()->routeIs($it['p']); @endphp
                            <a href="{{ route($it['r']) }}"
                               style="display:flex;align-items:center;gap:8px;padding:6px 10px;margin:1px 0;
                                      border-radius:6px;text-decoration:none;font-size:12px;
                                      {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                               onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                               onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                               {{ $on ? 'data-on=1' : '' }}>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;"><path d="{{ $it['d'] }}"/></svg>
                                {{ $it['l'] }}
                            </a>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        @if($showFinanceGroup)
        {{-- Section label: {{ __('nav.finance.group') }} --}}
        <div style="padding:10px 10px 4px;margin-top:4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('nav.finance.group') }}</p>
        </div>

        {{-- -- OUTER: {{ __('nav.finance.management') }} -- --}}
        <div style="margin-bottom:1px;">
            <button @click="f=!f"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;
                           border-radius:8px;border:none;cursor:pointer;text-align:right;
                           font-family:Cairo,sans-serif;font-size:13px;font-weight:700;
                           transition:background .15s,color .15s;"
                    :style="{ color: f ? '#e2e8f0' : '#c8d4e3', background: f ? 'rgba(255,255,255,.07)' : 'transparent' }"
                    @mouseenter="$el.style.background='rgba(255,255,255,.07)';$el.style.color='#e2e8f0';"
                    @mouseleave="$el.style.background=f?'rgba(255,255,255,.07)':'transparent';$el.style.color=f?'#e2e8f0':'#c8d4e3';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                    <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>
                </svg>
                <span style="flex:1;">{{ __('nav.finance.management') }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     style="flex-shrink:0;transition:transform .25s;" :style="{ transform: f ? 'rotate(180deg)' : 'none' }">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>

            <div x-show="f" x-collapse style="overflow:hidden;">
                <div style="padding-block:4px; padding-inline-end:10px;border-inline-end:2px solid rgba(255,255,255,.06);margin-inline-start:12px;">

                    @if($can('income-types.view') || $can('expense-types.view'))
                    {{-- SUB 1: {{ __('nav.finance.accounting') }} --}}
                    <div style="margin-bottom:1px;">
                        <button @click="a=!a"
                                style="width:100%;display:flex;align-items:center;gap:9px;padding:7px 10px;
                                       border-radius:7px;border:none;cursor:pointer;text-align:right;
                                       font-family:Cairo,sans-serif;font-size:12.5px;font-weight:600;
                                       transition:background .15s,color .15s;"
                                :style="{ color: a ? '#cbd5e1' : '#c8d4e3', background: a ? 'rgba(255,255,255,.04)' : 'transparent' }"
                                @mouseenter="$el.style.background='rgba(255,255,255,.05)';$el.style.color='#cbd5e1';"
                                @mouseleave="$el.style.background=a?'rgba(255,255,255,.04)':'transparent';$el.style.color=a?'#cbd5e1':'#c8d4e3';">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                                <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
                            </svg>
                            <span style="flex:1;">{{ __('nav.finance.accounting') }}</span>
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                 style="flex-shrink:0;transition:transform .25s;" :style="{ transform: a ? 'rotate(180deg)' : 'none' }">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>
                        <div x-show="a" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                            @php $acctItems = [
                                ['r'=>'admin.income-types.index',  'p'=>'admin.income-types.*',  'l'=>__('nav.finance.income_types'),  'd'=>'M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6',  'perm'=>'income-types.view'],
                                ['r'=>'admin.expense-types.index', 'p'=>'admin.expense-types.*', 'l'=>__('nav.finance.expense_types'), 'd'=>'M3 6h18M3 12h18M3 18h18',                                    'perm'=>'expense-types.view'],
                            ] @endphp
                            @foreach($acctItems as $it)
                                @if($can($it['perm']))
                                @php $on = request()->routeIs($it['p']); @endphp
                                <a href="{{ route($it['r']) }}"
                                   style="display:flex;align-items:center;gap:8px;padding:6px 10px;margin:1px 0;
                                          border-radius:6px;text-decoration:none;font-size:12px;
                                          {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                                   onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                                   onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                                   {{ $on ? 'data-on=1' : '' }}>
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;"><path d="{{ $it['d'] }}"/></svg>
                                    {{ $it['l'] }}
                                </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($can('incomes.view') || $can('expenses.view') || $can('transfers.view'))
                    {{-- SUB 2: {{ __('nav.finance.transactions') }} --}}
                    <div style="margin-bottom:1px;">
                        <button @click="m=!m"
                                style="width:100%;display:flex;align-items:center;gap:9px;padding:7px 10px;
                                       border-radius:7px;border:none;cursor:pointer;text-align:right;
                                       font-family:Cairo,sans-serif;font-size:12.5px;font-weight:600;
                                       transition:background .15s,color .15s;"
                                :style="{ color: m ? '#cbd5e1' : '#c8d4e3', background: m ? 'rgba(255,255,255,.04)' : 'transparent' }"
                                @mouseenter="$el.style.background='rgba(255,255,255,.05)';$el.style.color='#cbd5e1';"
                                @mouseleave="$el.style.background=m?'rgba(255,255,255,.04)':'transparent';$el.style.color=m?'#cbd5e1':'#c8d4e3';">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                                <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>
                            </svg>
                            <span style="flex:1;">{{ __('nav.finance.transactions') }}</span>
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                 style="flex-shrink:0;transition:transform .25s;" :style="{ transform: m ? 'rotate(180deg)' : 'none' }">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>
                        <div x-show="m" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                            @php $finItems = [
                                ['r'=>'admin.incomes.index',   'p'=>'admin.incomes.*',   'l'=>__('nav.finance.incomes'),             'd'=>'M22 7L13.5 15.5L8.5 10.5L2 17 M16 7h6v6',      'perm'=>'incomes.view'],
                                ['r'=>'admin.expenses.index',  'p'=>'admin.expenses.*',  'l'=>__('nav.finance.expenses'),             'd'=>'M22 17L13.5 8.5L8.5 13.5L2 7 M16 17h6v-6',     'perm'=>'expenses.view'],
                                ['r'=>'admin.transfers.index', 'p'=>'admin.transfers.*', 'l'=>__('nav.finance.transfers'), 'd'=>'M7 16l-4-4 4-4 M17 8l4 4-4 4 M14 4l-4 16',    'perm'=>'transfers.view'],
                            ] @endphp
                            @foreach($finItems as $it)
                                @if($can($it['perm']))
                                @php $on = request()->routeIs($it['p']); @endphp
                                <a href="{{ route($it['r']) }}"
                                   style="display:flex;align-items:center;gap:8px;padding:6px 10px;margin:1px 0;
                                          border-radius:6px;text-decoration:none;font-size:12px;
                                          {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                                   onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                                   onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                                   {{ $on ? 'data-on=1' : '' }}>
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;"><path d="{{ $it['d'] }}"/></svg>
                                    {{ $it['l'] }}
                                </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($can('reports.branch-statement') || $can('reports.income-statement') || $can('reports.view'))
                    {{-- SUB 3: {{ __('nav.housing.reports') }} --}}
                    <div style="margin-bottom:1px;">
                        <button @click="r=!r"
                                style="width:100%;display:flex;align-items:center;gap:9px;padding:7px 10px;
                                       border-radius:7px;border:none;cursor:pointer;text-align:right;
                                       font-family:Cairo,sans-serif;font-size:12.5px;font-weight:600;
                                       transition:background .15s,color .15s;"
                                :style="{ color: r ? '#cbd5e1' : '#c8d4e3', background: r ? 'rgba(255,255,255,.04)' : 'transparent' }"
                                @mouseenter="$el.style.background='rgba(255,255,255,.05)';$el.style.color='#cbd5e1';"
                                @mouseleave="$el.style.background=r?'rgba(255,255,255,.04)':'transparent';$el.style.color=r?'#cbd5e1':'#c8d4e3';">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                            </svg>
                            <span style="flex:1;">{{ __('nav.housing.reports') }}</span>
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                 style="flex-shrink:0;transition:transform .25s;" :style="{ transform: r ? 'rotate(180deg)' : 'none' }">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>
                        <div x-show="r" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                            @php $repItems = [
                                ['r'=>'admin.reports.branch-statement',   'p'=>'admin.reports.branch-statement',   'l'=>__('nav.finance.branch_stmt'),       'd'=>'M9 17v-2m3 2v-4m3 4v-6M5 21h14a2 2 0 002-2V8l-5-5H7a2 2 0 00-2 2v14a2 2 0 002 2z', 'perm'=>'reports.branch-statement'],
                                ['r'=>'admin.reports.income-statement',   'p'=>'admin.reports.income-statement',   'l'=>__('nav.finance.income_stmt'), 'd'=>'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z',                                      'perm'=>'reports.income-statement'],
                                ['r'=>'admin.reports.type-breakdown',     'p'=>'admin.reports.type-breakdown',     'l'=>__('nav.finance.items_report'), 'd'=>'M9 17V7m4 10V11m4 6V9M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z',   'perm'=>'reports.income-statement'],
                            ] @endphp
                            @foreach($repItems as $it)
                                @if($can($it['perm']))
                                @php $on = request()->routeIs($it['p']); @endphp
                                <a href="{{ route($it['r']) }}"
                                   style="display:flex;align-items:center;gap:8px;padding:6px 10px;margin:1px 0;
                                          border-radius:6px;text-decoration:none;font-size:12px;
                                          {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                                   onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                                   onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                                   {{ $on ? 'data-on=1' : '' }}>
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;"><path d="{{ $it['d'] }}"/></svg>
                                    {{ $it['l'] }}
                                </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
        @endif

        {{-- لوحة السير الذاتية: منظومة مستقلة، الوصول إليها بالقسم لا بالصلاحيات،
             ولذلك تُعرض خارج مجموعات الصلاحيات المعتادة. --}}
        @php
            $showCvPanel = \App\Http\Middleware\CvPanelAccess::allows(Auth::guard('admin')->user());
        @endphp
        @if($showCvPanel)
        <div style="padding:10px 10px 4px;margin-top:4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('cv-panel.title') }}</p>
        </div>
        <div style="margin-bottom:1px;">
            <a href="{{ route('cv-panel.dashboard') }}"
               style="display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;
                      color:#c9d6e8;font-size:13px;font-weight:600;text-decoration:none;">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span style="flex:1;">{{ __('cv-panel.title') }}</span>
            </a>
        </div>
        @endif

        @if($showMarketingGroup)
        {{-- Section label: {{ __('nav.marketing.group') }} --}}
        <div style="padding:10px 10px 4px;margin-top:4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('nav.marketing.group') }}</p>
        </div>

        {{-- -- GROUP: {{ __('nav.marketing.group') }} -- --}}
        <div style="margin-bottom:1px;">
            <button @click="mk=!mk"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;
                           border-radius:8px;border:none;cursor:pointer;text-align:right;
                           font-family:Cairo,sans-serif;font-size:13px;font-weight:600;
                           transition:background .15s,color .15s;"
                    :style="{ color: mk ? '#e2e8f0' : '#c8d4e3', background: mk ? 'rgba(255,255,255,.05)' : 'transparent' }"
                    @mouseenter="$el.style.background='rgba(255,255,255,.06)';$el.style.color='#e2e8f0';"
                    @mouseleave="$el.style.background=mk?'rgba(255,255,255,.05)':'transparent';$el.style.color=mk?'#e2e8f0':'#c8d4e3';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                    <path d="M3 11l18-8-8 18-2-8-8-2z"/>
                </svg>
                <span style="flex:1;">{{ __('nav.marketing.group') }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     style="flex-shrink:0;transition:transform .25s;" :style="{ transform: mk ? 'rotate(180deg)' : 'none' }">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            <div x-show="mk" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                @php $mkItems = [
                    ['r'=>'admin.marketing.campaigns.index', 'p'=>'admin.marketing.campaigns.*', 'l'=>__('nav.marketing.campaigns'),            'perm'=>'campaigns.view',
                     'd'=>'M3 11l18-8-8 18-2-8-8-2z'],
                    ['r'=>'admin.marketing.leads.index',     'p'=>'admin.marketing.leads.*',     'l'=>__('nav.marketing.leads'), 'perm'=>'leads.view',
                     'd'=>'M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2 M9 7a4 4 0 100 8 4 4 0 000-8z M22 11h-6 M19 8v6'],
                    ['r'=>'admin.marketing.website-leads.index', 'p'=>'admin.marketing.website-leads.*', 'l'=>'طلبات الموقع', 'perm'=>'website-leads.view',
                     'd'=>'M21 12a9 9 0 11-18 0 9 9 0 0118 0zM3.6 9h16.8M3.6 15h16.8M12 3a15 15 0 010 18M12 3a15 15 0 000 18'],
                    ['r'=>'admin.marketing.reports',         'p'=>'admin.marketing.reports',     'l'=>__('nav.marketing.reports'),   'perm'=>'marketing.reports.view',
                     'd'=>'M3 3v18h18 M7 14l4-4 4 4 5-5'],
                    ['r'=>'admin.marketing.social',          'p'=>'admin.marketing.social*',     'l'=>'تقارير السوشيال',             'perm'=>'marketing.reports.view',
                     'd'=>'M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z'],
                    ['r'=>'admin.marketing.staff-performance','p'=>'admin.marketing.staff-performance','l'=>__('nav.marketing.performance'),'perm'=>'marketing.reports.view','mgr'=>true,
                     'd'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['r'=>'admin.marketing.leads-board',     'p'=>'admin.marketing.leads-board',  'l'=>__('nav.marketing.board'),     'perm'=>'leads-board.view',
                     'd'=>'M3 5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5zM9 9h6M9 13h6M9 17h4'],
                    ['r'=>'admin.banners.index',             'p'=>'admin.banners.*',              'l'=>'بانرات الموقع',               'perm'=>'banners.view',
                     'd'=>'M4 5a2 2 0 012-2h12a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V5zM8 11l2.5 3 3.5-4.5L18 16H6l2-5z'],
                ] @endphp
                @foreach($mkItems as $it)
                    @php
                        $showItem = $can($it['perm']);
                        if ($showItem && ($it['mgr'] ?? false)) {
                            $showItem = $admin->isSuperAdmin() || in_array($admin->department, ['branch_manager', 'chairman']);
                        }
                    @endphp
                    @if($showItem)
                    @php $on = request()->routeIs($it['p']); @endphp
                    <a href="{{ route($it['r']) }}"
                       style="display:flex;align-items:center;gap:9px;padding:7px 10px;margin:1px 0;
                              border-radius:7px;text-decoration:none;font-size:12.5px;
                              {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                       onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                       onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                       {{ $on ? 'data-on=1' : '' }}>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <path d="{{ $it['d'] }}"/>
                        </svg>
                        {{ $it['l'] }}
                    </a>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        @if($showComplaintsGroup)
        {{-- Section label: {{ __('nav.complaints.group') }} --}}
        <div style="padding:10px 10px 4px;margin-top:4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('nav.complaints.group') }}</p>
        </div>

        {{-- -- GROUP: {{ __('nav.complaints.title') }} -- --}}
        <div style="margin-bottom:1px;">
            <button @click="cp=!cp"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;
                           border-radius:8px;border:none;cursor:pointer;text-align:right;
                           font-family:Cairo,sans-serif;font-size:13px;font-weight:600;
                           transition:background .15s,color .15s;"
                    :style="{ color: cp ? '#e2e8f0' : '#c8d4e3', background: cp ? 'rgba(255,255,255,.05)' : 'transparent' }"
                    @mouseenter="$el.style.background='rgba(255,255,255,.06)';$el.style.color='#e2e8f0';"
                    @mouseleave="$el.style.background=cp?'rgba(255,255,255,.05)':'transparent';$el.style.color=cp?'#e2e8f0':'#c8d4e3';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                    <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                </svg>
                <span style="flex:1;">{{ __('nav.complaints.title') }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     style="flex-shrink:0;transition:transform .25s;" :style="{ transform: cp ? 'rotate(180deg)' : 'none' }">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            <div x-show="cp" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                @php $cpItems = [
                    ['r'=>'admin.complaints.index',   'p'=>'admin.complaints.index',   'l'=>__('nav.complaints.all'),      'perm'=>'complaints.view',
                     'd'=>'M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z'],
                    ['r'=>'admin.complaints.create',  'p'=>'admin.complaints.create',  'l'=>__('nav.complaints.add'),     'perm'=>'complaints.create',
                     'd'=>'M12 4v16m8-8H4'],
                    ['r'=>'admin.complaints.reports', 'p'=>'admin.complaints.reports', 'l'=>__('nav.complaints.reports'), 'perm'=>'complaints.reports',
                     'd'=>'M3 3v18h18 M7 14l4-4 4 4 5-5'],
                ] @endphp
                @foreach($cpItems as $it)
                    @if($can($it['perm']))
                    @php $on = request()->routeIs($it['p']); @endphp
                    <a href="{{ route($it['r']) }}"
                       style="display:flex;align-items:center;gap:9px;padding:7px 10px;margin:1px 0;
                              border-radius:7px;text-decoration:none;font-size:12.5px;
                              {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                       onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                       onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                       {{ $on ? 'data-on=1' : '' }}>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <path d="{{ $it['d'] }}"/>
                        </svg>
                        {{ $it['l'] }}
                    </a>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        @if($showWorkersGroup)
        {{-- Section label: العمالة (CVs) --}}
        <div style="padding:10px 10px 4px;margin-top:4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('nav.workers.group') }} (CVs)</p>
        </div>

        {{-- -- GROUP: العمالة -- --}}
        <div style="margin-bottom:1px;">
            <button @click="w=!w"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;
                           border-radius:8px;border:none;cursor:pointer;text-align:right;
                           font-family:Cairo,sans-serif;font-size:13px;font-weight:600;
                           transition:background .15s,color .15s;"
                    :style="{ color: w ? '#e2e8f0' : '#c8d4e3', background: w ? 'rgba(255,255,255,.05)' : 'transparent' }"
                    @mouseenter="$el.style.background='rgba(255,255,255,.06)';$el.style.color='#e2e8f0';"
                    @mouseleave="$el.style.background=w?'rgba(255,255,255,.05)':'transparent';$el.style.color=w?'#e2e8f0':'#c8d4e3';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span style="flex:1;">{{ __('nav.workers.group') }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     style="flex-shrink:0;transition:transform .25s;" :style="{ transform: w ? 'rotate(180deg)' : 'none' }">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            <div x-show="w" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                @php $workerItems = [
                    ['r'=>'admin.workers.index', 'p'=>'admin.workers.index', 'l'=>__('nav.workers.list'), 'perm'=>'workers.view',
                     'd'=>'M4 6h16M4 10h16M4 14h8'],
                    ['r'=>'admin.workers.create','p'=>'admin.workers.create','l'=>__('nav.workers.add'),  'perm'=>'workers.create',
                     'd'=>'M12 5v14M5 12h14'],
                    ['r'=>'admin.workers.bulk',  'p'=>'admin.workers.bulk',  'l'=>__('nav.workers.bulk'), 'perm'=>'workers.create',
                     'd'=>'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12'],
                ] @endphp
                @foreach($workerItems as $it)
                    @if($can($it['perm']))
                    @php $on = request()->routeIs($it['p']); @endphp
                    <a href="{{ route($it['r']) }}"
                       style="display:flex;align-items:center;gap:9px;padding:7px 10px;margin:1px 0;
                              border-radius:7px;text-decoration:none;font-size:12.5px;
                              {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                       onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                       onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                       {{ $on ? 'data-on=1' : '' }}>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <path d="{{ $it['d'] }}"/>
                        </svg>
                        {{ $it['l'] }}
                    </a>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        @if($showHRGroup)
        {{-- Section label: {{ __('nav.hr.group') }} --}}
        <div style="padding:10px 10px 4px;margin-top:4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('nav.hr.group') }}</p>
        </div>

        {{-- -- GROUP: {{ __('nav.hr.group') }} -- --}}
        <div style="margin-bottom:1px;">
            <button @click="hr=!hr"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;
                           border-radius:8px;border:none;cursor:pointer;text-align:right;
                           font-family:Cairo,sans-serif;font-size:13px;font-weight:600;
                           transition:background .15s,color .15s;"
                    :style="{ color: hr ? '#e2e8f0' : '#c8d4e3', background: hr ? 'rgba(255,255,255,.05)' : 'transparent' }"
                    @mouseenter="$el.style.background='rgba(255,255,255,.06)';$el.style.color='#e2e8f0';"
                    @mouseleave="$el.style.background=hr?'rgba(255,255,255,.05)':'transparent';$el.style.color=hr?'#e2e8f0':'#c8d4e3';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M9 7a4 4 0 100 8 4 4 0 000-8z M23 21v-2a4 4 0 00-3-3.87 M16 3.13a4 4 0 010 7.75"/>
                </svg>
                <span style="flex:1;">{{ __('nav.hr.group') }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     style="flex-shrink:0;transition:transform .25s;" :style="{ transform: hr ? 'rotate(180deg)' : 'none' }">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            <div x-show="hr" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                @php $hrItems = [
                    ['r'=>'admin.hr.employees.index',  'p'=>'admin.hr.employees.*',  'l'=>__('nav.hr.employees'),       'perm'=>'employees.view',
                     'd'=>'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M9 7a4 4 0 100 8 4 4 0 000-8z'],
                    ['r'=>'admin.hr.documents.index',  'p'=>'admin.hr.documents.*',  'l'=>__('nav.hr.documents'),   'perm'=>'employee-documents.view',
                     'd'=>'M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z M14 2v6h6'],
                    ['r'=>'admin.hr.leaves.index',     'p'=>'admin.hr.leaves.*',     'l'=>__('nav.hr.leaves'),       'perm'=>'employee-leaves.view',
                     'd'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['r'=>'admin.hr.insurances.index', 'p'=>'admin.hr.insurances.*', 'l'=>__('nav.hr.insurance'), 'perm'=>'employee-insurances.view',
                     'd'=>'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z M9 12l2 2 4-4'],
                ] @endphp
                @foreach($hrItems as $it)
                    @if($can($it['perm']))
                    @php $on = request()->routeIs($it['p']); @endphp
                    <a href="{{ route($it['r']) }}"
                       style="display:flex;align-items:center;gap:9px;padding:7px 10px;margin:1px 0;
                              border-radius:7px;text-decoration:none;font-size:12.5px;
                              {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                       onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                       onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                       {{ $on ? 'data-on=1' : '' }}>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <path d="{{ $it['d'] }}"/>
                        </svg>
                        {{ $it['l'] }}
                    </a>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        @if($showPeopleGroup)
        {{-- Section label: {{ __('nav.people.group') }} --}}
        <div style="padding:10px 10px 4px;margin-top:4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('nav.people.group') }}</p>
        </div>

        {{-- -- GROUP: {{ __('nav.people.group') }} -- --}}
        <div style="margin-bottom:1px;">
            <button @click="p=!p"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;
                           border-radius:8px;border:none;cursor:pointer;text-align:right;
                           font-family:Cairo,sans-serif;font-size:13px;font-weight:600;
                           transition:background .15s,color .15s;"
                    :style="{ color: p ? '#e2e8f0' : '#c8d4e3', background: p ? 'rgba(255,255,255,.05)' : 'transparent' }"
                    @mouseenter="$el.style.background='rgba(255,255,255,.06)';$el.style.color='#e2e8f0';"
                    @mouseleave="$el.style.background=p?'rgba(255,255,255,.05)':'transparent';$el.style.color=p?'#e2e8f0':'#c8d4e3';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>
                </svg>
                <span style="flex:1;">{{ __('nav.people.group') }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     style="flex-shrink:0;transition:transform .25s;" :style="{ transform: p ? 'rotate(180deg)' : 'none' }">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            <div x-show="p" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                @php $peopleItems = [
                    ['r'=>'admin.clients.index', 'p'=>'admin.clients.*', 'l'=>__('nav.people.clients'), 'perm'=>'clients.view',
                     'd'=>'M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2 M12 7a4 4 0 100 8 4 4 0 000-8z'],
                    ['r'=>'admin.agents.index',  'p'=>'admin.agents.*',  'l'=>__('nav.people.agents'),  'perm'=>'agents.view',
                     'd'=>'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M9 7a4 4 0 100 8 4 4 0 000-8z M23 21v-2a4 4 0 00-3-3.87 M16 3.13a4 4 0 010 7.75'],
                ] @endphp
                @foreach($peopleItems as $it)
                    @if($can($it['perm']))
                    @php $on = request()->routeIs($it['p']); @endphp
                    <a href="{{ route($it['r']) }}"
                       style="display:flex;align-items:center;gap:9px;padding:7px 10px;margin:1px 0;
                              border-radius:7px;text-decoration:none;font-size:12.5px;
                              {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                       onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                       onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                       {{ $on ? 'data-on=1' : '' }}>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <path d="{{ $it['d'] }}"/>
                        </svg>
                        {{ $it['l'] }}
                    </a>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        @if($showSettingsGroup)
        {{-- Section label: {{ __('nav.settings.group') }} --}}
        <div style="padding:10px 10px 4px;">
            <p style="font-size:10px;font-weight:700;letter-spacing:.06em;
                      text-transform:uppercase;color:#8fa3c0;margin:0;">{{ __('nav.settings.group') }}</p>
        </div>

        {{-- -- GROUP 1: {{ __('nav.settings.general') }} -- --}}
        <div style="margin-bottom:1px;">
            <button @click="s=!s"
                    style="width:100%;display:flex;align-items:center;gap:10px;padding:9px 12px;
                           border-radius:8px;border:none;cursor:pointer;text-align:right;
                           font-family:Cairo,sans-serif;font-size:13px;font-weight:600;
                           transition:background .15s,color .15s;"
                    :style="{ color: s ? '#e2e8f0' : '#c8d4e3', background: s ? 'rgba(255,255,255,.05)' : 'transparent' }"
                    @mouseenter="$el.style.background='rgba(255,255,255,.06)';$el.style.color='#e2e8f0';"
                    @mouseleave="$el.style.background=s?'rgba(255,255,255,.05)':'transparent';$el.style.color=s?'#e2e8f0':'#c8d4e3';">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                    <circle cx="12" cy="8" r="4"/><path d="M6 20v-2a4 4 0 014-4h4a4 4 0 014 4v2"/>
                </svg>
                <span style="flex:1;">{{ __('nav.settings.general') }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     style="flex-shrink:0;transition:transform .25s;" :style="{ transform: s ? 'rotate(180deg)' : 'none' }">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            <div x-show="s" x-collapse style="overflow:hidden;padding:2px 0 2px 6px;">
                @php $items = [
                    ['r'=>'admin.branches.index',        'p'=>'admin.branches.*',        'l'=>__('nav.settings.branches'),              'd'=>'M3 21h18M3 7l9-4 9 4M4 7v14M20 7v14M9 21V11h6v10',                                          'perm'=>'branches.view'],
                    ['r'=>'admin.cities.index',          'p'=>'admin.cities.*',          'l'=>__('nav.settings.cities'),               'd'=>'M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z',                  'perm'=>null],
                    ['r'=>'admin.nationalities.index',   'p'=>'admin.nationalities.*',   'l'=>__('nav.settings.nationalities'),            'd'=>'M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6H10.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9',       'perm'=>'nationalities.view'],
                    ['r'=>'admin.airports.index',        'p'=>'admin.airports.*',        'l'=>__('nav.settings.airports'),            'd'=>'M2.5 19h19M6.5 12.5L4 19 M17.5 12.5L20 19 M12 3L6.5 12.5h11L12 3z',                       'perm'=>'airports.view'],
                    ['r'=>'admin.housings.index',        'p'=>'admin.housings.*',        'l'=>__('nav.settings.housings'), 'd'=>'M3 21h18M3 7l9-4 9 4M4 7v14h16V7M9 21V11h6v10',                                            'perm'=>'housings.view'],
                    ['r'=>'admin.settings.roles.index',  'p'=>'admin.settings.roles.*',  'l'=>__('nav.settings.roles'), 'd'=>'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z',                                             'perm'=>'roles.manage'],
                    ['r'=>'admin.settings.admins.index', 'p'=>'admin.settings.admins.*', 'l'=>__('nav.settings.admins'),            'd'=>'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M9 7a4 4 0 100 8 4 4 0 000-8z',                 'perm'=>'admins.manage'],
                    ['r'=>'admin.settings.site.edit',    'p'=>'admin.settings.site.*',   'l'=>'إعدادات الموقع',                       'd'=>'M21 12a9 9 0 11-18 0 9 9 0 0118 0z M3.6 9h16.8 M3.6 15h16.8 M12 3a15 15 0 010 18 M12 3a15 15 0 000 18', 'perm'=>null],
                ] @endphp
                @foreach($items as $it)
                    @if($it['perm'] ? $can($it['perm']) : $admin->isSuperAdmin())
                    @php $on = request()->routeIs($it['p']); @endphp
                    <a href="{{ route($it['r']) }}"
                       style="display:flex;align-items:center;gap:9px;padding:7px 10px;margin:1px 0;
                              border-radius:7px;text-decoration:none;font-size:12.5px;
                              {{ $on ? 'color:var(--primary);background:rgba(var(--primary-rgb),.12);border-inline-end:2px solid var(--primary);' : 'color:#c8d4e3;background:transparent;border-inline-end:2px solid transparent;' }}"
                       onmouseover="if(!this.dataset.on){this.style.background='rgba(255,255,255,.05)';this.style.color='#cbd5e1';}"
                       onmouseout="if(!this.dataset.on){this.style.background='transparent';this.style.color='#c8d4e3';}"
                       {{ $on ? 'data-on=1' : '' }}>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="flex-shrink:0;">
                            <path d="{{ $it['d'] }}"/>
                        </svg>
                        {{ $it['l'] }}
                    </a>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

    </nav>

    {{-- User & Logout --}}
    <div style="padding:10px;border-top:1px solid rgba(255,255,255,.06);flex-shrink:0;">
        <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;
                    border-radius:8px;margin-bottom:6px;background:rgba(255,255,255,.04);">
            <div style="width:32px;height:32px;border-radius:50%;
                        background:linear-gradient(135deg,#2563eb,#7c3aed);
                        display:flex;align-items:center;justify-content:center;
                        color:#fff;font-size:13px;font-weight:700;flex-shrink:0;">
                {{ mb_substr($admin?->name ?? 'A', 0, 1) }}
            </div>
            <div style="min-width:0;flex:1;">
                <p style="color:#e2e8f0;font-size:12px;font-weight:600;line-height:1.3;
                          overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin:0;">
                    {{ $admin?->name }}
                </p>
                <p style="color:#475569;font-size:10px;line-height:1.2;margin:0;">
                    {{ $admin?->roles->first()?->name ?? __('nav.user.super_admin') }}
                </p>
            </div>
        </div>
        <form action="{{ route('admin.logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit"
                    style="width:100%;display:flex;align-items:center;gap:9px;padding:8px 12px;
                           border-radius:7px;font-size:12.5px;color:#f87171;border:none;
                           background:transparent;cursor:pointer;font-family:Cairo,sans-serif;
                           transition:background .15s;"
                    onmouseover="this.style.background='rgba(248,113,113,.08)'"
                    onmouseout="this.style.background='transparent'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M17 16l4-4m0 0l-4-4m4 4H7"/><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                </svg>
                {{ __('nav.user.logout') }}
            </button>
        </form>
    </div>

</div>
