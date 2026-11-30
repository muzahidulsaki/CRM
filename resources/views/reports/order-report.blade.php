<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Order & Country Report (Matrix)') }}
                </h2>
                <p class="text-xs text-slate-500 mt-1">Cross-breakdown matrix report categorized by services on rows and
                    countries on columns.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Filter Toolbar with Reset Button -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <form action="{{ route('reports.order-report') }}" method="GET"
                    class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Default Month') }}</label>
                        <input type="month" name="month" value="{{ request('month', date('Y-m')) }}"
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-indigo-500 outline-none font-mono">
                    </div>
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Custom Date From') }}</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}"
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-indigo-500 outline-none font-mono">
                    </div>
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('Custom Date To') }}</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}"
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-indigo-500 outline-none font-mono">
                    </div>
                    <div class="flex items-center space-x-2">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition shadow-xs">
                            Filter
                        </button>
                        @if (request()->anyFilled(['month', 'from_date', 'to_date']))
                            <a href="{{ route('reports.order-report') }}"
                                class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

       <!-- Matrix Excel-like Table with Solid CSS Grid Borders -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden" style="border-left: 2px solid #1e293b; border-right: 1px solid #1e293b;">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-xs font-mono text-center" style="border-collapse: collapse; width: 100%;">
                        <thead style="background-color: #0f172a; color: #ffffff; font-weight: bold; text-transform: uppercase;">
                            <tr>
                                <th style="padding: 14px 16px; text-align: left; position: sticky; left: 0; background-color: #0f172a; z-index: 25; border-right: 2px solid #334155; border-bottom: 2px solid #334155;">
                                    Order Report</th>
                                <th style="padding: 14px 12px; background-color: #312e81; color: #c7d2fe; border-right: 2px solid #334155; border-bottom: 2px solid #334155;">
                                    Total</th>
                                @foreach ($countries as $country)
                                    <th style="padding: 14px 12px; white-space: nowrap; border-right: 2px solid #334155; border-bottom: 2px solid #334155;">
                                        {{ $country }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody style="color: #0f172a; font-weight: 600;">
                            @foreach ($reportData as $serviceName => $data)
                                <tr class="hover:bg-slate-100 transition">
                                    <td style="padding: 12px 16px; text-align: left; font-weight: bold; color: #0f172a; position: sticky; left: 0; background-color: #ffffff; z-index: 20; border-right: 2px solid #080808; border-bottom: 2px solid #080808;">
                                        {{ $serviceName }}
                                    </td>
                                    <td style="padding: 12px; font-weight: 900; color: #312e81; background-color: #e0e7ff; border-right: 2px solid #080808; border-bottom: 2px solid #080808;">
                                        {{ $data['total'] > 0 ? $data['total'] : '-' }}
                                    </td>
                                    @foreach ($countries as $country)
                                        <td style="padding: 12px; border-right: 1px solid #080808; border-bottom: 1px solid #080808; {{ $data[$country] > 0 ? 'color: #065f46; font-weight: 900; background-color: #ecfdf5;' : 'color: #94a3b8; font-weight: normal;' }}">
                                            {{ $data[$country] > 0 ? $data[$country] : '-' }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background-color: #0f172a; color: #ffffff; font-weight: bold;">
                            <tr>
                                <td style="padding: 14px 16px; text-align: left; position: sticky; left: 0; background-color: #0f172a; z-index: 25; border-right: 2px solid #334155; border-top: 2px solid #334155; text-transform: uppercase;">
                                    Grand Total</td>
                                <td style="padding: 14px 12px; background-color: #1e1b4b; color: #93c5fd; font-weight: 900; font-size: 13px; border-right: 2px solid #334155; border-top: 2px solid #334155;">
                                    {{ $grandTotalOrders }}</td>
                                @foreach ($countries as $country)
                                    <td style="padding: 14px 12px; border-right: 2px solid #334155; border-top: 2px solid #334155; {{ $countryTotals[$country] > 0 ? 'color: #34d399; font-weight: 900;' : 'color: #94a3b8;' }}">
                                        {{ $countryTotals[$country] > 0 ? $countryTotals[$country] : '-' }}
                                    </td>
                                @endforeach
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
