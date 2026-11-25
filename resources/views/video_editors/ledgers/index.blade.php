<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ __('Video Editor Ledger & Payout System') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ __('Track pending seconds, receivable seconds, amounts, balances, and manage payouts matching Excel format') }}
                </p>
            </div>
            <!-- Default Current Month + Customize Date Option -->
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('video-editors.ledgers.index') }}" class="flex items-center gap-2">
                    <input type="month" name="month" value="{{ request('month', date('Y-m')) }}"
                        class="text-xs rounded-xl border-gray-300 font-semibold py-1.5 px-3 shadow-sm">
                    <button type="submit"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition shadow-sm">
                        Filter Month
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="w-full space-y-6 py-6">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-900">{{ __('Editors Ledger Summary') }}</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                            <th class="p-3">S/N</th>
                            <th class="p-3">Editor Profile</th>
                            <th class="p-3 bg-amber-50">Pending Second</th>
                            <th class="p-3 bg-emerald-50">Receivable Second</th>
                            <th class="p-3 bg-amber-50">Pending Amount</th>
                            <th class="p-3 bg-emerald-50">Receivable Amount</th>
                            <th class="p-3">Prev Balance</th>
                            <th class="p-3">Total Balance</th>
                            <th class="p-3 text-emerald-700">Pay Amount</th>
                            <th class="p-3 text-rose-600">Net Balance</th>
                            <th class="p-3 text-center">Action / Pay Button</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium text-gray-800">
                        @forelse ($editorSummaries as $index => $summary)
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="p-3 font-mono text-gray-500">{{ $index + 1 }}</td>
                                <td class="p-3 font-bold text-gray-900">
                                    <div class="text-sm">{{ $summary['editor']->name }}</div>
                                    <div class="text-[10px] text-gray-400 font-mono">📞
                                        {{ $summary['editor']->whatsapp ?? $summary['editor']->mobile }} | Rate: BDT
                                        {{ $summary['editor']->rate }}/s</div>
                                </td>
                                <td class="p-3 font-mono bg-amber-50/50 font-bold text-amber-800">
                                    {{ $summary['total_pending_sec'] }}s</td>
                                <td class="p-3 font-mono bg-emerald-50/50 font-bold text-emerald-800">
                                    {{ $summary['total_receivable_sec'] }}s</td>
                                <td class="p-3 font-mono bg-amber-50/50 font-bold text-amber-900">BDT
                                    {{ number_format($summary['total_pending_amt'], 2) }}</td>
                                <td class="p-3 font-mono bg-emerald-50/50 font-bold text-emerald-900">BDT
                                    {{ number_format($summary['total_receivable_amt'], 2) }}</td>
                                <td class="p-3 font-mono font-bold text-gray-700">BDT
                                    {{ number_format($summary['prev_balance'], 2) }}</td>
                                <td class="p-3 font-mono font-bold text-gray-900">BDT
                                    {{ number_format($summary['total_balance'], 2) }}</td>
                                <td class="p-3 font-mono font-bold text-emerald-700">BDT
                                    {{ number_format($summary['total_paid'], 2) }}</td>
                                <td class="p-3 font-mono font-bold text-rose-600 text-sm">BDT
                                    {{ number_format($summary['net_balance'], 2) }}</td>
                                <td class="p-3 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('video-editors.ledgers.show', $summary['editor']) }}"
                                            class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition">
                                            {{ __('View Ledger') }}
                                        </a>

                                        <!-- Pay Button / Modal Trigger -->
                                        <div x-data="{ openPay: false }">
                                            <button @click="openPay = true"
                                                class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-lg shadow-sm transition">
                                                🔴 {{ __('Pay Button') }}
                                            </button>

                                            <!-- Payment Modal -->
                                            <div x-show="openPay" x-cloak
                                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                                                <div @click.away="openPay = false"
                                                    class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 text-left shadow-xl">
                                                    <h4 class="font-bold text-base text-gray-900">Pay Payout to
                                                        {{ $summary['editor']->name }}</h4>
                                                    <form method="POST"
                                                        action="{{ route('video-editors.ledgers.payment', $summary['editor']) }}"
                                                        class="space-y-4">
                                                        @csrf
                                                        <div>
                                                            <label
                                                                class="block text-xs font-semibold text-gray-700 uppercase mb-1">Pay
                                                                Amount (BDT) *</label>
                                                            <input type="number" step="0.01" name="pay_amount"
                                                                required placeholder="0.00"
                                                                class="w-full text-sm font-mono font-bold rounded-lg border-gray-300">
                                                        </div>
                                                        <div>
                                                            <label
                                                                class="block text-xs font-semibold text-gray-700 uppercase mb-1">Transaction
                                                                Date *</label>
                                                            <input type="date" name="transaction_date" required
                                                                value="{{ date('Y-m-d') }}"
                                                                class="w-full text-sm rounded-lg border-gray-300">
                                                        </div>
                                                        <div>
                                                            <label
                                                                class="block text-xs font-semibold text-gray-700 uppercase mb-1">Payment
                                                                Method *</label>
                                                            <select name="payment_method"
                                                                class="w-full text-sm rounded-lg border-gray-300 font-semibold">
                                                                <option value="Cash">💵 Cash</option>
                                                                <option value="bKash">📱 bKash</option>
                                                                <option value="Nagad">📱 Nagad</option>
                                                                <option value="Bank Transfer">🏦 Bank Transfer</option>
                                                                <option value="Rocket">📱 Rocket</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label
                                                                class="block text-xs font-semibold text-gray-700 uppercase mb-1">Notes
                                                                / Transaction History Details</label>
                                                            <input type="text" name="notes"
                                                                placeholder="e.g. bKash Txn ID / Note..."
                                                                class="w-full text-sm rounded-lg border-gray-300">
                                                        </div>
                                                        <div class="flex items-center justify-end gap-2 pt-2">
                                                            <button type="button" @click="openPay = false"
                                                                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold">Cancel</button>
                                                            <button type="submit"
                                                                class="px-4 py-2 bg-rose-600 text-white rounded-lg text-xs font-semibold">Confirm
                                                                Payout</button>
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
                                <td colspan="11" class="p-6 text-center text-gray-400">
                                    {{ __('No active video editors or ledger summaries found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
