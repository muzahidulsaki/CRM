<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Net Profit & P&L Report') }}
                </h2>
                <p class="text-xs text-slate-500 mt-1">Comprehensive financial statement showing total earnings, expenses, and net profit.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- 1. Executive KPI Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4">
                <!-- Total Income Card -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Income</span>
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                    </div>
                    <div class="text-lg font-black text-emerald-600 font-mono tracking-tight">+ BDT {{ number_format($totalIncome, 2) }}</div>
                    <p class="text-[10px] text-slate-400 mt-1">Collections & Other Incomes</p>
                </div>

                <!-- Total Expense Card -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Expense</span>
                        <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                        </div>
                    </div>
                    <div class="text-lg font-black text-rose-600 font-mono tracking-tight">- BDT {{ number_format($totalExpense, 2) }}</div>
                    <p class="text-[10px] text-slate-400 mt-1">Operating Expenses</p>
                </div>

                <!-- VE Expense Card -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">VE Expense</span>
                        <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </div>
                    </div>
                    <div class="text-lg font-black text-rose-600 font-mono tracking-tight">- BDT {{ number_format($veExpense, 2) }}</div>
                    <p class="text-[10px] text-slate-400 mt-1">Video Editor Payouts</p>
                </div>

                <!-- Total Outflow Card -->
                <div class="bg-rose-50/85 p-5 rounded-2xl border border-rose-200 shadow-xs hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Total Expense (Cost)</span>
                        <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        </div>
                    </div>
                    <div class="text-lg font-black text-rose-700 font-mono tracking-tight">- BDT {{ number_format($totalExpense + $veExpense, 2) }}</div>
                    <p class="text-[10px] text-rose-500 mt-1">Combined Costs & Payouts</p>
                </div>

                <!-- Net Profit Card -->
                <div class="bg-indigo-900 text-white p-5 rounded-2xl shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-bold text-indigo-200 uppercase tracking-wider">Net Profit</span>
                        <div class="w-8 h-8 rounded-xl bg-indigo-800 text-emerald-400 flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                    </div>
                    <div class="text-lg font-black text-emerald-400 font-mono tracking-tight">BDT {{ number_format($totalProfit, 2) }}</div>
                    <p class="text-[10px] text-indigo-300 mt-1">Final Earnings</p>
                </div>
            </div>

            <!-- 2. Filter Toolbar -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <form action="{{ route('net-profit.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Default Month') }}</label>
                        <input type="month" name="month" value="{{ request('month', date('Y-m')) }}"
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-indigo-500 outline-none font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Custom Date From') }}</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}"
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-indigo-500 outline-none font-mono">
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="flex-1">
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Custom Date To') }}</label>
                            <input type="date" name="to_date" value="{{ request('to_date') }}"
                                class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-indigo-500 outline-none font-mono">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition shadow-xs">
                            Filter
                        </button>
                        @if(request()->anyFilled(['month', 'from_date', 'to_date']))
                            <a href="{{ route('net-profit.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- 3. Financial Statement Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <table class="min-w-full divide-y divide-slate-200 text-xs font-medium">
                    <thead class="bg-slate-50 text-slate-700 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-left">Report Particulars</th>
                            <th class="px-6 py-4 text-right">Calculation Type / Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-800 font-mono">

                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-sans font-semibold text-slate-700 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Client Collections
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-emerald-600">+ BDT {{ number_format($clientCollection, 2) }}</td>
                        </tr>
                         <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-sans font-semibold text-slate-700 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Others Income
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-emerald-600">+ BDT {{ number_format($othersIncome, 2) }}</td>
                        </tr>
                        <!-- Total Income Row (Custom Soft Green) -->
                        <tr class="hover:bg-emerald-100/50 transition font-bold" style="background-color: #bee9be;">
                            <td class="px-6 py-4 font-sans text-emerald-950 font-black">Total Income</td>
                            <td class="px-6 py-4 text-right font-black text-emerald-900 text-sm">+ BDT {{ number_format($totalIncome, 2) }}</td>
                        </tr>
                         <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-sans font-semibold text-slate-700 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span> VE Expense (Video Editors)
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-rose-600">- BDT {{ number_format($veExpense, 2) }}</td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-sans font-semibold text-slate-700 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span> Total Expense
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-rose-600">- BDT {{ number_format($totalExpense, 2) }}</td>
                        </tr>

                        <!-- Total Expense Row (Custom Soft Red) -->
                        <tr class="hover:bg-rose-100/50 transition font-bold" style="background-color: #f7d7d7;">
                            <td class="px-6 py-4 font-sans text-rose-950 font-black">Total Expense (Cost)</td>
                            <td class="px-6 py-4 text-right font-black text-rose-900 text-sm">- BDT {{ number_format($totalExpense + $veExpense, 2) }}</td>
                        </tr>
                    </tbody>
                    <tfoot class="bg-slate-900 text-white font-mono font-bold text-sm">
                        <tr>
                            <td class="px-6 py-4 uppercase font-sans tracking-wider">Total Profit (Net)</td>
                            <td class="px-6 py-4 text-right font-black text-emerald-400 text-base">
                                BDT {{ number_format($totalProfit, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
