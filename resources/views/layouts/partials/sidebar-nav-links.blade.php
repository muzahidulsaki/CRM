@php
    $navUser = Auth::user();
    $navUser?->loadMissing('role.permissions');
@endphp
<!-- Navigation Menu Groups with Collapsible Accordion Dropdowns -->
<nav class="flex flex-1 flex-col gap-y-4" x-data="{
    crmOpen: {{ request()->routeIs('leads.*') || request()->routeIs('quotations.*') || request()->routeIs('customers.*') ? 'true' : 'true' }},
    opsOpen: {{ request()->routeIs('orders.*') || request()->routeIs('ads-reports.*') || request()->routeIs('projects.*') || request()->routeIs('tasks.*') ? 'true' : 'true' }},
    teamOpen: {{ request()->routeIs('video-billings.*') || request()->routeIs('employees.*') || request()->routeIs('daily-reports.*') || request()->routeIs('worklogs.*') || request()->routeIs('payouts.*') ? 'true' : 'true' }},
    financeOpen: {{ request()->routeIs('invoices.*') || request()->routeIs('client-payments.*') || request()->routeIs('renewals.*') || request()->routeIs('expenses.*') || request()->routeIs('finance.*') ? 'true' : 'true' }},
    supportOpen: {{ request()->routeIs('support-tickets.*') || request()->routeIs('public-support.*') ? 'true' : 'false' }},
    reportsOpen: {{ request()->routeIs('reports.*') ? 'true' : 'false' }},
    adminOpen: {{ request()->routeIs('automation.*') || request()->routeIs('backups.*') || request()->routeIs('users.*') || request()->routeIs('roles.*') || request()->routeIs('settings.*') ? 'true' : 'false' }}
}">
    <ul role="list" class="flex flex-1 flex-col gap-y-4">

        <!-- Group 1: Main Dashboard -->
        @if ($navUser?->hasPermission('dashboard.view'))
        <li>
            <div
                class="text-[10px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2 flex items-center justify-between">
                <span>{{ __('MAIN DASHBOARD') }}</span>
                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
            </div>
            <ul role="list" class="space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-indigo-400' }}"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                </li>
            </ul>
        </li>
        @endif

        <!-- Group 2: CRM & Sales (Collapsible) -->
        @if ($navUser?->hasAnyPermission(['leads.view', 'leads.create', 'leads.edit']))
        <li>
            <button type="button" @click="crmOpen = !crmOpen"
                class="w-full text-[10px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-1.5 flex items-center justify-between hover:text-white transition focus:outline-none group">
                <span class="group-hover:text-slate-200 transition">{{ __('CRM & SALES') }}</span>
                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-white transition-transform duration-200"
                    :class="crmOpen ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <ul x-show="crmOpen" x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
                role="list" class="space-y-1">
                <li>
                    <a href="{{ route('leads.index') }}"
                        class="group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-bold transition {{ request()->routeIs('leads.index') || request()->routeIs('leads.create') || request()->routeIs('leads.show') || request()->routeIs('leads.edit') ? 'bg-yellow-500 text-slate-900 shadow-sm' : 'text-yellow-400 hover:bg-slate-800/70 hover:text-yellow-300' }}">
                        <div class="flex items-center gap-x-3">
                            <svg style="{{ request()->routeIs('leads.index') || request()->routeIs('leads.create') || request()->routeIs('leads.show') || request()->routeIs('leads.edit') ? '' : 'color: #facc15 !important;' }}"
                                class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('leads.index') || request()->routeIs('leads.create') || request()->routeIs('leads.show') || request()->routeIs('leads.edit') ? 'text-slate-900' : '!text-yellow-400' }}"
                                fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                            </svg>
                            <span
                                style="{{ request()->routeIs('leads.index') || request()->routeIs('leads.create') || request()->routeIs('leads.show') || request()->routeIs('leads.edit') ? '' : 'color: #facc15;' }}"
                                class="font-bold {{ request()->routeIs('leads.index') || request()->routeIs('leads.create') || request()->routeIs('leads.show') || request()->routeIs('leads.edit') ? 'text-slate-900' : 'text-yellow-400 group-hover:text-yellow-300' }}">{{ __('Lead Management') }}</span>
                        </div>
                    </a>
                </li>
                {{-- <li>
                    <a href="{{ route('leads.pipeline') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('leads.pipeline') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                        </svg>
                        <span>{{ __('Sales Pipeline (Kanban)') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('quotations.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('quotations.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        <span>{{ __('Quotations') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('customers.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('customers.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" />
                        </svg>
                        <span>{{ __('Customer 360° Profile') }}</span>
                    </a>
                </li> --}}
            </ul>
        </li>
        @endif

        <!-- Group 3: Operations & Projects (Collapsible) -->
        @if ($navUser?->hasAnyPermission(['orders.view', 'orders.create', 'orders.edit', 'orders.report', 'our_ads.view', 'our_ads.manage']))
        <li>
            <button type="button" @click="opsOpen = !opsOpen"
                class="w-full text-[10px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-1.5 flex items-center justify-between hover:text-white transition focus:outline-none group">
                <span class="group-hover:text-slate-200 transition">{{ __('OPERATIONS & PROJECTS') }}</span>
                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-white transition-transform duration-200"
                    :class="opsOpen ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <ul x-show="opsOpen" x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
                role="list" class="space-y-1">
                @if ($navUser?->hasAnyPermission(['orders.view', 'orders.create', 'orders.edit']))
                <li>
                    <a href="{{ route('orders.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-bold transition {{ request()->routeIs('orders.*') ? 'bg-yellow-500 text-slate-900 shadow-sm' : 'text-yellow-400 hover:bg-slate-800/70 hover:text-yellow-300' }}">
                        <svg style="{{ request()->routeIs('orders.*') ? '' : 'color: #facc15 !important;' }}"
                            class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('orders.*') ? 'text-slate-900' : '!text-yellow-400' }}"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                        <span style="{{ request()->routeIs('orders.*') ? '' : 'color: #facc15;' }}"
                            class="font-bold {{ request()->routeIs('orders.*') ? 'text-slate-900' : 'text-yellow-400 group-hover:text-yellow-300' }}">{{ __('Client Orders') }}</span>
                    </a>
                </li>
                @endif

                <!-- Order Report (Matrix) Menu -->
                @if ($navUser?->hasPermission('orders.report'))
                <li>
                    <a href="{{ route('reports.order-report') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-bold transition {{ request()->routeIs('reports.order-report') ? 'bg-yellow-500 text-slate-900 shadow-sm' : 'text-yellow-400 hover:bg-slate-800/70 hover:text-yellow-300' }}">
                        <svg style="{{ request()->routeIs('reports.order-report') ? '' : 'color: #facc15 !important;' }}"
                            class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('reports.order-report') ? 'text-slate-900' : '!text-yellow-400' }}"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6" />
                        </svg>
                        <span style="{{ request()->routeIs('reports.order-report') ? '' : 'color: #facc15;' }}"
                            class="font-bold {{ request()->routeIs('reports.order-report') ? 'text-slate-900' : 'text-yellow-400 group-hover:text-yellow-300' }}">
                            {{ __('Service Report') }}
                        </span>
                    </a>
                </li>
                @endif

                {{-- <li>
                    <a href="{{ route('ads-reports.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('ads-reports.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                        </svg>
                        <span>{{ __('Client Ads Reports') }}</span>
                    </a>
                </li> --}}
                @if ($navUser?->hasAnyPermission(['our_ads.view', 'our_ads.manage']))
                <li>
                    <a href="{{ route('our-ads.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-bold transition {{ request()->routeIs('our-ads.*') ? 'bg-yellow-500 text-slate-900 shadow-sm' : 'text-yellow-400 hover:bg-slate-800/70 hover:text-yellow-300' }}">
                        <svg style="{{ request()->routeIs('our-ads.*') ? '' : 'color: #facc15 !important;' }}"
                            class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('our-ads.*') ? 'text-slate-900' : '!text-yellow-400' }}"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46" />
                        </svg>
                        <span style="{{ request()->routeIs('our-ads.*') ? '' : 'color: #facc15;' }}"
                            class="font-bold {{ request()->routeIs('our-ads.*') ? 'text-slate-900' : 'text-yellow-400 group-hover:text-yellow-300' }}">{{ __('Our Ads Report') }}</span>
                    </a>
                </li>
                @endif
                {{-- <li>
                    <a href="{{ route('projects.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('projects.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                        </svg>
                        <span>{{ __('Active Projects') }}</span>
                    </a>
                </li> --}}
                {{-- <li>
                    <a href="{{ route('tasks.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('tasks.index') || request()->routeIs('tasks.show') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ __('Tasks & Assignments') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('tasks.kanban') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('tasks.kanban') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v11.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v6A2.25 2.25 0 0118 14.25h-2.25A2.25 2.25 0 0113.5 12V6z" />
                        </svg>
                        <span>{{ __('QA Kanban Board') }}</span>
                    </a>
                </li> --}}
            </ul>
        </li>
        @endif

        <!-- Group 4: Creative & Team Management (Collapsible) -->
        @if ($navUser?->hasAnyPermission(['daily_reports.view', 'daily_reports.manage', 'daily_reports.feedback', 'video_editors.view', 'video_editors.manage', 'video_editor_ledger.view', 'video_editor_ledger.payment']))
        <li>
            <button type="button" @click="teamOpen = !teamOpen"
                class="w-full text-[10px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-1.5 flex items-center justify-between hover:text-white transition focus:outline-none group">
                <span class="group-hover:text-slate-200 transition">{{ __('CREATIVE & TEAM MANAGEMENT') }}</span>
                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-white transition-transform duration-200"
                    :class="teamOpen ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <ul x-show="teamOpen" x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
                role="list" class="space-y-1">
                {{-- <li>
                    <a href="{{ route('video-billings.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('video-billings.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        <span>{{ __('Video Billing (Per-Second)') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('employees.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('employees.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        <span>{{ __('Team Directory') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('worklogs.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('worklogs.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ __('Hours & Worklogs') }}</span>
                    </a>
                </li> --}}
                {{-- <li>
                    <a href="{{ route('daily-reports.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('daily-reports.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span>{{ __('Employee Daily Reports') }}</span>
                    </a>
                </li> --}}

                <!-- Employee Daily Reports Menu (Highlighted Yellow) -->
                @if ($navUser?->hasAnyPermission(['daily_reports.view', 'daily_reports.manage', 'daily_reports.feedback']))
                <li>
                    <a href="{{ route('daily-reports.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-bold transition {{ request()->routeIs('daily-reports.*') ? 'bg-yellow-500 text-slate-900 shadow-sm' : 'bg-yellow-500/10 text-yellow-400 hover:bg-yellow-500/20 hover:text-yellow-300 ' }}">

                        <svg class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('daily-reports.*') ? 'text-slate-900' : 'text-yellow-400' }}"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>

                        <span
                            class="font-bold {{ request()->routeIs('daily-reports.*') ? 'text-slate-900' : 'text-yellow-400 group-hover:text-yellow-300' }}">
                            {{ __('Employee Reports') }}
                        </span>
                    </a>
                </li>
                @endif

                <!-- 1. Video Editors Menu -->
                @if ($navUser?->hasAnyPermission(['video_editors.view', 'video_editors.manage']))
                <li>
                    <a href="{{ route('video-editors.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-bold transition {{ request()->routeIs('video-editors.index') ? 'bg-yellow-500 text-slate-900 shadow-sm' : 'text-yellow-400 hover:bg-slate-800/70 hover:text-yellow-300' }}">
                        <svg style="{{ request()->routeIs('video-editors.index') ? '' : 'color: #facc15 !important;' }}"
                            class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('video-editors.index') ? 'text-slate-900' : '!text-yellow-400' }}"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        <span style="{{ request()->routeIs('video-editors.index') ? '' : 'color: #facc15;' }}"
                            class="font-bold {{ request()->routeIs('video-editors.index') ? 'text-slate-900' : 'text-yellow-400 group-hover:text-yellow-300' }}">{{ __('Video Editors') }}</span>
                    </a>
                </li>
                @endif

                <!-- 2. Video Editor Ledger Menu -->
                @if ($navUser?->hasAnyPermission(['video_editor_ledger.view', 'video_editor_ledger.payment']))
                <li>
                    <a href="{{ route('video-editors.ledgers.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-bold transition {{ request()->routeIs('video-editors.ledgers.*') ? 'bg-yellow-500 text-slate-900 shadow-sm' : 'text-yellow-400 hover:bg-slate-800/70 hover:text-yellow-300' }}">
                        <svg style="{{ request()->routeIs('video-editors.ledgers.*') ? '' : 'color: #facc15 !important;' }}"
                            class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('video-editors.ledgers.*') ? 'text-slate-900' : '!text-yellow-400' }}"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V5.257c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z" />
                        </svg>
                        <span style="{{ request()->routeIs('video-editors.ledgers.*') ? '' : 'color: #facc15;' }}"
                            class="font-bold {{ request()->routeIs('video-editors.ledgers.*') ? 'text-slate-900' : 'text-yellow-400 group-hover:text-yellow-300' }}">{{ __('Video Editor Ledger') }}</span>
                    </a>
                </li>
                @endif


                {{-- @if (Auth::user()->isAdmin() || Auth::user()->hasRole('project_manager'))
                    <li>
                        <a href="{{ route('payouts.index') }}"
                            class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('payouts.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                            </svg>
                            <span>{{ __('Team Payout Vouchers') }}</span>
                        </a>
                    </li>
                @endif --}}
            </ul>
        </li>
        @endif

        <!-- Group 5: Accounting & Finance (Collapsible) -->
        @if ($navUser?->hasAnyPermission(['net_profit.view', 'payments.view', 'payments.record', 'other_incomes.view', 'other_incomes.manage', 'expenses.view', 'expenses.manage']))
        <li>
            <button type="button" @click="financeOpen = !financeOpen"
                class="w-full text-[10px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-1.5 flex items-center justify-between hover:text-white transition focus:outline-none group">
                <span class="group-hover:text-slate-200 transition">{{ __('ACCOUNTING & FINANCE') }}</span>
                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-white transition-transform duration-200"
                    :class="financeOpen ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <ul x-show="financeOpen" x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
                role="list" class="space-y-1">
                {{-- <li>
                    <a href="{{ route('invoices.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('invoices.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        <span>{{ __('Client Invoices') }}</span>
                    </a>
                </li> --}}
                {{-- <li>
                    <a href="{{ route('client-payments.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('client-payments.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V5.257c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008V13.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                        <span>{{ __('Total Collection') }}</span>
                    </a>
                </li> --}}
              
              
                <!-- Net Profit Report Menu (Matching Total Collection & Expenses) -->
                @if ($navUser?->hasPermission('net_profit.view'))
                <li>
                    <a href="{{ route('net-profit.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-bold transition {{ request()->routeIs('net-profit.*') ? 'bg-yellow-500 text-slate-900 shadow-sm' : 'text-yellow-400 hover:bg-slate-800/70 hover:text-yellow-300' }}">

                        <svg style="{{ request()->routeIs('net-profit.*') ? '' : 'color: #facc15 !important;' }}"
                            class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('net-profit.*') ? 'text-slate-900' : '!text-yellow-400' }}"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>

                        <span style="{{ request()->routeIs('net-profit.*') ? '' : 'color: #facc15;' }}"
                            class="font-bold {{ request()->routeIs('net-profit.*') ? 'text-slate-900' : 'text-yellow-400 group-hover:text-yellow-300' }}">
                            {{ __('Net Profit Report') }}
                        </span>
                    </a>
                </li>
                @endif

                <!-- Total Collection Menu (Matching Video Editors & Daily Reports) -->
                @if ($navUser?->hasAnyPermission(['payments.view', 'payments.record']))
                <li>
                    <a href="{{ route('client-payments.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-bold transition {{ request()->routeIs('client-payments.*') ? 'bg-yellow-500 text-slate-900 shadow-sm font-bold' : 'text-yellow-400 hover:bg-slate-800/70 hover:text-yellow-300' }}">

                        <svg style="{{ request()->routeIs('client-payments.*') ? '' : 'color: #facc15 !important;' }}"
                            class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('client-payments.*') ? 'text-slate-900' : '!text-yellow-400' }}"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V5.257c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008V13.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>

                        <span style="{{ request()->routeIs('client-payments.*') ? '' : 'color: #facc15;' }}"
                            class="font-bold {{ request()->routeIs('client-payments.*') ? 'text-slate-900' : 'text-yellow-400 group-hover:text-yellow-300' }}">
                            {{ __('Total Collection') }}
                        </span>
                    </a>
                </li>
                @endif

                @if ($navUser?->hasAnyPermission(['other_incomes.view', 'other_incomes.manage']))
                <li>
                    <a href="{{ route('other-incomes.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-bold transition {{ request()->routeIs('other-incomes.*') ? 'bg-yellow-500 text-slate-900 shadow-sm' : 'text-yellow-400 hover:bg-slate-800/70 hover:text-yellow-300' }}">
                        <svg style="{{ request()->routeIs('other-incomes.*') ? '' : 'color: #facc15 !important;' }}"
                            class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('other-incomes.*') ? 'text-slate-900' : '!text-yellow-400' }}"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span style="{{ request()->routeIs('other-incomes.*') ? '' : 'color: #facc15;' }}"
                            class="font-bold {{ request()->routeIs('other-incomes.*') ? 'text-slate-900' : 'text-yellow-400 group-hover:text-yellow-300' }}">{{ __('Others Income') }}</span>
                    </a>
                </li>
                @endif

                {{-- <li>
                    <a href="{{ route('renewals.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('renewals.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        <span>{{ __('Hosting & Service Renewals') }}</span>
                    </a>
                </li> --}}
                @if ($navUser?->hasAnyPermission(['expenses.view', 'expenses.manage']))
                <li>
                    <a href="{{ route('expenses.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-bold transition {{ request()->routeIs('expenses.*') ? 'bg-yellow-500 text-slate-900 shadow-sm' : 'text-yellow-400 hover:bg-slate-800/70 hover:text-yellow-300' }}">
                        <svg style="{{ request()->routeIs('expenses.*') ? '' : 'color: #facc15 !important;' }}"
                            class="h-4 w-4 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ request()->routeIs('expenses.*') ? 'text-slate-900' : '!text-yellow-400' }}"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v8.25m0-8.25h16.5m0 0h1.5A2.25 2.25 0 0122.5 8.25v10.5A2.25 2.25 0 0120.25 21H3.75m16.5-16.5V3a1.5 1.5 0 00-1.5-1.5h-13.5A1.5 1.5 0 003.75 3v1.5m16.5 0h-16.5" />
                        </svg>
                        <span style="{{ request()->routeIs('expenses.*') ? '' : 'color: #facc15;' }}"
                            class="font-bold {{ request()->routeIs('expenses.*') ? 'text-slate-900' : 'text-yellow-400 group-hover:text-yellow-300' }}">{{ __('Total Expenses') }}</span>
                    </a>
                </li>
                @endif
                <!-- Others Income Menu -->


             


                {{-- @if (Auth::user()->isAdmin() || Auth::user()->hasRole(['project_manager', 'sales_manager']))
                    <li>
                        <a href="{{ route('finance.index') }}"
                            class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('finance.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                            <span>{{ __('Financial Dashboard (P&L)') }}</span>
                        </a>
                    </li>
                @endif --}}
            </ul>
        </li>
        @endif

        <!-- Group 6: Support & Helpdesk (Collapsible) -->
        @if ($navUser?->hasAnyPermission(['tickets.view', 'tickets.manage', 'tickets.resolve']))
        <li>
            <button type="button" @click="supportOpen = !supportOpen"
                class="w-full text-[10px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-1.5 flex items-center justify-between hover:text-white transition focus:outline-none group">
                <span class="group-hover:text-slate-200 transition">{{ __('SUPPORT & HELPDESK') }}</span>
                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-white transition-transform duration-200"
                    :class="supportOpen ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <ul x-show="supportOpen" x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
                role="list" class="space-y-1">
                <li>
                    <a href="{{ route('support-tickets.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('support-tickets.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>{{ __('Support Tickets') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('public-support.create') }}" target="_blank"
                        class="group flex items-center justify-between rounded-xl px-3 py-2 text-xs font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                        <div class="flex items-center gap-x-3">
                            <svg class="h-4 w-4 shrink-0 text-slate-500 group-hover:text-indigo-400" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                            </svg>
                            <span>{{ __('Public Support Portal') }}</span>
                        </div>
                        <svg class="w-3.5 h-3.5 text-slate-500 opacity-60" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </li>
            </ul>
        </li>
        @endif

        <!-- Group 7: Reports & Analytics (Collapsible) -->
        @if ($navUser?->hasAnyPermission(['reports.view', 'reports.sales', 'reports.production']))
        <li>
            <button type="button" @click="reportsOpen = !reportsOpen"
                class="w-full text-[10px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-1.5 flex items-center justify-between hover:text-white transition focus:outline-none group">
                <span class="group-hover:text-slate-200 transition">{{ __('REPORTS & ANALYTICS') }}</span>
                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-white transition-transform duration-200"
                    :class="reportsOpen ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <ul x-show="reportsOpen" x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
                role="list" class="space-y-1">
                @if ($navUser?->hasPermission('reports.view'))
                <li>
                    <a href="{{ route('reports.index') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('reports.index') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.143 2.143L15.75 6" />
                        </svg>
                        <span>{{ __('Central Business Reports') }}</span>
                    </a>
                </li>
                @endif
                @if ($navUser?->hasAnyPermission(['reports.sales', 'reports.view']))
                <li>
                    <a href="{{ route('reports.sales') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('reports.sales') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                        </svg>
                        <span>{{ __('Sales Performance') }}</span>
                    </a>
                </li>
                @endif
                @if ($navUser?->hasAnyPermission(['reports.production', 'reports.view']))
                <li>
                    <a href="{{ route('reports.production') }}"
                        class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('reports.production') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0112 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 12c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125" />
                        </svg>
                        <span>{{ __('Video & Team Production') }}</span>
                    </a>
                </li>
                @endif
            </ul>
        </li>
        @endif

        <!-- Group 8: System Administration (Permission Controlled, Collapsible) -->
        @if ($navUser?->hasAnyPermission(['automation.manage', 'backups.manage', 'users.manage', 'roles.manage', 'settings.manage']))
            <li>
                <button type="button" @click="adminOpen = !adminOpen"
                    class="w-full text-[10px] font-bold uppercase tracking-wider text-rose-400 px-3 mb-1.5 flex items-center justify-between hover:text-white transition focus:outline-none group">
                    <span class="group-hover:text-rose-300 transition">{{ __('SYSTEM ADMINISTRATION') }}</span>
                    <svg class="w-3.5 h-3.5 text-rose-400 group-hover:text-white transition-transform duration-200"
                        :class="adminOpen ? '' : '-rotate-90'" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <ul x-show="adminOpen" x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1" role="list" class="space-y-1">
                    @if ($navUser?->hasPermission('automation.manage'))
                    <li>
                        <a href="{{ route('automation.index') }}"
                            class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('automation.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                            </svg>
                            <span>{{ __('Automation & API Tokens') }}</span>
                        </a>
                    </li>
                    @endif
                    @if ($navUser?->hasPermission('backups.manage'))
                    <li>
                        <a href="{{ route('backups.index') }}"
                            class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('backups.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                            </svg>
                            <span>{{ __('Database Backups') }}</span>
                        </a>
                    </li>
                    @endif
                    @if ($navUser?->hasPermission('users.manage'))
                    <li>
                        <a href="{{ route('users.index') }}"
                            class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('users.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                            <span>{{ __('User Accounts') }}</span>
                        </a>
                    </li>
                    @endif
                    @if ($navUser?->hasPermission('roles.manage'))
                    <li>
                        <a href="{{ route('roles.index') }}"
                            class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('roles.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            <span>{{ __('Roles & Permissions (RBAC)') }}</span>
                        </a>
                    </li>
                    @endif
                    @if ($navUser?->hasPermission('settings.manage'))
                    <li>
                        <a href="{{ route('settings.index') }}"
                            class="group flex items-center gap-x-3 rounded-xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('settings.*') ? 'bg-indigo-600 text-white shadow-sm font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ __('System Settings') }}</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
        @endif

    </ul>
</nav>
