<x-app-layout>

    <!-- 🖨️ স্ট্যান্ডার্ড প্রিন্ট ও পিডিএফ CSS স্টাইল -->
    <style>
        @media print {
            body * {
                visibility: hidden !important;
            }

            .printable-expense-section,
            .printable-expense-section * {
                visibility: visible !important;
            }

            .printable-expense-section {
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

            th,
            td {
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
                    Expenses & Office Costs
                </h2>
                <p class="text-xs text-slate-500 mt-1">Track rent, internet, VPS servers, advertising, and operational
                    overheads.</p>
            </div>
            <div class="flex items-center space-x-3">
                <!-- 🖨️ PDF Download & Print Buttons -->
                <button type="button" onclick="window.print()"
                    class="inline-flex items-center px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg shadow-sm transition"
                    title="Download / Save as PDF">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    {{ __('PDF Download') }}
                </button>

              

                <a href="{{ route('expenses.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Log New Expense
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <!-- Full-Width Container matching Order Management -->
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div
                    class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-lg shadow-sm text-sm font-medium no-print">
                    {{ session('success') }}
                </div>
            @endif

            <!-- KPI Metric Cards (Hidden on Print) -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 no-print">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="flex items-center justify-between text-slate-500 mb-1">
                        <span class="text-xs font-semibold">Total Expenses</span>
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div class="text-2xl font-black text-slate-900">{{ __('BDT') }}
                        {{ number_format($metrics['total_expenses']) }}</div>
                    <p class="text-[11px] text-slate-400 mt-1">All-time recorded outflow</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="flex items-center justify-between text-slate-500 mb-1">
                        <span class="text-xs font-semibold">Today's Expenses</span>
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="text-2xl font-black text-amber-600">{{ __('BDT') }}
                        {{ number_format($metrics['today_expenses']) }}</div>
                    <p class="text-[11px] text-slate-400 mt-1">{{ now()->format('d M, Y') }}</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="flex items-center justify-between text-slate-500 mb-1">
                        <span class="text-xs font-semibold">This Month</span>
                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div class="text-2xl font-black text-purple-600">{{ __('BDT') }}
                        {{ number_format($metrics['month_expenses']) }}</div>
                    <p class="text-[11px] text-slate-400 mt-1">{{ now()->format('F Y') }}</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="flex items-center justify-between text-slate-500 mb-1">
                        <span class="text-xs font-semibold">Recurring Trackers</span>
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <div class="text-2xl font-black text-blue-600">{{ $metrics['recurring_count'] }}</div>
                    <p class="text-[11px] text-slate-400 mt-1">Rent, servers & bills</p>
                </div>
            </div>

            <!-- Standard Single-Line Responsive Filter Toolbar (Hidden on Print) -->
            <style>
                .expense-filter-grid {
                    display: grid;
                    grid-template-columns: 1fr;
                    gap: 12px;
                    align-items: end;
                }

                @media (min-width: 640px) {
                    .expense-filter-grid {
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                    }
                }

                @media (min-width: 1024px) {
                    .expense-filter-grid {
                        grid-template-columns: 2fr 1.25fr 1.15fr 1fr 1fr auto;
                    }
                }

                .expense-filter-input {
                    height: 38px;
                    width: 100%;
                    background-color: #ffffff;
                    border: 1px solid #cbd5e1;
                    border-radius: 8px;
                    padding: 0 12px;
                    font-size: 12px;
                    font-weight: 600;
                    color: #1e293b;
                    outline: none;
                    transition: border-color 0.15s, box-shadow 0.15s;
                }

                .expense-filter-input:focus {
                    border-color: #e11d48;
                    box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.1);
                }
            </style>

            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs no-print">
                <form action="{{ route('expenses.index') }}" method="GET" class="expense-filter-grid">
                    <input type="hidden" name="filter_all" value="1">

                    <!-- Search Input -->
                    <div>
                        <label
                            class="block text-[11px] font-bold text-slate-600 uppercase tracking-wide mb-1">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="expense-filter-input" placeholder="Search Title, Expense #, Vendor...">
                    </div>

                    <!-- Category Dropdown -->
                    <div>
                        <label
                            class="block text-[11px] font-bold text-slate-600 uppercase tracking-wide mb-1">Category</label>
                        <select name="category" class="expense-filter-input">
                            <option value="">All Categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}"
                                    {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Month Picker -->
                    <div>
                        <label
                            class="block text-[11px] font-bold text-slate-600 uppercase tracking-wide mb-1">Month</label>
                        <input type="month" name="month" value="{{ request('month', now()->format('Y-m')) }}"
                            class="expense-filter-input">
                    </div>

                    <!-- From Date -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wide mb-1">From
                            Date</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                            class="expense-filter-input">
                    </div>

                    <!-- To Date -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wide mb-1">To
                            Date</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                            class="expense-filter-input">
                    </div>

                    <!-- Filter & Reset Buttons -->
                    <div class="flex items-center gap-2">
                        <button type="submit" style="height: 38px;"
                            class="px-5 bg-slate-900 hover:bg-black text-white font-bold rounded-lg text-xs transition shadow-sm whitespace-nowrap cursor-pointer">
                            Filter
                        </button>
                        @if (request()->anyFilled(['search', 'category', 'month', 'start_date', 'end_date']))
                            <a href="{{ route('expenses.index', ['reset' => 1]) }}" style="height: 38px;"
                                class="inline-flex items-center px-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-xs transition whitespace-nowrap">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Table Header Stats Info (Hidden on Print) -->
            <div class="flex items-center justify-between px-1 text-xs text-slate-500 font-semibold no-print">
                <span>Total Found: <span class="text-slate-900 font-bold">{{ $expenses->total() }}</span>
                    Expenses</span>
                <span>Showing {{ $expenses->firstItem() ?? 0 }} - {{ $expenses->lastItem() ?? 0 }} of
                    {{ $expenses->total() }}</span>
            </div>

            <!-- Full-Width Expenses Table (Printable Section) -->
            <div
                class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden printable-expense-section">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3.5">Expense #</th>
                                <th class="px-6 py-3.5">Category</th>
                                <th class="px-6 py-3.5">Expense Details</th>
                                <th class="px-6 py-3.5">Date</th>
                                <th class="px-6 py-3.5">Paid To</th>
                                <th class="px-6 py-3.5">Method</th>
                                <th class="px-6 py-3.5 text-right">Amount ({{ __('BDT') }})</th>
                                <th class="px-6 py-3.5 text-right no-print">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse($expenses as $exp)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-slate-800">
                                        {{ $exp->expense_no }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2.5 py-1 rounded-md font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                            {{ $exp->category }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-900">{{ $exp->title }}</div>
                                        @if ($exp->is_recurring)
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 mt-1 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">&bull;
                                                Recurring ({{ $exp->recurring_frequency }})</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-slate-500 font-medium">
                                        {{ optional($exp->expense_date)->format('d M, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-slate-600">
                                        {{ $exp->paid_to ?? 'Internal / General' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-700">
                                            {{ $exp->payment_method }}
                                        </span>
                                    </td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-right font-black text-rose-600 text-sm">
                                        {{ __('BDT') }} {{ number_format($exp->amount) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right space-x-1.5 no-print">
                                        <a href="{{ route('expenses.show', $exp) }}"
                                            class="inline-flex items-center px-2.5 py-1 bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-700 font-semibold text-xs rounded-lg transition">
                                            View
                                        </a>
                                        <a href="{{ route('expenses.edit', $exp) }}"
                                            class="inline-flex items-center px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-lg transition">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-slate-400 font-medium">
                                        No expenses found for this period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($expenses->hasPages())
                    <div class="p-4 border-t border-slate-200 bg-slate-50/50 no-print">
                        {{ $expenses->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
