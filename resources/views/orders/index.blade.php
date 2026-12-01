<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    {{ __('Order Management') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ __('Orders segmented into Creative, Ads Campaign, and Software & Web spreadsheet formats') }}</p>
            </div>
            @if (Auth::user()?->hasPermission('orders.create'))
            <div class="flex items-center gap-2">
                <a href="{{ route('orders.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-sm transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    {{ __('New Order Entry') }}
                </a>
            </div>
            @endif
        </div>
    </x-slot>

    <div class="w-full space-y-5">

        <!-- Excel-Format Tab Bar (Creative, Client Ads, Website Order List) -->
        <div
            class="flex flex-wrap items-center justify-between gap-3 bg-white p-2.5 rounded-2xl border border-gray-200 shadow-sm">
            <div class="flex flex-wrap items-center gap-1.5">
                @php $currentType = request('type', 'all'); @endphp

                <!-- All Orders Tab -->
                <a href="{{ route('orders.index', array_merge(request()->except('type', 'page'), ['type' => 'all'])) }}"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-2 {{ $currentType === 'all' ? 'bg-gray-900 text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-300 hover:text-gray-900 hover:shadow-md' }}">
                    <span>📋</span>
                    <span>{{ __('All Orders') }}</span>
                    <span
                        class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentType === 'all' ? 'bg-gray-700 text-white' : 'bg-gray-200 text-gray-700' }}">{{ $metrics['total'] }}</span>
                </a>

                <!-- Creative Orders Tab -->
                <a href="{{ route('orders.index', array_merge(request()->except('type', 'page'), ['type' => 'creative'])) }}"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-2 {{ $currentType === 'creative' ? 'bg-indigo-600 text-white shadow-md' : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-200 hover:text-indigo-900 hover:shadow-md' }}">
                    <span>🎨</span>
                    <span>{{ __('Creative Orders') }}</span>
                    <span
                        class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentType === 'creative' ? 'bg-indigo-800 text-white' : 'bg-indigo-200 text-indigo-800' }}">{{ $metrics['creative_count'] ?? 0 }}</span>
                </a>

                <!-- Ads Campaign Orders Tab -->
                <a href="{{ route('orders.index', array_merge(request()->except('type', 'page'), ['type' => 'ads'])) }}"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-2 {{ $currentType === 'ads' ? 'bg-amber-600 text-white shadow-md' : 'bg-amber-50 text-amber-800 hover:bg-amber-200 hover:text-amber-950 hover:shadow-md' }}">
                    <span>📈</span>
                    <span>{{ __('Ads Campaign Orders') }}</span>
                    <span
                        class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentType === 'ads' ? 'bg-amber-800 text-white' : 'bg-amber-200 text-amber-900' }}">{{ $metrics['ads_count'] ?? 0 }}</span>
                </a>

                <!-- Software & Website Orders Tab -->
                <a href="{{ route('orders.index', array_merge(request()->except('type', 'page'), ['type' => 'web_software'])) }}"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-2 {{ $currentType === 'web_software' ? 'bg-blue-600 text-white shadow-md' : 'bg-blue-50 text-blue-800 hover:bg-blue-200 hover:text-blue-950 hover:shadow-md' }}">
                    <span>💻</span>
                    <span>{{ __('Software & Website Orders') }}</span>
                    <span
                        class="px-1.5 py-0.2 rounded-full text-[10px] {{ $currentType === 'web_software' ? 'bg-blue-800 text-white' : 'bg-blue-200 text-blue-900' }}">{{ $metrics['soft_count'] ?? 0 }}</span>
                </a>
            </div>

            <div class="text-xs text-gray-500 font-semibold px-2">
                {{ __('Showing') }} <span class="font-bold text-gray-900">{{ $orders->total() }}</span>
                {{ __('orders') }}
            </div>
        </div>


        <!-- ============================================== -->
        <!-- STATUS-WISE DYNAMIC SUMMARY CARDS (COMPACT & SCROLLABLE WITH SCROLL PRESERVATION) -->
        <!-- ============================================== -->
        @if (!empty($availableStatuses))
            <div class="relative" id="status-scroll-container">
                <div class="flex items-center gap-3 overflow-x-auto pb-2 pt-1 scrollbar-thin scrollbar-thumb-gray-300"
                    id="status-cards-wrapper">
                    @foreach ($availableStatuses as $st)
                        @php
                            $summary = $statusSummaries[$st] ?? [
                                'count' => 0,
                                'total_amount' => 0,
                                'paid_amount' => 0,
                                'due_amount' => 0,
                            ];
                            $isCurrentStatus = request('status') === $st;
                            // একটি ইউনিক আইডি তৈরি করা হচ্ছে স্ক্রল পজিশন ট্র্যাক করার জন্য
                            $cardId = 'status-card-' . Str::slug($st);
                        @endphp
                        <a href="{{ route('orders.index', array_merge(request()->except('status', 'page'), ['status' => $st])) }}"
                            id="{{ $cardId }}"
                            class="bg-white p-3 rounded-xl border transition shadow-sm hover:shadow-md block shrink-0 w-56 {{ $isCurrentStatus ? 'border-indigo-600 ring-2 ring-indigo-500/20 bg-indigo-50/30 selected-status-card' : 'border-gray-200 hover:border-indigo-300' }}">

                            <div class="flex items-center justify-between">
                                <span style="font-size: 12px"
                                    class="text-2xs font-bold text-gray-800 uppercase tracking-wider truncate"
                                    title="{{ __($st) }}">
                                    {{ __($st) }}
                                </span>
                                <span style="font-size: 12px"
                                    class="text-2xs font-mono font-bold px-1.5 py-0.2 rounded-full {{ $summary['count'] > 0 ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $summary['count'] }} {{ __('Orders') }}
                                </span>
                            </div>

                            <div class="text-xs font-black font-mono text-gray-900 mt-1.5">
                                BDT {{ number_format($summary['total_amount']) }}
                            </div>

                            <div
                                class="mt-1.5 pt-1.5 border-t border-gray-100 flex items-center justify-between text-2xs font-mono">
                                <div>
                                    <span class="text-gray-400 text-[9px] block font-sans">{{ __('Paid:') }}</span>
                                    <span class="font-bold text-emerald-600">BDT
                                        {{ number_format($summary['paid_amount']) }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-gray-400 text-[9px] block font-sans">{{ __('Due:') }}</span>
                                    <span class="font-bold text-rose-600">BDT
                                        {{ number_format($summary['due_amount']) }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- JavaScript to Auto-Scroll to Active Status Card on Page Load -->
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const activeCard = document.querySelector('.selected-status-card');
                    if (activeCard) {
                        activeCard.scrollIntoView({
                            behavior: 'smooth',
                            inline: 'center',
                            block: 'nearest'
                        });
                    }
                });
            </script>
        @endif

        <!-- All 9 Due & Payment Breakdown Cards in a Single Line -->
        <div class="grid gap-2 overflow-x-auto pb-1" style="grid-template-columns: repeat(9, minmax(115px, 1fr));">

            <!-- 1. Initial Due Card -->
            <a href="{{ route('orders.index', array_merge(request()->except('due_type', 'page'), ['due_type' => 'initial'])) }}"
                class="bg-white p-2.5 rounded-xl border transition shadow-sm hover:shadow-md {{ request('due_type') === 'initial' ? 'border-rose-500 ring-2 ring-rose-500/20 bg-rose-50/30' : 'border-rose-200 bg-rose-50/20' }}">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[10px] font-bold text-indigo-700 uppercase tracking-tight truncate">💳
                        {{ __('Initial') }}</span>
                    <span
                        class="text-[9px] font-bold px-1 py-0.2 rounded bg-rose-100 text-indigo-700 font-mono">Due</span>
                </div>
                <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Due:
                    {{ number_format($metrics['initial_due']) }}</div>
                <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Coll:
                    {{ number_format($metrics['initial_collected']) }}</div>
            </a>

            @if (!in_array($currentType, ['creative', 'ads']))
                <!-- 2. Monthly Due Card -->
                <a href="{{ route('orders.index', array_merge(request()->except('due_type', 'page'), ['due_type' => 'monthly'])) }}"
                    class="bg-white p-2.5 rounded-xl border transition shadow-sm hover:shadow-md {{ request('due_type') === 'monthly' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-50/30' : 'border-amber-200 bg-amber-50/20' }}">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[10px] font-bold text-indigo-700 uppercase tracking-tight truncate">🗓️
                            {{ __('Monthly') }}</span>
                        <span
                            class="text-[9px] font-bold px-1 py-0.2 rounded bg-amber-100 text-indigo-700 font-mono">Due</span>
                    </div>
                    <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Due:
                        {{ number_format($metrics['monthly_due']) }}</div>
                    <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Coll:
                        {{ number_format($metrics['monthly_collected']) }}</div>
                </a>

                <!-- 3. Yearly Due Card -->
                <a href="{{ route('orders.index', array_merge(request()->except('due_type', 'page'), ['due_type' => 'yearly'])) }}"
                    class="bg-white p-2.5 rounded-xl border transition shadow-sm hover:shadow-md {{ request('due_type') === 'yearly' ? 'border-purple-500 ring-2 ring-purple-500/20 bg-purple-50/30' : 'border-purple-200 bg-purple-50/20' }}">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[10px] font-bold text-indigo-700 uppercase tracking-tight truncate">📅
                            {{ __('Yearly') }}</span>
                        <span
                            class="text-[9px] font-bold px-1 py-0.2 rounded bg-purple-100 text-indigo-700 font-mono">Due</span>
                    </div>
                    <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Due:
                        {{ number_format($metrics['yearly_due']) }}</div>
                    <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Coll:
                        {{ number_format($metrics['yearly_collected']) }}</div>
                </a>
            @endif

            <!-- 4. Today Initial Pay -->
            @if ($currentType === 'web_software' || $currentType === 'all')
                <a href="{{ route('orders.index', array_merge(request()->except('due_type', 'page'), ['type' => 'web_software', 'due_type' => 'today_initial'])) }}"
                    class="bg-white p-2.5 rounded-xl border transition shadow-sm hover:shadow-md {{ request('due_type') === 'today_initial' ? 'border-rose-600 ring-2 ring-rose-500/20 bg-rose-50/40' : 'border-gray-200' }}">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-tight truncate">⚡
                            {{ __('Today Initial Pay') }}</span>
                        <span
                            class="text-[9px] font-bold px-1 py-0.2 rounded bg-rose-100 text-emerald-600 font-mono">{{ $webCardSummaries['today_initial']['count'] }}</span>
                    </div>
                    <div class="text-[10px] font-mono font-bold text-emerald-600 truncate">Due:
                        {{ number_format($webCardSummaries['today_initial']['total_due']) }}</div>
                    <div class="text-[10px] font-mono font-bold text-emerald-600 truncate">Coll:
                        {{ number_format($webCardSummaries['today_initial']['total_collected']) }}</div>
                </a>

                <!-- 5. Today Renew Pay -->
                <a href="{{ route('orders.index', array_merge(request()->except('due_type', 'page'), ['type' => 'web_software', 'due_type' => 'today_renew'])) }}"
                    class="bg-white p-2.5 rounded-xl border transition shadow-sm hover:shadow-md {{ request('due_type') === 'today_renew' ? 'border-indigo-600 ring-2 ring-indigo-500/20 bg-indigo-50/40' : 'border-gray-200' }}">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-tight truncate">🔔
                            {{ __('Today Renew Pay') }}</span>
                        <span
                            class="text-[9px] font-bold px-1 py-0.2 rounded bg-indigo-100 text-emerald-600 font-mono">{{ $webCardSummaries['today_renew']['count'] }}</span>
                    </div>
                    <div class="text-[10px] font-mono font-bold text-emerald-600 truncate">Due:
                        {{ number_format($webCardSummaries['today_renew']['total_due']) }}</div>
                    <div class="text-[10px] font-mono font-bold text-emerald-600 truncate">Coll:
                        {{ number_format($webCardSummaries['today_renew']['total_collected']) }}</div>
                </a>

                <!-- 8. Today Upcoming Renew -->
                <a href="{{ route('orders.index', array_merge(request()->except('due_type', 'page'), ['type' => 'web_software', 'due_type' => 'today_upcoming_renew'])) }}"
                    class="bg-white p-2.5 rounded-xl border transition shadow-sm hover:shadow-md {{ request('due_type') === 'today_upcoming_renew' ? 'border-teal-600 ring-2 ring-teal-500/20 bg-teal-50/40' : 'border-gray-200' }}">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-tight truncate">🟢
                            {{ __('Today Upcoming Renew') }}</span>
                        <span
                            class="text-[9px] font-bold px-1 py-0.2 rounded bg-teal-100 text-emerald-600 font-mono">{{ $webCardSummaries['today_upcoming_renew']['count'] }}</span>
                    </div>
                    <div class="text-[10px] font-mono font-bold text-emerald-600 truncate">Due:
                        {{ number_format($webCardSummaries['today_upcoming_renew']['total_due']) }}</div>
                    <div class="text-[10px] font-mono font-bold text-emerald-600 truncate">Coll:
                        {{ number_format($webCardSummaries['today_upcoming_renew']['total_collected']) }}</div>
                </a>

                <!-- 6. Prev. Initial Pay -->
                <a href="{{ route('orders.index', array_merge(request()->except('due_type', 'page'), ['type' => 'web_software', 'due_type' => 'prev_initial'])) }}"
                    class="bg-white p-2.5 rounded-xl border transition shadow-sm hover:shadow-md {{ request('due_type') === 'prev_initial' ? 'border-rose-600 ring-2 ring-rose-500/20 bg-rose-50/40' : 'border-gray-200' }}">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[10px] font-bold text-indigo-700 uppercase tracking-tight truncate">⌛
                            {{ __('Prev. Initial Pay') }}</span>
                        <span
                            class="text-[9px] font-bold px-1 py-0.2 rounded bg-rose-100 text-indigo-700 font-mono">{{ $webCardSummaries['prev_initial']['count'] }}</span>
                    </div>
                    <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Due:
                        {{ number_format($webCardSummaries['prev_initial']['total_due']) }}</div>
                    <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Coll:
                        {{ number_format($webCardSummaries['prev_initial']['total_collected']) }}</div>
                </a>

                <!-- 7. Prev. Renew Pay -->
                <a href="{{ route('orders.index', array_merge(request()->except('due_type', 'page'), ['type' => 'web_software', 'due_type' => 'prev_renew'])) }}"
                    class="bg-white p-2.5 rounded-xl border transition shadow-sm hover:shadow-md {{ request('due_type') === 'prev_renew' ? 'border-amber-600 ring-2 ring-amber-500/20 bg-amber-50/40' : 'border-gray-200' }}">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[10px] font-bold text-indigo-700 uppercase tracking-tight truncate">⚠️
                            {{ __('Prev. Renew Pay') }}</span>
                        <span
                            class="text-[9px] font-bold px-1 py-0.2 rounded bg-amber-100 text-indigo-700 font-mono">{{ $webCardSummaries['prev_renew']['count'] }}</span>
                    </div>
                    <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Due:
                        {{ number_format($webCardSummaries['prev_renew']['total_due']) }}</div>
                    <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Coll:
                        {{ number_format($webCardSummaries['prev_renew']['total_collected']) }}</div>
                </a>



                <!-- 9. Prev Upcoming Renew -->
                <a href="{{ route('orders.index', array_merge(request()->except('due_type', 'page'), ['type' => 'web_software', 'due_type' => 'prev_upcoming_renew'])) }}"
                    class="bg-white p-2.5 rounded-xl border transition shadow-sm hover:shadow-md {{ request('due_type') === 'prev_upcoming_renew' ? 'border-orange-600 ring-2 ring-orange-500/20 bg-orange-50/40' : 'border-gray-200' }}">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[10px] font-bold text-indigo-700 uppercase tracking-tight truncate">⏳
                            {{ __('Prev Upcoming Renew') }}</span>
                        <span
                            class="text-[9px] font-bold px-1 py-0.2 rounded bg-orange-100 text-indigo-700 font-mono">{{ $webCardSummaries['prev_upcoming_renew']['count'] }}</span>
                    </div>
                    <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Due:
                        {{ number_format($webCardSummaries['prev_upcoming_renew']['total_due']) }}</div>
                    <div class="text-[10px] font-mono font-bold text-indigo-700 truncate">Coll:
                        {{ number_format($webCardSummaries['prev_upcoming_renew']['total_collected']) }}</div>
                </a>
            @endif

        </div>

        <!-- Filters & Search (Single Line - Compact Search & Wide Inputs) -->
        <div class="bg-white p-3 rounded-2xl border border-gray-200 shadow-sm">
            <form method="GET" action="{{ route('orders.index') }}"
                class="flex flex-wrap xl:flex-nowrap items-end gap-2">
                <input type="hidden" name="type" value="{{ $currentType }}">
                @if (request('per_page'))
                    <input type="hidden" name="per_page" value="{{ request('per_page') }}">
                @endif

                <!-- 1. Search (Fixed Small Width) -->
                <div class="w-56 shrink-0">
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1 truncate">
                        {{ __('Search') }}
                    </label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="{{ __('Order, client...') }}"
                        class="w-full text-xs py-1.5 px-2.5 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 font-mono">
                </div>

                <!-- 2. Service Category (Expanded & Large) -->
                <div class="flex-1 min-w-[130px]">
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1 truncate">
                        {{ __('Category') }}
                    </label>
                    <select name="category"
                        class="w-full text-xs py-1.5 pl-2.5 pr-7 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">{{ __('All Categories') }}</option>
                        @foreach ($serviceCategories as $cat)
                            <option value="{{ $cat }}" @selected(request('category') == $cat)>
                                {{ __($cat) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Country Filter -->
                <div class="flex-1 min-w-[130px]">
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1 truncate">
                        {{ __('Country') }}
                    </label>
                    <select name="country"
                        class="w-full text-xs py-1.5 pl-2.5 pr-7 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 font-medium">
                        <option value="">{{ __('All Countries') }}</option>
                        @foreach (['Saudi Arab', 'UAE', 'Qatar', 'Oman', 'Malaysia', 'Kuwait', 'Bahrain', 'Bangladesh', 'USA', 'UK', 'Canada', 'Australia', 'Others'] as $cnt)
                            <option value="{{ $cnt }}" @selected(request('country') === $cnt)>
                                {{ __($cnt) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 3. Order Source (Expanded & Large) -->
                <div class="flex-1 min-w-[120px]">
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1 truncate">
                        {{ __('Source') }}
                    </label>
                    <select name="order_source"
                        class="w-full text-xs py-1.5 pl-2.5 pr-7 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">{{ __('All Sources') }}</option>
                        @foreach (['PS Ads', 'PSC Ads', 'Repeat', 'Referral', 'Linkedin', 'Google', 'Facebook', 'YouTube', 'Office Contact', 'Local', 'Others'] as $source)
                            <option value="{{ $source }}" @selected(request('order_source') === $source)>
                                {{ __($source) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 4. Subscription System (Expanded & Large) -->
                <div class="flex-1 min-w-[135px]">
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1 truncate">
                        {{ __('Subscription') }}
                    </label>
                    <select name="subscription_system"
                        class="w-full text-xs py-1.5 pl-2.5 pr-7 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 font-medium">
                        <option value="">{{ __('All Systems') }}</option>
                        @foreach (['One-Time Payment', 'Monthly Subscription', 'Yearly Subscription'] as $subOpt)
                            <option value="{{ $subOpt }}" @selected(request('subscription_system') === $subOpt)>
                                {{ __($subOpt) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 5. Order Status (Expanded & Large) -->
                <div class="flex-1 min-w-[120px]">
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1 truncate">
                        {{ __('Status') }}
                    </label>
                    <select name="status"
                        class="w-full text-xs py-1.5 pl-2.5 pr-7 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">{{ __('All Statuses') }}</option>
                        @foreach ($availableStatuses as $st)
                            <option value="{{ $st }}" @selected(request('status') == $st)>
                                {{ __($st) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 6. From Date (Expanded & Large) -->
                <div class="flex-1 min-w-[130px]">
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1 truncate">
                        {{ __('From Date') }}
                    </label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}"
                        class="w-full text-xs py-1.5 px-2 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 font-mono">
                </div>

                <!-- 7. To Date (Expanded & Large) -->
                <div class="flex-1 min-w-[130px]">
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1 truncate">
                        {{ __('To Date') }}
                    </label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}"
                        class="w-full text-xs py-1.5 px-2 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 font-mono">
                </div>

                <!-- 8. Filter & Reset Buttons -->
                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="submit"
                        class="py-1.5 px-3.5 bg-gray-900 text-white rounded-lg text-xs font-semibold hover:bg-gray-800 transition whitespace-nowrap">
                        {{ __('Filter') }}
                    </button>

                    <a href="{{ route('orders.index', ['type' => $currentType]) }}"
                        class="py-1.5 px-3 bg-gray-100 text-gray-600 rounded-lg text-xs font-medium hover:bg-gray-200 transition whitespace-nowrap">
                        {{ __('Reset') }}
                    </a>
                </div>
            </form>
        </div>

        <!-- ============================================== -->
        <!-- DYNAMIC ORDERS TABLE (Matching Excel Formats)  -->
        <!-- ============================================== -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

            <!-- Table Top Header: Total Count & Per Page Selector (10 / 50 / 100 / All) -->
            <div
                class="px-5 py-3 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 bg-gray-50/70">
                <div class="flex items-center gap-2 text-xs text-gray-600">
                    <span class="font-semibold">{{ __('Total Found:') }}</span>
                    <strong
                        class="font-mono font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-100">
                        {{ $orders->total() }} {{ __('Orders') }}
                    </strong>
                    <span class="text-gray-400">|</span>
                    <span>
                        @if (request('per_page') === 'all')
                            {{ __('Showing all :total results on one page', ['total' => $orders->total()]) }}
                        @else
                            {{ __('Showing') }} <strong
                                class="font-mono text-gray-900">{{ $orders->firstItem() ?? 0 }} -
                                {{ $orders->lastItem() ?? 0 }}</strong> {{ __('of') }} <strong
                                class="font-mono text-gray-900">{{ $orders->total() }}</strong>
                        @endif
                    </span>
                </div>

                <!-- Per Page Switcher (10 / 50 / 100 / All) -->
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-gray-600 uppercase tracking-wider">{{ __('Show:') }}</span>
                    <div class="inline-flex rounded-lg border border-gray-200 bg-white p-0.5 shadow-2xs">
                        @foreach ([10, 50, 100, 'all'] as $opt)
                            @php
                                $currentPerPage = request('per_page', '15');
                                $isActive = $currentPerPage == (string) $opt;
                            @endphp
                            <a href="{{ request()->fullUrlWithQuery(['per_page' => $opt, 'page' => 1]) }}"
                                class="px-3 py-1 text-xs font-bold rounded-md transition {{ $isActive ? 'bg-indigo-600 text-white shadow-xs' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-100' }}">
                                {{ $opt === 'all' ? __('All') : $opt }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>


            <div class="overflow-x-auto">

                @if ($currentType === 'creative')
                    <!-- 🎨 CREATIVE ORDERS TABLE -->
                    <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                        <thead class="bg-indigo-50/70 text-indigo-900 font-bold uppercase tracking-wider">
                            <tr class="text-center">
                                <th class="py-3 px-3 whitespace-nowrap text-center w-12">{{ __('Actions') }}</th>
                                <th class="py-3 px-3 whitespace-nowrap">
                                    {{ __('Order ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">& Code</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Order ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Status</div>
                                </th>
                                <th class="py-3.5 px-4 whitespace-nowrap text-center">{{ __('Order Name ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">& Category</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Client & ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Contact Info</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Service') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">& Details</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Script') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Status</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Voice') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Status</div>
                                </th>
                                <th class="py-3.5 px-4">{{ __('Price & ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Payment (BDT)</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Service') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Provider</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Starting') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Date</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Complete') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Date</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Why Not ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Delivery</div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($orders as $order)
                                @php
                                    $meta = $order->meta ?? [];
                                    $scriptSt = $meta['script_status'] ?? ($meta['script_idea'] ?? '-');
                                    $voiceSt = $meta['voice_status'] ?? ($meta['voice_design'] ?? '-');
                                    $badgeColor = fn($st) => match ($st) {
                                        'Confirmed', 'No need' => 'bg-emerald-100 text-emerald-800',
                                        'Ready', 'Cl-Checking' => 'bg-blue-100 text-blue-800',
                                        'Not ready' => 'bg-amber-100 text-amber-800',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp
                                <tr class="hover:bg-indigo-50/20 transition text-center">
                                    @include('orders.partials._actions', ['order' => $order])
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <a href="{{ route('orders.show', $order) }}"
                                            class="font-bold font-mono text-indigo-600 hover:underline">
                                            {{ $order->order_code }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-2xs font-bold {{ in_array($order->status, ['Delivered', 'Delivery', 'Complete', 'Completed']) ? 'bg-emerald-100 text-emerald-800' : 'bg-indigo-100 text-indigo-800' }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>

                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-gray-800">{{ $order->title }}</div>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                            <!-- Service Category Badge -->
                                            <span
                                                class="px-2 py-0.5 bg-gray-100 text-gray-700 text-2xs font-semibold rounded-md">
                                                {{ __($order->service_category) }}
                                            </span>

                                            <!-- Order Source Badge (NEW) -->
                                            @if (!empty($order->order_source))
                                                <span
                                                    class="px-2 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200 text-2xs font-bold rounded-md">
                                                    🏷️ {{ $order->order_source }}
                                                </span>
                                            @endif

                                            <!-- Order Type Badge -->
                                            @if ($order->order_type && $order->order_type !== 'standard')
                                                <span
                                                    class="px-1.5 py-0.2 rounded text-[10px] font-bold uppercase {{ $order->order_type === 'creative' ? 'bg-indigo-100 text-indigo-800' : ($order->order_type === 'ads' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800') }}">
                                                    {{ $order->order_type }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <!-- Customer & Click-to-Copy Contact Info Column -->
                                    <td class="py-3.5 px-4 whitespace-nowrap"
                                        style="display: flex; flex-direction: column; gap: 10">
                                        @if ($order->customer)
                                            <a href="{{ route('customers.show', $order->customer) }}"
                                                class="font-medium text-gray-900 hover:text-indigo-600 block"
                                                title="{{ $order->customer->name ?: $order->customer->company_name }}">
                                                {{ Str::limit($order->customer->name ?: $order->customer->company_name, 10, '...') }}
                                            </a>

                                            @if (!empty($order->customer->whatsapp))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block">
                                                    <div class="text-2xs font-mono text-emerald-700 flex items-center gap-1 cursor-pointer group "
                                                        style="display: flex; justify-content: center; align-items: center"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->whatsapp }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy WhatsApp">
                                                        <span>💬</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->whatsapp }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif

                                            @if (!empty($order->customer->phone))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block">
                                                    <div class="text-2xs font-mono text-gray-700 flex items-center gap-1 cursor-pointer group"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->phone }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy Phone"
                                                        style="display: flex; justify-content: center; align-items: center">
                                                        <span>📞</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->phone }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif

                                            @if (!empty($order->customer->email))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block"
                                                    style="display: flex; justify-content: center; align-items: center">
                                                    <div class="text-2xs font-mono text-indigo-600 flex items-center gap-1 cursor-pointer group"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->email }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy Email">
                                                        <span>✉️</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->email }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-gray-800">{{ $order->title }}</div>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                            <!-- Service Category Badge -->
                                            <span
                                                class="px-2 py-0.5 bg-gray-100 text-gray-700 text-2xs font-semibold rounded-md">
                                                {{ __($order->service_category) }}
                                            </span>

                                            <!-- Order Source Badge (NEW) -->
                                            @if (!empty($order->order_source))
                                                <span
                                                    class="px-2 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200 text-2xs font-bold rounded-md">
                                                    🏷️ {{ $order->order_source }}
                                                </span>
                                            @endif

                                            <!-- Order Type Badge -->
                                            @if ($order->order_type && $order->order_type !== 'standard')
                                                <span
                                                    class="px-1.5 py-0.2 rounded text-[10px] font-bold uppercase {{ $order->order_type === 'creative' ? 'bg-indigo-100 text-indigo-800' : ($order->order_type === 'ads' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800') }}">
                                                    {{ $order->order_type }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-2xs font-bold {{ $badgeColor($scriptSt) }}">
                                            {{ $scriptSt }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-2xs font-bold {{ $badgeColor($voiceSt) }}">
                                            {{ $voiceSt }}
                                        </span>
                                    </td>

                                    <td class="py-3.5 px-4 whitespace-nowrap font-mono">
                                        <div class="font-bold text-gray-900">{{ __('BDT') }}
                                            {{ number_format($order->total_amount) }}</div>

                                        <div class="text-2xs text-emerald-600">{{ __('Paid') }}:
                                            {{ __('BDT') }} {{ number_format($order->paid_amount) }}</div>

                                        @php
                                            // মোট টাকা এবং পেইড টাকার পার্থক্য বের করা
                                            $balance = floatval($order->total_amount) - floatval($order->paid_amount);
                                        @endphp

                                        @if ($balance > 0)
                                            <!-- যদি বকেয়া বা ডিউ থাকে -->
                                            <div class="text-2xs text-rose-600 font-bold">
                                                {{ __('Due') }}: {{ __('BDT') }}
                                                {{ number_format($balance) }}
                                            </div>
                                        @elseif ($balance < 0)
                                            <!-- যদি ক্লায়েন্ট অতিরিক্ত টাকা (Over-paid / Advance) দিয়ে দেয় -->
                                            <div class="text-2xs text-amber-600 font-bold"
                                                title="Client has overpaid">
                                                {{ __('Over-paid') }}: {{ __('BDT') }}
                                                {{ number_format(abs($balance)) }}
                                            </div>
                                        @else
                                            <!-- যদি একদম মিলে যায় -->
                                            <div class="text-2xs text-emerald-600 font-bold">
                                                {{ __('Paid in Full') }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="py-3 px-3 whitespace-nowrap text-gray-800 font-medium">
                                        <div class="flex flex-col">
                                            <!-- Service Provider Name -->
                                            <span>{{ $meta['service_provider'] ?? '-' }}</span>

                                            <!-- Service Provider WhatsApp with Copy Feature -->
                                            @if (!empty($meta['service_provider_whatsapp']))
                                                @php
                                                    $waNum = preg_replace(
                                                        '/\D/',
                                                        '',
                                                        $meta['service_provider_whatsapp'],
                                                    );
                                                @endphp
                                                <div class="flex items-center gap-2 mt-0.5">
                                                    <!-- WhatsApp Chat Link -->
                                                    <a href="https://wa.me/{{ $waNum }}" target="_blank"
                                                        class="text-xs text-emerald-600 hover:text-emerald-700 font-mono font-semibold inline-flex items-center gap-1"
                                                        title="Open WhatsApp Chat">
                                                        <span>💬</span>
                                                        <span>{{ $meta['service_provider_whatsapp'] }}</span>
                                                    </a>

                                                    <!-- Copy Number Button -->
                                                    <button type="button"
                                                        @click="navigator.clipboard.writeText('{{ $meta['service_provider_whatsapp'] }}');$el.innerHTML = '✅ Copied'; setTimeout(() => $el.innerHTML = '📋 Copy', 1500);"
                                                        class="text-[10px] bg-gray-100 hover:bg-emerald-100 text-gray-600 hover:text-emerald-700 px-1.5 py-0.5 rounded font-semibold transition"
                                                        title="Copy WhatsApp Number">
                                                        📋 Copy
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="py-3 px-3 whitespace-nowrap font-mono text-gray-700">
                                        {{ $meta['starting_date'] ?? ($order->start_date?->format('Y-m-d') ?? '-') }}
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap font-mono text-gray-700">
                                        {{ $meta['complete_date'] ?? '-' }}
                                    </td>
                                    <td class="py-3 px-3 text-rose-700 font-medium max-w-[180px] truncate"
                                        title="{{ $meta['why_not_delivery'] ?? '' }}">
                                        {{ $meta['why_not_delivery'] ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center py-8 text-gray-400">
                                        {{ __('No Creative Orders found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @elseif($currentType === 'web_software')
                    <!-- 💻 SOFTWARE & WEBSITE ORDERS TABLE -->
                    <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                        <thead class="bg-blue-50/70 text-blue-900 font-bold uppercase tracking-wider">
                            <tr class="text-center">
                                <th class="py-3 px-3 whitespace-nowrap text-center w-12">{{ __('Actions') }}</th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Order') }}

                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">& Code</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Order') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Status</div>
                                </th>
                                <th class="py-3.5 px-4 whitespace-nowrap text-center">{{ __('Order Name ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">& Category</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Client & ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Contact Info</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Domain') }}</th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Initial Next ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Due Pay Date</div>
                                </th>
                                <th class="py-3.5 px-4">{{ __('Price &') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Payment (BDT)</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Subscription ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">System</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Subscription') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">/ Renew Fee</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Monthly ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Due</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Yearly ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Due</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Upcoming ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Renew Date</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Next Renew') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Payment Date</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center text-indigo-700 bg-indigo-50/50">
                                    {{ __('Developer ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Assign</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center text-purple-700 bg-purple-50/50">
                                    {{ __('Customization ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Assign</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Renew') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Status</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Service') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Category</div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($orders as $order)
                                @php
                                    $meta = $order->meta ?? [];
                                    $rawSub = $meta['subscription_system'] ?? 'One-Time Payment';
                                    $subLabel = match ($rawSub) {
                                        'One Time/No Subscription', 'No Subscription' => 'One-Time Payment',
                                        'Yearly Renewal', 'Yearly' => 'Yearly Subscription',
                                        'Monthly' => 'Monthly Subscription',
                                        default => $rawSub,
                                    };
                                    $renewSt = $meta['renew_status'] ?? 'Not Required';
                                    $renewBadge = match ($renewSt) {
                                        'Active' => 'bg-emerald-100 text-emerald-800',
                                        'Upcoming' => 'bg-blue-100 text-blue-800',
                                        'Due', 'Expired' => 'bg-rose-100 text-rose-800',
                                        'Cancelled' => 'bg-gray-200 text-gray-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    };

                                    // ডেভলপার এবং কাস্টমাইজেশন অ্যাসাইন ডেটা রিকভারি
                                    $developerName =
                                        $meta['developed_assign'] ??
                                        ($meta['developer_assign'] ?? ($order->projectManager?->name ?? '-'));
                                    $customizationName =
                                        $meta['customize_assign'] ?? ($meta['customization_assign'] ?? '-');
                                @endphp
                                <tr class="hover:bg-blue-50/20 transition">
                                    @include('orders.partials._actions', ['order' => $order])

                                    <!-- 1. Order Code -->
                                    <td class="py-3 px-3 whitespace-nowrap text-center">
                                        <a href="{{ route('orders.show', $order) }}"
                                            class="font-bold font-mono text-blue-700 hover:underline">
                                            {{ $order->order_code }}
                                        </a>
                                    </td>

                                    <!-- 2. Order Status -->
                                    <td class="py-3 px-3 whitespace-nowrap text-center">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-2xs font-bold {{ in_array($order->status, ['Delivered', 'Active', 'Delivery Ready']) ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>

                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-gray-800">{{ $order->title }}</div>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                            <!-- Service Category Badge -->
                                            <span
                                                class="px-2 py-0.5 bg-gray-100 text-gray-700 text-2xs font-semibold rounded-md">
                                                {{ __($order->service_category) }}
                                            </span>

                                            <!-- Order Source Badge (NEW) -->
                                            @if (!empty($order->order_source))
                                                <span
                                                    class="px-2 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200 text-2xs font-bold rounded-md">
                                                    🏷️ {{ $order->order_source }}
                                                </span>
                                            @endif

                                            <!-- Order Type Badge -->
                                            @if ($order->order_type && $order->order_type !== 'standard')
                                                <span
                                                    class="px-1.5 py-0.2 rounded text-[10px] font-bold uppercase {{ $order->order_type === 'creative' ? 'bg-indigo-100 text-indigo-800' : ($order->order_type === 'ads' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800') }}">
                                                    {{ $order->order_type }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Customer & Click-to-Copy Contact Info Column -->
                                    <td class="py-3.5 px-4 whitespace-nowrap"
                                        style="display: flex; flex-direction: column; gap: 10">
                                        @if ($order->customer)
                                            <a href="{{ route('customers.show', $order->customer) }}"
                                                class="font-medium text-gray-900 hover:text-indigo-600 block text-center"
                                                title="{{ $order->customer->name ?: $order->customer->company_name }}">
                                                {{ Str::limit($order->customer->name ?: $order->customer->company_name, 10, '...') }}
                                            </a>

                                            @if (!empty($order->customer->whatsapp))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block">
                                                    <div class="text-2xs font-mono text-emerald-700 flex items-center gap-1 cursor-pointer group "
                                                        style="display: flex; justify-content: center; align-items: center"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->whatsapp }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy WhatsApp">
                                                        <span>💬</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->whatsapp }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif

                                            @if (!empty($order->customer->phone))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block">
                                                    <div class="text-2xs font-mono text-gray-700 flex items-center gap-1 cursor-pointer group"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->phone }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy Phone"
                                                        style="display: flex; justify-content: center; align-items: center">
                                                        <span>📞</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->phone }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif

                                            @if (!empty($order->customer->email))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block"
                                                    style="display: flex; justify-content: center; align-items: center">
                                                    <div class="text-2xs font-mono text-indigo-600 flex items-center gap-1 cursor-pointer group"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->email }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy Email">
                                                        <span>✉️</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->email }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <!-- 5. Domain -->
                                    <td class="py-3 px-3 whitespace-nowrap text-center">
                                        @if (!empty($meta['domain']))
                                            <a href="{{ str_starts_with($meta['domain'], 'http') ? $meta['domain'] : 'https://' . $meta['domain'] }}"
                                                target="_blank"
                                                class="text-indigo-600 hover:underline text-2xs font-mono font-semibold block truncate max-w-[160px]">
                                                🌐 {{ $meta['domain'] }}
                                            </a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <!-- 6. Initial Next Due Pay Date -->
                                    <td class="py-3 px-3 whitespace-nowrap text-center font-mono text-gray-700">
                                        {{ $meta['initial_next_due_date'] ?? '-' }}
                                    </td>


                                    <td class="py-3.5 px-4 whitespace-nowrap text-center font-mono">
                                        <div class="font-bold text-gray-900">{{ __('BDT') }}
                                            {{ number_format($order->total_amount) }}</div>

                                        <div class="text-2xs text-emerald-600">{{ __('Paid') }}:
                                            {{ __('BDT') }} {{ number_format($order->paid_amount) }}</div>

                                        @php
                                            // মোট টাকা এবং পেইড টাকার পার্থক্য বের করা
                                            $balance = floatval($order->total_amount) - floatval($order->paid_amount);
                                        @endphp

                                        @if ($balance > 0)
                                            <!-- যদি বকেয়া বা ডিউ থাকে -->
                                            <div class="text-2xs text-rose-600 font-bold">
                                                {{ __('Due') }}: {{ __('BDT') }}
                                                {{ number_format($balance) }}
                                            </div>
                                        @elseif ($balance < 0)
                                            <!-- যদি ক্লায়েন্ট অতিরিক্ত টাকা (Over-paid / Advance) দিয়ে দেয় -->
                                            <div class="text-2xs text-amber-600 font-bold"
                                                title="Client has overpaid">
                                                {{ __('Over-paid') }}: {{ __('BDT') }}
                                                {{ number_format(abs($balance)) }}
                                            </div>
                                        @else
                                            <!-- যদি একদম মিলে যায় -->
                                            <div class="text-2xs text-emerald-600 font-bold">
                                                {{ __('Paid in Full') }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- 9. Subscription System -->
                                    <td class="py-3 px-3 whitespace-nowrap text-center font-semibold text-gray-900">
                                        {{ $subLabel }}
                                    </td>

                                    <!-- 10. Subscription / Renew Fee -->
                                    <td
                                        class="py-3 px-3 whitespace-nowrap text-center font-mono font-bold text-blue-700">
                                        {{ !empty($meta['subscription_fee']) ? number_format(floatval($meta['subscription_fee'])) : '-' }}
                                    </td>

                                    <!-- 11. Monthly Due -->
                                    <td
                                        class="py-3 px-3 whitespace-nowrap text-center font-mono font-semibold text-amber-700">
                                        {{ number_format(floatval($meta['monthly_due'] ?? 0)) }}
                                    </td>

                                    <!-- 12. Yearly Due -->
                                    <td
                                        class="py-3 px-3 whitespace-nowrap text-center font-mono font-semibold text-purple-700">
                                        {{ number_format(floatval($meta['yearly_due'] ?? 0)) }}
                                    </td>

                                    <!-- 13. Next Renew Payment Date -->
                                    <td class="py-3 px-3 whitespace-nowrap text-center font-mono text-gray-700">
                                        {{ $meta['upcoming_renew_date'] ?? '-' }}
                                    </td>

                                    <!-- 13. Next Renew Payment Date -->
                                    <td class="py-3 px-3 whitespace-nowrap text-center font-mono text-gray-700">
                                        {{ $meta['next_renew_date'] ?? '-' }}
                                    </td>

                                    <!-- 14. Developer Assign -->
                                    <td
                                        class="py-3 px-3 whitespace-nowrap text-center font-semibold text-indigo-900 bg-indigo-50/10">
                                        {{ $developerName }}
                                    </td>

                                    <!-- 15. Customization Assign -->
                                    <td
                                        class="py-3 px-3 whitespace-nowrap text-center font-semibold text-purple-900 bg-purple-50/10">
                                        {{ $customizationName }}
                                    </td>

                                    <!-- 16. Renew Status -->
                                    <td class="py-3 px-3 whitespace-nowrap text-center">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-2xs font-bold {{ $renewBadge }}">
                                            {{ $renewSt }}
                                        </span>
                                    </td>

                                    <!-- 17. Service Category -->
                                    <td class="py-3 px-3 whitespace-nowrap text-center font-semibold text-gray-800">
                                        {{ $order->service_category ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="18" class="text-center py-8 text-gray-400">
                                        {{ __('No Software or Website Orders found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @elseif($currentType === 'ads')
                    <!-- 📈 ADS CAMPAIGN ORDERS TABLE -->
                    <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                        <thead class="bg-amber-50/70 text-amber-900 font-bold uppercase tracking-wider">
                            <tr class="text-center">
                                <th class="py-3 px-3 whitespace-nowrap text-center w-12">{{ __('Actions') }}</th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Order') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">& Code</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Order') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Status</div>
                                </th>
                                <th class="py-3.5 px-4 whitespace-nowrap text-center">{{ __('Order Name') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">& Category</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Client & ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Contact Info</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Lifecycle') }}</th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Dollar ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Due ($)</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Total ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">$ Cost</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Total ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Days</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Total ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">BDT</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Total Dollar ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">($ Budget)</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('Starting') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Date</div>
                                </th>
                                <th class="py-3 px-3 whitespace-nowrap text-center">{{ __('End ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Date</div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($orders as $order)
                                @php
                                    $meta = $order->meta ?? [];
                                @endphp
                                <tr class="hover:bg-amber-50/20 transition">
                                    @include('orders.partials._actions', ['order' => $order])
                                    <td class="py-3 px-3 whitespace-nowrap text-center">
                                        <a href="{{ route('orders.show', $order) }}"
                                            class="font-bold font-mono text-amber-700 hover:underline">
                                            {{ $order->order_code }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap text-center">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-2xs font-bold {{ $order->status === 'Active' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>

                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-gray-800">{{ $order->title }}</div>
                                        <div class="flex items-center gap-1 mt-0.5">
                                            <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-2xs rounded-md">
                                                {{ __($order->service_category) }}
                                            </span>

                                            <!-- Order Source Badge (NEW) -->
                                            @if (!empty($order->order_source))
                                                <span
                                                    class="px-2 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200 text-2xs font-bold rounded-md">
                                                    🏷️ {{ $order->order_source }}
                                                </span>
                                            @endif

                                            @if ($order->order_type && $order->order_type !== 'standard')
                                                <span
                                                    class="px-1.5 py-0.2 rounded text-[10px] font-bold uppercase {{ $order->order_type === 'creative' ? 'bg-indigo-100 text-indigo-800' : ($order->order_type === 'ads' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800') }}">
                                                    {{ $order->order_type }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Customer & Click-to-Copy Contact Info Column -->
                                    <td class="py-3.5 px-4 whitespace-nowrap text-center"
                                        style="display: flex; flex-direction: column; gap: 10">
                                        @if ($order->customer)
                                            <a href="{{ route('customers.show', $order->customer) }}"
                                                class="font-medium text-gray-900 hover:text-indigo-600 block text-center"
                                                title="{{ $order->customer->name ?: $order->customer->company_name }}">
                                                {{ Str::limit($order->customer->name ?: $order->customer->company_name, 10, '...') }}
                                            </a>

                                            @if (!empty($order->customer->whatsapp))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block">
                                                    <div class="text-2xs font-mono text-emerald-700 flex items-center gap-1 cursor-pointer group "
                                                        style="display: flex; justify-content: center; align-items: center"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->whatsapp }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy WhatsApp">
                                                        <span>💬</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->whatsapp }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif

                                            @if (!empty($order->customer->phone))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block">
                                                    <div class="text-2xs font-mono text-gray-700 flex items-center gap-1 cursor-pointer group"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->phone }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy Phone"
                                                        style="display: flex; justify-content: center; align-items: center">
                                                        <span>📞</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->phone }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif

                                            @if (!empty($order->customer->email))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block"
                                                    style="display: flex; justify-content: center; align-items: center">
                                                    <div class="text-2xs font-mono text-indigo-600 flex items-center gap-1 cursor-pointer group"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->email }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy Email">
                                                        <span>✉️</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->email }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-3 whitespace-nowrap text-center">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-2xs font-bold {{ ($meta['time_to_run'] ?? '') === 'Daily Budget' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $meta['time_to_run'] ?? 'NA' }}
                                        </span>
                                    </td>

                                    <td
                                        class="py-3 px-3 whitespace-nowrap text-center font-mono font-bold text-rose-600">
                                        ${{ number_format(floatval($meta['dollar_due'] ?? 0), 2) }}
                                    </td>
                                    <td
                                        class="py-3 px-3 whitespace-nowrap text-center font-mono font-semibold text-gray-800">
                                        ${{ number_format(floatval($meta['total_dollar_cost'] ?? 0), 2) }}
                                    </td>
                                    <td
                                        class="py-3 px-3 whitespace-nowrap text-center font-mono font-semibold text-gray-900">
                                        {{ !empty($meta['total_days']) ? $meta['total_days'] . ' days' : '-' }}
                                    </td>
                                    <td
                                        class="py-3 px-3 whitespace-nowrap text-center font-mono font-bold text-gray-900">
                                        {{ number_format($order->total_amount) }}
                                    </td>
                                    <td
                                        class="py-3 px-3 whitespace-nowrap text-center font-mono font-bold text-amber-800">
                                        ${{ number_format(floatval($meta['total_dollar'] ?? ($order->total_amount > 0 ? $order->total_amount / 150 : 0)), 2) }}
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap text-center font-mono text-gray-700">
                                        {{ $meta['starting_date'] ?? ($order->start_date?->format('Y-m-d') ?? '-') }}
                                    </td>
                                    <td class="py-3 px-3 whitespace-nowrap text-center font-mono text-gray-700">
                                        {{ $meta['end_date'] ?? ($order->expected_delivery_date?->format('Y-m-d') ?? '-') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-8 text-gray-400">
                                        {{ __('No Ads Campaign Orders found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @else
                    <!-- 📋 ALL ORDERS STANDARD OVERVIEW TABLE -->
                    <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                        <thead class="bg-gray-50 text-gray-500 font-semibold uppercase">
                            <tr>
                                <th class="py-3.5 px-4 whitespace-nowrap text-center w-12">{{ __('Actions') }}</th>
                                <th class="py-3.5 px-4">{{ __('Order ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">& Code</div>
                                </th>
                                <th class="py-3.5 px-4 text-center">{{ __('Order Name ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">& Category</div>
                                </th>
                                <th class="py-3.5 text-center px-4">{{ __('Client & ') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Contact Info</div>
                                </th>
                                <th class="py-3.5 text-center px-4">{{ __('Price &') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Payment (BDT)</div>
                                </th>
                                <th class="py-3.5 text-center px-4">{{ __('Project') }}
                                    <div class="text-[10px] text-gray-500 font-semibold uppercase">Workspace</div>
                                </th>
                                <th class="py-3.5 text-center px-4">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($orders as $order)
                                <tr class="hover:bg-gray-50/60 transition">
                                    <td class="py-3.5 px-4 whitespace-nowrap text-center">
                                        <div class="relative inline-block text-left" x-data="{ open: false }"
                                            @click.outside="open = false">
                                            <button @click="open = !open" type="button"
                                                class="p-1.5 text-gray-500 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition focus:outline-none"
                                                title="{{ __('Actions') }}">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                    <circle cx="12" cy="5" r="1.75" />
                                                    <circle cx="12" cy="12" r="1.75" />
                                                    <circle cx="12" cy="19" r="1.75" />
                                                </svg>
                                            </button>

                                            <!-- Dropdown Menu -->
                                            <div x-show="open" x-cloak
                                                x-transition:enter="transition ease-out duration-100"
                                                x-transition:enter-start="transform opacity-0 scale-95"
                                                x-transition:enter-end="transform opacity-100 scale-100"
                                                x-transition:leave="transition ease-in duration-75"
                                                x-transition:leave-start="transform opacity-100 scale-100"
                                                x-transition:leave-end="transform opacity-0 scale-95"
                                                class="absolute left-0 z-50 mt-1 w-44 origin-top-left rounded-xl bg-white p-1.5 shadow-xl ring-1 ring-slate-900/10 focus:outline-none text-left"
                                                style="display: none;">

                                                <a href="{{ route('orders.show', ['order' => $order, 'return_to' => request()->fullUrl()]) }}"
                                                    class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 rounded-lg transition">
                                                    <svg class="w-4 h-4 text-indigo-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    <span>{{ __('View Details') }}</span>
                                                </a>

                                                <a href="{{ route('orders.edit', [$order, 'return_to' => request()->fullUrl()]) }}"
                                                    class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-amber-50 hover:text-amber-700 rounded-lg transition">
                                                    <svg class="w-4 h-4 text-amber-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    <span>{{ __('Edit Order') }}</span>
                                                </a>

                                                @if ($order->project)
                                                    <a href="{{ route('projects.show', $order->project) }}"
                                                        class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-indigo-700 hover:bg-indigo-50 rounded-lg transition">
                                                        <svg class="w-4 h-4 text-indigo-600" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                        </svg>
                                                        <span>{{ __('Project Workspace') }}</span>
                                                    </a>
                                                @endif

                                                <div class="my-1 border-t border-gray-100"></div>

                                                {{-- <form method="POST" action="{{ route('orders.destroy', $order) }}"
                                                    onsubmit="return confirm('{{ __('Are you sure you want to delete this order?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="w-full flex items-center gap-2 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 rounded-lg transition text-left">
                                                        <svg class="w-4 h-4 text-rose-500" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                        <span>{{ __('Delete') }}</span>
                                                    </button>
                                                </form> --}}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap text-center">
                                        <a href="{{ route('orders.show', $order) }}"
                                            class="font-bold text-indigo-600 hover:text-indigo-800">
                                            {{ $order->order_code }}
                                        </a>
                                        <div class="text-2xs text-gray-400">
                                            {{ $order->order_date ? $order->order_date->format('d M, Y') : '' }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <div class="font-semibold text-gray-800">{{ $order->title }}</div>
                                        <div class="flex items-center gap-1 mt-0.5"
                                            style="display: flex; justify-content: center; align-items: center;">
                                            <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-2xs rounded-md">
                                                {{ __($order->service_category) }}
                                            </span>
                                            <!-- Order Source Badge (NEW) -->
                                            @if (!empty($order->order_source))
                                                <span
                                                    class="px-2 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200 text-2xs font-bold rounded-md">
                                                    🏷️ {{ $order->order_source }}
                                                </span>
                                            @endif

                                            @if ($order->order_type && $order->order_type !== 'standard')
                                                <span
                                                    class="px-1.5 py-0.2 rounded text-[10px] font-bold uppercase {{ $order->order_type === 'creative' ? 'bg-indigo-100 text-indigo-800' : ($order->order_type === 'ads' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800') }}">
                                                    {{ $order->order_type }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Customer & Click-to-Copy Contact Info Column -->
                                    <td class="py-3.5 px-4 whitespace-nowrap text-center"
                                        style="display: flex; flex-direction: column; gap: 10">
                                        @if ($order->customer)
                                            <a href="{{ route('customers.show', $order->customer) }}"
                                                class="font-medium text-gray-900 hover:text-indigo-600 block text-center"
                                                title="{{ $order->customer->name ?: $order->customer->company_name }}">
                                                {{ Str::limit($order->customer->name ?: $order->customer->company_name, 10, '...') }}
                                            </a>

                                            @if (!empty($order->customer->whatsapp))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block">
                                                    <div class="text-2xs font-mono text-emerald-700 flex items-center gap-1 cursor-pointer group "
                                                        style="display: flex; justify-content: center; align-items: center"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->whatsapp }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy WhatsApp">
                                                        <span>💬</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->whatsapp }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif

                                            @if (!empty($order->customer->phone))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block">
                                                    <div class="text-2xs font-mono text-gray-700 flex items-center gap-1 cursor-pointer group"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->phone }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy Phone"
                                                        style="display: flex; justify-content: center; align-items: center">
                                                        <span>📞</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->phone }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif

                                            @if (!empty($order->customer->email))
                                                <div x-data="{ copied: false }"
                                                    class="relative inline-block mt-0.5 block"
                                                    style="display: flex; justify-content: center; align-items: center">
                                                    <div class="text-2xs font-mono text-indigo-600 flex items-center gap-1 cursor-pointer group"
                                                        @click="navigator.clipboard.writeText('{{ $order->customer->email }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                        title="Click to copy Email">
                                                        <span>✉️</span>
                                                        <span
                                                            class="group-hover:underline font-semibold">{{ $order->customer->email }}</span>
                                                    </div>
                                                    <span x-show="copied" x-cloak
                                                        class="absolute left-0 -top-6 bg-gray-900 text-white text-[10px] px-2 py-0.5 rounded shadow-md font-sans">
                                                        Copied! ✓
                                                    </span>
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="py-3.5 px-4 whitespace-nowrap text-center font-mono">
                                        <div class="font-bold text-gray-900">{{ __('BDT') }}
                                            {{ number_format($order->total_amount) }}</div>

                                        <div class="text-2xs text-emerald-600">{{ __('Paid') }}:
                                            {{ __('BDT') }} {{ number_format($order->paid_amount) }}</div>

                                        @php
                                            // মোট টাকা এবং পেইড টাকার পার্থক্য বের করা
                                            $balance = floatval($order->total_amount) - floatval($order->paid_amount);
                                        @endphp

                                        @if ($balance > 0)
                                            <!-- যদি বকেয়া বা ডিউ থাকে -->
                                            <div class="text-2xs text-rose-600 font-bold">
                                                {{ __('Due') }}: {{ __('BDT') }}
                                                {{ number_format($balance) }}
                                            </div>
                                        @elseif ($balance < 0)
                                            <!-- যদি ক্লায়েন্ট অতিরিক্ত টাকা (Over-paid / Advance) দিয়ে দেয় -->
                                            <div class="text-2xs text-amber-600 font-bold"
                                                title="Client has overpaid">
                                                {{ __('Over-paid') }}: {{ __('BDT') }}
                                                {{ number_format(abs($balance)) }}
                                            </div>
                                        @else
                                            <!-- যদি একদম মিলে যায় -->
                                            <div class="text-2xs text-emerald-600 font-bold">
                                                {{ __('Paid in Full') }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="py-3.5 px-4 whitespace-nowrap text-center"
                                        style="display: flex; justify-content: center; align-items: center;">
                                        @if ($order->project)
                                            <a href="{{ route('projects.show', $order->project) }}"
                                                class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-200">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                </svg>
                                                {{ $order->project->project_code }}
                                                ({{ $order->project->progress_percent }}%)
                                            </a>
                                        @else
                                            <form method="POST"
                                                action="{{ route('orders.initialize-project', $order) }}">
                                                @csrf
                                                <button type="submit"
                                                    class="text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-300 hover:bg-emerald-100 px-2 py-1 rounded-md transition flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                    {{ __('Start Project') }}
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap text-center">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $order->status === 'Delivered' || $order->status === 'Completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ __($order->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-8 text-gray-500">
                                        {{ __('No orders found.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif

            </div>

            <!-- Pagination -->
            @if ($orders->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
