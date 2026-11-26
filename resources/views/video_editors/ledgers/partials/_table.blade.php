<div class="overflow-x-auto">
    <table class="w-full text-left border-collapse text-xs">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200 text-[10px] uppercase tracking-wider text-gray-600 font-bold">
                <th class="py-3.5 px-4">Editor</th>
                <th class="py-3.5 px-3 text-center">Orders</th>
                <th class="py-3.5 px-3 text-center">Pending Sec</th>
                <th class="py-3.5 px-3 text-center">Receivable Sec</th>
                <th class="py-3.5 px-3 text-right">Pending Amt</th>
                <th class="py-3.5 px-3 text-right">Receivable Amt (+)</th>
                <th class="py-3.5 px-3 text-right">Prev Balance</th>
                <th class="py-3.5 px-3 text-right">Total Balance</th>
                <th class="py-3.5 px-3 text-right">Pay Amount (-)</th>
                <th class="py-3.5 px-4 text-right">Net Payable</th>
                <th class="py-3.5 px-4 text-center print:hidden">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 text-gray-800 bg-white">
            @forelse ($editorSummaries as $summary)
                <tr class="hover:bg-gray-50 transition">
                    <!-- Editor Name & Subtext -->
                    <td class="py-4 px-4">
                        <div class="font-bold text-gray-900 text-sm">{{ $summary['editor']->name }}</div>
                        <div class="text-[11px] text-gray-500 font-mono mt-0.5">
                            📞 {{ $summary['editor']->whatsapp ?? $summary['editor']->mobile }} • BDT {{ number_format($summary['editor']->rate, 2) }}/s
                        </div>
                    </td>

                    <!-- Orders Pill -->
                    <td class="py-4 px-3 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-gray-100 text-gray-800 border border-gray-200 font-mono font-bold text-[11px]">
                            {{ $summary['order_count'] }} Orders
                        </span>
                    </td>

                    <!-- Pending Sec Pill -->
                    <td class="py-4 px-3 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-amber-50 text-amber-800 border border-amber-200 font-mono font-bold text-[11px]">
                            {{ $summary['total_pending_sec'] }}s
                        </span>
                    </td>

                    <!-- Receivable Sec Pill -->
                    <td class="py-4 px-3 text-center">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 border border-blue-200 font-mono font-bold text-[11px]">
                            {{ $summary['total_receivable_sec'] }}s
                        </span>
                    </td>

                    <!-- Pending Amount -->
                    <td class="py-4 px-3 text-right font-mono font-semibold text-amber-700">
                        <span class="text-[10px] text-gray-400">BDT</span><br>
                        {{ number_format($summary['total_pending_amt'], 2) }}
                    </td>

                    <!-- Receivable Amount (+) -->
                    <td class="py-4 px-3 text-right font-mono font-bold text-indigo-700">
                        <span class="text-[10px] text-gray-400">BDT</span><br>
                        {{ number_format($summary['total_receivable_amt'], 2) }}
                    </td>

                    <!-- Prev Balance -->
                    <td class="py-4 px-3 text-right font-mono font-semibold text-gray-600">
                        <span class="text-[10px] text-gray-400">BDT</span><br>
                        {{ number_format($summary['prev_balance'], 2) }}
                    </td>

                    <!-- Total Balance -->
                    <td class="py-4 px-3 text-right font-mono font-bold text-gray-900">
                        <span class="text-[10px] text-gray-400">BDT</span><br>
                        {{ number_format($summary['total_balance'], 2) }}
                    </td>

                    <!-- Pay Amount (-) -->
                    <td class="py-4 px-3 text-right font-mono font-bold text-rose-600">
                        <span class="text-[10px]">- BDT</span><br>
                        {{ number_format($summary['total_paid'], 2) }}
                    </td>

                    <!-- Net Payable -->
                    <td class="py-4 px-4 text-right font-mono font-extrabold text-emerald-700 text-sm">
                        <span class="text-[10px] font-semibold">BDT</span><br>
                        {{ number_format($summary['net_balance'], 2) }}
                    </td>

                    <!-- Action / Pay Modal -->
                    <td class="py-4 px-4 text-center print:hidden">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('video-editors.ledgers.show', $summary['editor']) }}"
                                class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 font-semibold rounded-lg transition text-[11px]">
                                View
                            </a>

                            <div x-data="{ openPay: false }">
                                <button type="button" @click="openPay = true"
                                    @disabled($summary['net_balance'] <= 0)
                                    class="px-3 py-1.5 font-bold rounded-lg transition text-[11px] {{ $summary['net_balance'] > 0 ? 'bg-rose-600 hover:bg-rose-700 text-white shadow-sm' : 'bg-gray-100 text-gray-400 border border-gray-200 cursor-not-allowed' }}">
                                    Pay
                                </button>

                                <!-- Payment Modal (Standard Light Theme) -->
                                <div x-show="openPay" x-cloak
                                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                                    <div @click.away="openPay = false"
                                        class="bg-white border border-gray-200 rounded-2xl max-w-md w-full p-6 space-y-4 text-left shadow-xl">
                                        <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                                            <h4 class="font-bold text-base text-gray-900">
                                                Pay Payout to {{ $summary['editor']->name }}
                                            </h4>
                                            <span class="px-2.5 py-1 bg-rose-50 text-rose-700 border border-rose-200 font-mono font-bold rounded-lg text-xs">
                                                Due: BDT {{ number_format($summary['net_balance'], 2) }}
                                            </span>
                                        </div>

                                        <form method="POST"
                                            action="{{ route('video-editors.ledgers.payment', $summary['editor']) }}"
                                            class="space-y-4">
                                            @csrf
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">
                                                    Pay Amount (BDT) *
                                                </label>
                                                <input type="number" step="0.01" min="1"
                                                    max="{{ $summary['net_balance'] }}"
                                                    name="pay_amount" required
                                                    placeholder="Max {{ number_format($summary['net_balance'], 2) }}"
                                                    class="w-full text-sm font-mono font-bold rounded-lg border-gray-300 text-gray-900 focus:border-indigo-500 focus:ring-indigo-500">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">
                                                    Transaction Date *
                                                </label>
                                                <input type="date" name="transaction_date" required
                                                    value="{{ date('Y-m-d') }}"
                                                    class="w-full text-sm rounded-lg border-gray-300 text-gray-900 focus:border-indigo-500 focus:ring-indigo-500">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">
                                                    Payment Method *
                                                </label>
                                                <select name="payment_method"
                                                    class="w-full text-sm rounded-lg border-gray-300 text-gray-900 font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                                                    <option value="Cash">💵 Cash</option>
                                                    <option value="bKash">📱 bKash</option>
                                                    <option value="Nagad">📱 Nagad</option>
                                                    <option value="Bank Transfer">🏦 Bank Transfer</option>
                                                    <option value="Rocket">📱 Rocket</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">
                                                    Notes / Transaction ID
                                                </label>
                                                <input type="text" name="notes"
                                                    placeholder="e.g. bKash Txn ID / Note..."
                                                    class="w-full text-sm rounded-lg border-gray-300 text-gray-900 focus:border-indigo-500 focus:ring-indigo-500">
                                            </div>
                                            <div class="flex items-center justify-end gap-2 pt-2">
                                                <button type="button" @click="openPay = false"
                                                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-semibold">
                                                    Cancel
                                                </button>
                                                <button type="submit"
                                                    class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold shadow-sm">
                                                    Confirm Payout
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="py-10 text-center text-gray-400 text-sm">
                        {{ __('No active video editors or ledger records found for this filter.') }}
                    </td>
                </tr>
            @endforelse
        </tbody>

        @if ($editorSummaries->isNotEmpty())
            @php
                $grandOrders     = $editorSummaries->sum('order_count');
                $grandPendingSec = $editorSummaries->sum('total_pending_sec');
                $grandRecSec     = $editorSummaries->sum('total_receivable_sec');
                $grandPendingAmt = $editorSummaries->sum('total_pending_amt');
                $grandRecAmt     = $editorSummaries->sum('total_receivable_amt');
                $grandPrevBal    = $editorSummaries->sum('prev_balance');
                $grandTotalBal   = $editorSummaries->sum('total_balance');
                $grandPaid       = $editorSummaries->sum('total_paid');
                $grandNetBal     = $editorSummaries->sum('net_balance');
            @endphp
            <tfoot>
                <tr class="bg-gray-100 border-t-2 border-gray-300 font-extrabold text-xs">
                    <td class="py-4 px-4 uppercase tracking-wider text-gray-900">TOTAL OVERVIEW</td>
                    <td class="py-4 px-3 text-center font-mono text-gray-800">{{ $grandOrders }}</td>
                    <td class="py-4 px-3 text-center font-mono text-amber-800">{{ $grandPendingSec }}s</td>
                    <td class="py-4 px-3 text-center font-mono text-blue-700">{{ $grandRecSec }}s</td>
                    <td class="py-4 px-3 text-right font-mono text-amber-800">
                        BDT {{ number_format($grandPendingAmt, 2) }}
                    </td>
                    <td class="py-4 px-3 text-right font-mono text-indigo-700">
                        BDT {{ number_format($grandRecAmt, 2) }}
                    </td>
                    <td class="py-4 px-3 text-right font-mono text-gray-700">
                        BDT {{ number_format($grandPrevBal, 2) }}
                    </td>
                    <td class="py-4 px-3 text-right font-mono text-gray-900">
                        BDT {{ number_format($grandTotalBal, 2) }}
                    </td>
                    <td class="py-4 px-3 text-right font-mono text-rose-600">
                        - BDT {{ number_format($grandPaid, 2) }}
                    </td>
                    <td class="py-4 px-4 text-right font-mono text-emerald-700 text-sm">
                        BDT {{ number_format($grandNetBal, 2) }}
                    </td>
                    <td class="py-4 px-4 print:hidden"></td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>
