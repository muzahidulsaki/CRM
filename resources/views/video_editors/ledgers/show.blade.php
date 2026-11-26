<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ $videoEditor->name }} - {{ __('Ledger History') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    📞 {{ $videoEditor->whatsapp ?? $videoEditor->mobile }} | Rate: BDT
                    {{ number_format($videoEditor->rate, 2) }}/s |
                    Detailed Transactions & Orders Matching Excel Format
                </p>
            </div>
            <div class="flex items-center gap-2 print:hidden">
                <button type="button" onclick="window.print()"
                    class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-xl text-xs transition shadow-sm">
                    🖨️ Print Ledger
                </button>
                <a href="{{ route('video-editors.ledgers.index') }}"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl text-xs transition">
                    ← Back to Summary
                </a>
            </div>
        </div>
    </x-slot>

    <div class="w-full space-y-6 py-6">
        @if (session('success'))
            <div
                class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-lg shadow-sm text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div
                class="p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 rounded-r-lg shadow-sm text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900">{{ __('Detailed Transactions & Orders') }}</h3>
                <span class="text-xs font-mono font-bold text-gray-500">
                    Total Records: {{ $ledgers->count() }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                            <th class="p-3">S/N</th>
                            <th class="p-3">Order Status</th>
                            <th class="p-3">Start Date</th>
                            <th class="p-3">Complete Date</th>
                            <th class="p-3">Project Name</th>
                            <th class="p-3">Client WhatsApp</th>
                            <th class="p-3">Per S Rate</th>
                            <th class="p-3 bg-amber-50">Pending Second</th>
                            <th class="p-3 bg-emerald-50">Receivable Second</th>
                            <th class="p-3 bg-amber-50">Pending Amount</th>
                            <th class="p-3 bg-emerald-50">Receivable Amount</th>
                            <th class="p-3">Prev Balance</th>
                            <th class="p-3">Total Balance</th>
                            <th class="p-3 text-emerald-700">Pay Amount</th>
                            <th class="p-3 text-rose-600">Net Balance</th>
                            <th class="p-3">Transaction History / Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium text-gray-800">
                        @forelse ($ledgers as $index => $ledger)
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="p-3 font-mono text-gray-500">{{ $index + 1 }}</td>
                                <td class="p-3 font-semibold">
                                    <span
                                        class="px-2 py-1 rounded text-[10px] {{ in_array($ledger->order_status, ['Delivery', 'Delivered', 'Closed', 'Paid']) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $ledger->order_status ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="p-3 font-mono text-gray-600">
                                    {{ $ledger->start_date ? \Carbon\Carbon::parse($ledger->start_date)->format('d M, Y') : '-' }}
                                </td>
                                <td class="p-3 font-mono text-gray-600">
                                    {{ $ledger->complete_date ? \Carbon\Carbon::parse($ledger->complete_date)->format('d M, Y') : '-' }}
                                </td>
                                <td class="p-3 font-bold text-gray-900">
                                    {{ $ledger->project_name ?? ($ledger->order->title ?? 'N/A') }}
                                </td>
                                <td class="p-3 font-mono text-gray-600">{{ $ledger->client_whatsapp ?? '-' }}</td>
                                <td class="p-3 font-mono font-bold">BDT
                                    {{ number_format($ledger->per_second_rate, 2) }}</td>
                                <td class="p-3 font-mono bg-amber-50/50 font-bold text-amber-800">
                                    {{ $ledger->pending_second }}s</td>
                                <td class="p-3 font-mono bg-emerald-50/50 font-bold text-emerald-800">
                                    {{ $ledger->receivable_second }}s</td>
                                <td class="p-3 font-mono bg-amber-50/50 font-bold text-amber-900">BDT
                                    {{ number_format($ledger->pending_amount, 2) }}</td>
                                <td class="p-3 font-mono bg-emerald-50/50 font-bold text-emerald-900">BDT
                                    {{ number_format($ledger->receivable_amount, 2) }}</td>
                                <td class="p-3 font-mono font-bold text-gray-700">BDT
                                    {{ number_format($ledger->calc_prev_balance, 2) }}</td>
                                <td class="p-3 font-mono font-bold text-gray-900">BDT
                                    {{ number_format($ledger->calc_total_balance, 2) }}</td>
                                <td class="p-3 font-mono font-bold text-emerald-700">BDT
                                    {{ number_format($ledger->pay_amount, 2) }}</td>
                                <td class="p-3 font-mono font-bold text-rose-600">BDT
                                    {{ number_format($ledger->calc_net_balance, 2) }}</td>
                                <td class="p-3 text-gray-600">
                                    @if ($ledger->payment_method)
                                        <div class="font-semibold text-emerald-800">
                                            Paid via {{ $ledger->payment_method }}
                                            @if ($ledger->transaction_date)
                                                <span class="text-[10px] font-mono text-gray-400">
                                                    ({{ \Carbon\Carbon::parse($ledger->transaction_date)->format('d M, Y') }})
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                    <div class="text-[11px] text-gray-500">{{ $ledger->notes }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="16" class="p-6 text-center text-gray-400">
                                    {{ __('No ledger history found for this editor.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                @if ($ledgers->isNotEmpty())
                        @php
                            $sumPendingSec    = $ledgers->sum('pending_second');
                            $sumReceivableSec = $ledgers->sum('receivable_second');
                            $sumPendingAmt    = $ledgers->sum('pending_amount');
                            $sumReceivableAmt = $ledgers->sum('receivable_amount');
                            $latestPrevBal    = floatval($ledgers->first()->calc_prev_balance ?? 0);
                            $sumTotalBal      = round($sumReceivableAmt, 2);
                            $sumPaid          = $ledgers->sum('pay_amount');
                            $sumNetDue        = max(0, round($sumTotalBal - $sumPaid, 2));
                        @endphp
                        <tfoot class="bg-gray-100 border-t-2 border-gray-300 font-bold text-gray-900">
                            <tr>
                                <td colspan="7" class="p-3 text-right uppercase">Total Summary:</td>
                                <td class="p-3 font-mono text-amber-800">{{ $sumPendingSec }}s</td>
                                <td class="p-3 font-mono text-emerald-800">{{ $sumReceivableSec }}s</td>
                                <td class="p-3 font-mono text-amber-900">BDT {{ number_format($sumPendingAmt, 2) }}</td>
                                <td class="p-3 font-mono text-emerald-900">BDT {{ number_format($sumReceivableAmt, 2) }}</td>
                                <td class="p-3 font-mono text-gray-700">BDT {{ number_format($latestPrevBal, 2) }}</td>
                                <td class="p-3 font-mono text-gray-900">BDT {{ number_format($sumTotalBal, 2) }}</td>
                                <td class="p-3 font-mono text-emerald-700">BDT {{ number_format($sumPaid, 2) }}</td>
                                <td class="p-3 font-mono text-rose-600 text-sm">BDT {{ number_format($sumNetDue, 2) }}</td>
                                <td class="p-3"></td>
                            </tr>
                        </tfoot>
                    @endif

                </table>
            </div>
        </div>
    </div>
</x-app-layout>
