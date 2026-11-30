<x-app-layout>

    <!-- 🖨️ স্ট্যান্ডার্ড প্রিন্ট ও পিডিএফ CSS স্টাইল -->
    <style>
        @media print {
            body * {
                visibility: hidden !important;
            }
            .printable-collection-section, .printable-collection-section * {
                visibility: visible !important;
            }
            .printable-collection-section {
                position: absolute !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
                box-shadow: none !important;
                border: none !important;
            }
            .no-print {
                display: none !important;
            }
            table {
                font-size: 9px !important;
                border-collapse: collapse !important;
                width: 100% !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            th, td {
                padding: 6px 8px !important;
                border: 1px solid #94a3b8 !important;
                color: #000000 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            thead th {
                background-color: #0f172a !important;
                color: #ffffff !important;
            }
            tfoot tr {
                background-color: #f1f5f9 !important;
            }
            @page {
                size: landscape;
                margin: 8mm;
            }
        }
    </style>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Client Collections & Money Receipts') }}
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    {{ __('Track all cash, bank, and mobile financial inflows received from clients.') }}
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <!-- 🖨️ PDF Download & Print Buttons -->
                <button type="button" onclick="window.print()"
                    class="inline-flex items-center px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg shadow-sm transition"
                    title="Download / Save as PDF">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    {{ __('PDF Download') }}
                </button>

              

                <a href="{{ route('client-payments.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    {{ __('Record New Payment') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-12xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- KPI Metric Cards (Hidden on Print) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 no-print">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">{{ __('This Year Collection') }}</div>
                    <div class="text-2xl font-black text-slate-900 font-mono">BDT {{ number_format($metrics['year_collected']) }}</div>
                    <p class="text-[11px] text-slate-400 mt-1">Total inflow for {{ date('Y') }}</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">{{ __('This Month Collection') }}</div>
                    <div class="text-2xl font-black text-indigo-600 font-mono">BDT {{ number_format($metrics['month_collected']) }}</div>
                    <p class="text-[11px] text-slate-400 mt-1">{{ now()->format('F Y') }}</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">{{ __('Today Collection') }}</div>
                    <div class="text-2xl font-black text-emerald-600 font-mono">BDT {{ number_format($metrics['today_collected']) }}</div>
                    <p class="text-[11px] text-slate-400 mt-1">{{ now()->format('d M, Y') }}</p>
                </div>
            </div>

            <!-- Filter Toolbar (Hidden on Print) -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs no-print">
                <form action="{{ route('client-payments.index') }}" method="GET"
                    class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-6 gap-3 items-end">

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">{{ __('Search') }}</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Receipt #, Client...">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">{{ __('Default Month') }}</label>
                        <input type="month" name="month" value="{{ request('month', date('Y-m')) }}"
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">{{ __('From Date') }}</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}"
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">{{ __('To Date') }}</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}"
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">{{ __('Method') }}</label>
                        <select name="payment_method"
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">{{ __('All Methods') }}</option>
                            @foreach ($methods as $m)
                                <option value="{{ $m }}" {{ request('payment_method') === $m ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center space-x-2">
                        <button type="submit"
                            class="flex-1 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg transition shadow-sm">
                            {{ __('Filter') }}
                        </button>
                        @if (request()->anyFilled(['search', 'month', 'from_date', 'to_date', 'payment_method']))
                            <a href="{{ route('client-payments.index') }}"
                                class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition">
                                {{ __('Reset') }}
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Payments Table (Printable Section) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden printable-collection-section">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3">{{ __('Date') }}</th>
                                <th class="px-4 py-3">{{ __('Order Source') }}</th>
                                <th class="px-4 py-3">{{ __('Client') }}</th>
                                <th class="px-4 py-3">{{ __('Service Category') }}</th>
                                <th class="px-4 py-3">{{ __('Current Country') }}</th>
                                <th class="px-4 py-3">{{ __('Business Country') }}</th>
                                <th class="px-4 py-3">{{ __('Method') }}</th>
                                <th class="px-4 py-3 text-right">{{ __('Amount Collected') }}</th>
                                <th class="px-4 py-3 text-right no-print">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @php $sumTotal = 0; @endphp
                            @forelse($payments as $p)
                                @php
                                    $sumTotal += $p->amount;
                                    $lead = $p->customer?->lead;
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-4 py-3.5 whitespace-nowrap text-slate-500 font-mono">
                                        {{ $p->payment_date->format('d M, Y') }}
                                    </td>
                                    <td class="px-4 py-3.5 font-semibold text-slate-800">
                                        {{ $p->order->order_source ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-slate-900">{{ $p->customer->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $p->payment_no }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-600">
                                        {{ $p->order->service_category ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-600">
                                        {{ $lead->current_country ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-600">
                                        {{ $lead->business_country ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                            {{ $p->payment_method }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-right font-black text-emerald-600 text-sm font-mono">
                                        BDT {{ number_format($p->amount) }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-right no-print">
                                        <a href="{{ route('client-payments.show', $p) }}"
                                            class="inline-flex items-center px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded transition">
                                            {{ __('Receipt ↗') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-5 py-10 text-center text-slate-400 font-medium">
                                        {{ __('No client payments recorded matching this filter.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($payments->isNotEmpty())
                            <tfoot class="bg-slate-50 font-mono font-bold text-slate-900 border-t-2 border-slate-200">
                                <tr>
                                    <td colspan="7" class="px-4 py-3.5 text-right uppercase text-slate-600 font-sans font-bold">
                                        {{ __('Total Collection:') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-black text-emerald-700 text-sm font-mono">
                                        BDT {{ number_format($sumTotal) }}
                                    </td>
                                    <td class="no-print"></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                @if ($payments->hasPages())
                    <div class="p-4 border-t border-slate-200 bg-white no-print">
                        {{ $payments->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
