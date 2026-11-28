<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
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
                <button type="button" onclick="printEditorLedger()"
                    class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-xl text-xs transition shadow-sm">
                    🖨️ Print Ledger & Payout Statement
                </button>
                <a href="{{ route('video-editors.ledgers.index') }}"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl text-xs transition">
                    ← Back to Summary
                </a>
            </div>
        </div>
    </x-slot>

    <div class="w-full space-y-6 ">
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

        <!-- Bank & Mobile Banking Info Summary Card (Standardized, Copyable & Professional) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 print:hidden" x-data="{
            copyText(text, event) {
                if (!text || text === 'Not Added' || text === 'N/A') return;
                navigator.clipboard.writeText(text);
                const btn = event.currentTarget;
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<span class=\'text-emerald-600 font-bold text-[10px]\'>✓ Copied!</span>';
                setTimeout(() => { btn.innerHTML = originalHtml; }, 1500);
            }
        }">
            <!-- Bank Details Card -->
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-3 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-indigo-600"></div>
                <div class="flex items-center justify-between border-b border-gray-100 pb-2.5">
                    <h4 class="text-xs font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                        <span
                            class="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">🏦</span>
                        {{ __('Bank Account Details') }}
                    </h4>
                    <a href="{{ route('video-editors.edit', $videoEditor) }}"
                        class="px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-semibold transition">
                        {{ __('Edit Info') }} &rarr;
                    </a>
                </div>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Bank Name') }}</span>
                        <strong
                            class="font-semibold text-gray-900">{{ $videoEditor->bank_name ?? __('Not Added') }}</strong>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Branch Name') }}</span>
                        <strong class="font-semibold text-gray-900">{{ $videoEditor->bank_branch ?? 'N/A' }}</strong>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Account Holder') }}</span>
                        <strong
                            class="font-semibold text-gray-900">{{ $videoEditor->account_holder ?? 'N/A' }}</strong>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Account Number') }}</span>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <strong
                                class="font-mono font-bold text-indigo-700 select-all">{{ $videoEditor->account_number ?? 'N/A' }}</strong>
                            @if (!empty($videoEditor->account_number))
                                <button type="button" @click="copyText('{{ $videoEditor->account_number }}', $event)"
                                    class="text-gray-400 hover:text-indigo-600 transition" title="Copy Account Number">
                                    📋
                                </button>
                            @endif
                        </div>
                    </div>
                    @if ($videoEditor->routing_number)
                        <div class="col-span-2 pt-1 border-t border-gray-100">
                            <span
                                class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Routing Number') }}</span>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <strong
                                    class="font-mono text-gray-800 select-all">{{ $videoEditor->routing_number }}</strong>
                                <button type="button" @click="copyText('{{ $videoEditor->routing_number }}', $event)"
                                    class="text-gray-400 hover:text-indigo-600 transition" title="Copy Routing Number">
                                    📋
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Mobile Banking & Location Card -->
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm space-y-3 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-600"></div>
                <div class="flex items-center justify-between border-b border-gray-100 pb-2.5">
                    <h4 class="text-xs font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                        <span
                            class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">📱</span>
                        {{ __('Mobile Banking & Location') }}
                    </h4>
                </div>
                <div class="grid grid-cols-3 gap-3 text-xs">
                    <div>
                        <span class="block text-[10px] font-bold text-gray-400 uppercase">bKash</span>
                        <div class="flex items-center gap-1 mt-0.5">
                            <strong
                                class="font-mono font-bold text-emerald-700 select-all text-[11px]">{{ $videoEditor->bkash_no ?? __('Not Added') }}</strong>
                            @if (!empty($videoEditor->bkash_no))
                                <button type="button" @click="copyText('{{ $videoEditor->bkash_no }}', $event)"
                                    class="text-gray-400 hover:text-emerald-600 transition"
                                    title="Copy bKash">📋</button>
                            @endif
                        </div>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-gray-400 uppercase">Nagad</span>
                        <div class="flex items-center gap-1 mt-0.5">
                            <strong
                                class="font-mono font-bold text-emerald-700 select-all text-[11px]">{{ $videoEditor->nagad_no ?? __('Not Added') }}</strong>
                            @if (!empty($videoEditor->nagad_no))
                                <button type="button" @click="copyText('{{ $videoEditor->nagad_no }}', $event)"
                                    class="text-gray-400 hover:text-emerald-600 transition"
                                    title="Copy Nagad">📋</button>
                            @endif
                        </div>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-gray-400 uppercase">Rocket</span>
                        <div class="flex items-center gap-1 mt-0.5">
                            <strong
                                class="font-mono font-bold text-emerald-700 select-all text-[11px]">{{ $videoEditor->rocket_no ?? __('Not Added') }}</strong>
                            @if (!empty($videoEditor->rocket_no))
                                <button type="button" @click="copyText('{{ $videoEditor->rocket_no }}', $event)"
                                    class="text-gray-400 hover:text-emerald-600 transition"
                                    title="Copy Rocket">📋</button>
                            @endif
                        </div>
                    </div>
                    <div class="col-span-3 pt-2 border-t border-gray-100 mt-1">
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Address / Location') }}</span>
                        <span
                            class="font-medium text-gray-800">{{ $videoEditor->district ?? 'N/A' }}{{ $videoEditor->upazila ? ', ' . $videoEditor->upazila : '' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date & Month Filter Toolbar -->
        <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm print:hidden">
            <form method="GET" action="{{ route('video-editors.ledgers.show', $videoEditor) }}"
                class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Month Picker -->
                    <div>
                        <label
                            class="block text-[10px] font-bold text-gray-500 uppercase mb-1">{{ __('Filter Month') }}</label>
                        <input type="month" name="month" value="{{ $month ?? '' }}"
                            class="bg-gray-50 border border-gray-300 text-gray-800 text-xs font-semibold rounded-lg px-3 py-2 focus:bg-white focus:border-indigo-500">
                    </div>

                    <span class="text-xs font-bold text-gray-400 self-end pb-2">OR</span>

                    <!-- Start Date -->
                    <div>
                        <label
                            class="block text-[10px] font-bold text-gray-500 uppercase mb-1">{{ __('Start Date') }}</label>
                        <input type="date" name="start_date" value="{{ $startDate ?? '' }}"
                            class="bg-gray-50 border border-gray-300 text-gray-800 text-xs font-semibold rounded-lg px-3 py-2 focus:bg-white focus:border-indigo-500">
                    </div>

                    <!-- End Date -->
                    <div>
                        <label
                            class="block text-[10px] font-bold text-gray-500 uppercase mb-1">{{ __('End Date') }}</label>
                        <input type="date" name="end_date" value="{{ $endDate ?? '' }}"
                            class="bg-gray-50 border border-gray-300 text-gray-800 text-xs font-semibold rounded-lg px-3 py-2 focus:bg-white focus:border-indigo-500">
                    </div>

                    <!-- Filter & Reset Buttons -->
                    <div class="flex items-center gap-2 self-end">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg text-xs transition shadow-sm">
                            {{ __('Filter') }}
                        </button>
                        <a href="{{ route('video-editors.ledgers.show', [$videoEditor, 'all' => 1]) }}"
                            class="px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-lg text-xs transition"
                            title="View All Time">
                            {{ __('All Time') }}
                        </a>
                        <a href="{{ route('video-editors.ledgers.show', $videoEditor) }}"
                            class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg text-xs font-bold transition"
                            title="Reset to Current Month">
                            🔄
                        </a>
                    </div>
                </div>

                <div class="text-xs text-gray-500 font-semibold self-end pb-2">
                    {{ __('Showing Period:') }} <span
                        class="font-bold text-indigo-600">{{ !empty($month) ? \Carbon\Carbon::parse($month . '-01')->format('F Y') : (!empty($startDate) ? $startDate . ' to ' . ($endDate ?? 'Today') : 'All Time') }}</span>
                </div>
            </form>
        </div>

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
                            $sumPendingSec = $ledgers->sum('pending_second');
                            $sumReceivableSec = $ledgers->sum('receivable_second');
                            $sumPendingAmt = $ledgers->sum('pending_amount');
                            $sumReceivableAmt = $ledgers->sum('receivable_amount');
                            $latestPrevBal = floatval($ledgers->first()->calc_prev_balance ?? 0);
                            $sumTotalBal = round($sumReceivableAmt, 2);
                            $sumPaid = $ledgers->sum('pay_amount');
                            $sumNetDue = max(0, round($sumTotalBal - $sumPaid, 2));
                        @endphp
                        <tfoot class="bg-gray-100 border-t-2 border-gray-300 font-bold text-gray-900">
                            <tr>
                                <td colspan="7" class="p-3 text-right uppercase">Total Summary:</td>
                                <td class="p-3 font-mono text-amber-800">{{ $sumPendingSec }}s</td>
                                <td class="p-3 font-mono text-emerald-800">{{ $sumReceivableSec }}s</td>
                                <td class="p-3 font-mono text-amber-900">BDT {{ number_format($sumPendingAmt, 2) }}
                                </td>
                                <td class="p-3 font-mono text-emerald-900">BDT
                                    {{ number_format($sumReceivableAmt, 2) }}</td>
                                <td class="p-3 font-mono text-gray-700">BDT {{ number_format($latestPrevBal, 2) }}
                                </td>
                                <td class="p-3 font-mono text-gray-900">BDT {{ number_format($sumTotalBal, 2) }}</td>
                                <td class="p-3 font-mono text-emerald-700">BDT {{ number_format($sumPaid, 2) }}</td>
                                <td class="p-3 font-mono text-rose-600 text-sm">BDT {{ number_format($sumNetDue, 2) }}
                                </td>
                                <td class="p-3"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- PRINTABLE VIDEO EDITOR LEDGER / PAYOUT VOUCHER TEMPLATE                   -->
    <!-- ========================================================================= -->
    @php
        $totalReceivableSec = $ledgers->sum('receivable_second');
        $totalReceivableAmt = $ledgers->sum('receivable_amount');
        $totalPaid = $ledgers->sum('pay_amount');
        $latestPrevBal = floatval($ledgers->first()->calc_prev_balance ?? 0);
        $totalBalance = round($latestPrevBal + $totalReceivableAmt, 2);
        $netDue = max(0, round($totalBalance - $totalPaid, 2));
    @endphp

    <div id="printable-editor-ledger-area" class="hidden font-sans text-gray-900 bg-white"
        style="position: relative;">

        <!-- HEADER BANNER IMAGE -->
        <div class="mb-2 mt-0">
            <img src="{{ asset('images/invoice_header.png') }}" alt="Projukti Sheba Header"
                class="w-full h-auto object-contain">
        </div>

        <!-- Video Editor Info, Bank Details & Ledger Meta Box (3 Columns in Print) -->
        <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem;"
            class="border border-gray-300 rounded-lg p-3.5 mb-4 text-[11px]">

            <!-- Col 1: Editor Details -->
            <div class="space-y-1.5 border-r border-gray-200 pr-3">
                <div class="font-bold text-gray-800 uppercase border-b border-gray-200 pb-1 mb-1">Editor Profile</div>
                <div class="grid grid-cols-3"><span class="font-bold text-gray-700">Name :</span><span
                        class="col-span-2 font-semibold">{{ $videoEditor->name }}</span></div>
                <div class="grid grid-cols-3"><span class="font-bold text-gray-700">ID :</span><span
                        class="col-span-2 font-mono">VED-{{ str_pad($videoEditor->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="grid grid-cols-3"><span class="font-bold text-gray-700">Phone :</span><span
                        class="col-span-2 font-mono">{{ $videoEditor->whatsapp ?? ($videoEditor->mobile ?? 'N/A') }}</span>
                </div>
                <div class="grid grid-cols-3"><span class="font-bold text-gray-700">Rate :</span><span
                        class="col-span-2 font-mono font-bold text-indigo-700">৳{{ number_format($videoEditor->rate, 2) }}/s</span>
                </div>
            </div>

            <!-- Col 2: Bank & Mobile Banking -->
            <div class="space-y-1 border-r border-gray-200 pr-3 pl-1">
                <div class="font-bold text-gray-800 uppercase border-b border-gray-200 pb-1 mb-1">Payout Details</div>
                <div class="font-semibold text-indigo-900">Bank: {{ $videoEditor->bank_name ?? 'N/A' }}</div>
                <div class="text-[10px]">Branch: {{ $videoEditor->bank_branch ?? 'N/A' }}</div>
                <div class="font-mono text-[10px]">Acc: {{ $videoEditor->account_number ?? 'N/A' }}</div>
                <div class="text-[10px] text-gray-600">Holder:
                    {{ $videoEditor->account_holder ?? $videoEditor->name }}</div>
                <div class="pt-0.5 text-[10px] font-mono text-emerald-900 font-semibold">
                    @if ($videoEditor->bkash_no)
                        bKash: {{ $videoEditor->bkash_no }}
                    @endif
                    @if ($videoEditor->nagad_no)
                        | Nagad: {{ $videoEditor->nagad_no }}
                    @endif
                    @if ($videoEditor->rocket_no)
                        | Rocket: {{ $videoEditor->rocket_no }}
                    @endif
                </div>
            </div>

            <!-- Col 3: Statement Meta -->
            <div class="space-y-1.5 pl-1">
                <div class="font-bold text-gray-800 uppercase border-b border-gray-200 pb-1 mb-1">Statement Meta</div>
                <div class="grid grid-cols-3"><span class="font-bold text-gray-700">Print
                        :</span><span>{{ now()->format('d M Y') }}</span></div>
                <div class="grid grid-cols-3"><span class="font-bold text-gray-700">By :</span><span
                        class="col-span-2 font-semibold">{{ auth()->user()->name ?? 'Admin' }}</span></div>
                <div class="grid grid-cols-3"><span class="font-bold text-gray-700">Period :</span><span
                        class="col-span-2 font-mono text-[10px]">
                        @if (!empty($month))
                            {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}
                        @elseif(!empty($startDate))
                            {{ $startDate }} to {{ $endDate ?? 'Today' }}
                        @else
                            All Time History
                        @endif
                    </span></div>
            </div>
        </div>

        <!-- 4 Summary Highlight Boxes -->
        <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0.75rem;"
            class="mb-4 text-center">
            <div class="border border-gray-400 rounded p-2.5 bg-gray-50">
                <div class="text-[10px] font-bold uppercase text-gray-600">TOTAL SECONDS</div>
                <div class="text-sm font-black font-mono text-gray-900 mt-1">{{ number_format($totalReceivableSec) }}s
                </div>
            </div>
            <div class="border border-gray-400 rounded p-2.5 bg-gray-50">
                <div class="text-[10px] font-bold uppercase text-gray-600">RECEIVABLE AMOUNT</div>
                <div class="text-sm font-black font-mono text-emerald-700 mt-1">
                    ৳{{ number_format($totalReceivableAmt, 2) }}</div>
            </div>
            <div class="border border-gray-400 rounded p-2.5 bg-gray-50">
                <div class="text-[10px] font-bold uppercase text-gray-600">TOTAL PAID</div>
                <div class="text-sm font-black font-mono text-indigo-700 mt-1">৳{{ number_format($totalPaid, 2) }}
                </div>
            </div>
            <div class="border border-gray-400 rounded p-2.5 bg-gray-50">
                <div class="text-[10px] font-bold uppercase text-gray-600">NET PAYABLE DUE</div>
                <div
                    class="text-sm font-black font-mono {{ $netDue > 0 ? 'text-rose-700' : 'text-emerald-700' }} mt-1">
                    ৳{{ number_format($netDue, 2) }}
                </div>
            </div>
        </div>

        <!-- Detailed Ledger Transactions Table -->
        <table class="w-full border-collapse border border-gray-400 text-[11px] mb-5">
            <thead class="font-bold border-b border-gray-400 text-center"
                style="background-color: #BAC8D4 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact;">
                <tr>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">S/N</th>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">Order Status</th>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">Date</th>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">Project / Order Name</th>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">Sec</th>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">Rate</th>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">Receivable</th>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">Prev Bal</th>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">Total Bal</th>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">Paid</th>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">Net Due</th>
                    <th class="border text-center border-gray-400 py-2 px-1.5"
                        style="background-color: #BAC8D4 !important; color: #000 !important;">Payment Details / Notes
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ledgers as $index => $ledger)
                    <tr>
                        <td class="border border-gray-400 py-1.5 px-1.5 text-center">{{ $index + 1 }}</td>
                        <td class="border border-gray-400 py-1.5 px-1.5 text-center font-semibold">
                            {{ $ledger->order_status ?? 'N/A' }}</td>
                        <td class="border border-gray-400 py-1.5 px-1.5 text-center">
                            {{ $ledger->ledger_date ? \Carbon\Carbon::parse($ledger->ledger_date)->format('d-m-Y') : '-' }}
                        </td>
                        <td class="border border-gray-400 py-1.5 px-1.5 font-semibold">
                            {{ $ledger->project_name ?? ($ledger->order->title ?? 'N/A') }}
                        </td>
                        <td class="border border-gray-400 py-1.5 px-1.5 text-center font-mono">
                            {{ $ledger->receivable_second }}s</td>
                        <td class="border border-gray-400 py-1.5 px-1.5 text-right font-mono">
                            {{ number_format($ledger->per_second_rate, 2) }}</td>
                        <td
                            class="border border-gray-400 py-1.5 px-1.5 text-right font-mono text-emerald-700 font-bold">
                            {{ number_format($ledger->receivable_amount, 2) }}</td>
                        <td class="border border-gray-400 py-1.5 px-1.5 text-right font-mono">
                            {{ number_format($ledger->calc_prev_balance, 2) }}</td>
                        <td class="border border-gray-400 py-1.5 px-1.5 text-right font-mono font-bold">
                            {{ number_format($ledger->calc_total_balance, 2) }}</td>
                        <td
                            class="border border-gray-400 py-1.5 px-1.5 text-right font-mono text-indigo-700 font-bold">
                            {{ number_format($ledger->pay_amount, 2) }}</td>
                        <td class="border border-gray-400 py-1.5 px-1.5 text-right font-mono text-rose-600 font-bold">
                            {{ number_format($ledger->calc_net_balance, 2) }}</td>
                        <td class="border border-gray-400 py-1.5 px-1.5">
                            @if ($ledger->payment_method)
                                <span class="font-semibold text-emerald-800">Paid via
                                    {{ $ledger->payment_method }}</span><br>
                            @endif
                            <span class="text-[10px] text-gray-500">{{ $ledger->notes }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="border border-gray-400 p-4 text-center text-gray-400">No ledger
                            history found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Bottom Balance Summary Section (Parent Wrapper for Watermark Fixed Positioning) -->
        <div style="position: relative;">

            <!-- WATERMARK STAMP -->
            <div
                style="position: absolute; top: 50%; left: 75%; transform: translate(-50%, -50%) rotate(-15deg); opacity: 0.18; pointer-events: none; z-index: 10; border: 4px solid {{ $netDue <= 0 ? '#10B981' : '#EF4444' }}; border-radius: 15px; padding: 6px 18px; text-align: center; width: 180px;">
                <div
                    style="font-size: 38px; font-weight: 900; font-family: monospace; color: {{ $netDue <= 0 ? '#10B981' : '#EF4444' }}; text-transform: uppercase; letter-spacing: 3px; line-height: 1.1;">
                    {{ $netDue <= 0 ? 'PAID' : 'DUE' }}
                </div>
                <div
                    style="font-size: 8px; font-weight: bold; color: {{ $netDue <= 0 ? '#10B981' : '#EF4444' }}; margin-top: 2px; letter-spacing: 0.5px;">
                    PROJUKTI SHEBA &bull; {{ now()->format('Y-m-d') }}
                </div>
            </div>

            <!-- Financial Summary Boxes -->
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 2rem;"
                class="border border-gray-300 rounded-lg p-3.5 mb-5 text-xs bg-white">
                <div class="space-y-1.5 border-r border-gray-200 pr-6">
                    <div class="font-bold uppercase text-gray-800 border-b border-gray-300 pb-1 mb-2">Summary Overview
                    </div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">Total Receivable Amount</span>
                        <span class="font-mono">: ৳{{ number_format($totalReceivableAmt, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">Total Paid Amount</span>
                        <span class="font-mono">: ৳{{ number_format($totalPaid, 2) }}</span>
                    </div>
                    <div class="flex justify-between pt-1 border-t border-gray-200">
                        <span class="font-bold text-gray-900">Net Payable Due</span>
                        <span class="font-mono font-black text-rose-600">: ৳{{ number_format($netDue, 2) }}</span>
                    </div>
                </div>

                <div class="space-y-1.5 pl-2">
                    <div class="font-bold uppercase text-gray-800 border-b border-gray-300 pb-1 mb-2">Account
                        Settlement Status</div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">Total Seconds Edited</span>
                        <span class="font-mono">: {{ number_format($totalReceivableSec) }}s</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">Editor Rate</span>
                        <span class="font-mono">: ৳{{ number_format($videoEditor->rate, 2) }}/s</span>
                    </div>
                    <div class="flex justify-between pt-1 border-t border-gray-200">
                        <span class="font-bold text-gray-900">Payment Status</span>
                        <span class="font-bold {{ $netDue <= 0 ? 'text-emerald-700' : 'text-amber-700' }}">
                            : {{ $netDue <= 0 ? 'Fully Paid / Settled' : 'Pending Dues' }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Notes & Signature Footer -->
        <div class="text-xs text-gray-700 mb-6">
            <span class="font-bold">Notes:</span> This is a computer-generated video editor ledger statement from
            Projukti Sheba CRM.
        </div>

        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 3rem;"
            class="pt-2 text-xs text-gray-800 mb-5">
            <div>
                <div class="font-bold">Prepared By</div>
                <div class="mt-1">{{ auth()->user()->name ?? 'Admin User' }}</div>
                <div class="text-gray-500 mt-0.5">{{ now()->format('d F Y') }}</div>
            </div>
            <div class="text-right">
                <div class="inline-block text-center">
                    <div class="border-t border-gray-800 w-44 pt-1 font-bold">Authorized Signature</div>
                    <div class="text-[10px] text-gray-500">(Projukti Sheba)</div>
                    <div class="text-left text-[11px] mt-2">Date: _________________</div>
                </div>
            </div>
        </div>

        <!-- FOOTER BANNER IMAGE -->
        <div class="mt-3">
            <img src="{{ asset('images/invoice_footer.jpeg') }}" alt="Projukti Sheba Footer"
                class="w-full h-auto object-contain">
        </div>

    </div>

    <!-- Print Script matching the client invoice layout (Fixed) -->
    <script>
        function printEditorLedger() {
            const printableContent = document.getElementById('printable-editor-ledger-area').innerHTML;
            const printWindow = window.open('', '_blank', 'height=900,width=800');

            printWindow.document.write('<html><head><title>Editor Ledger - {{ $videoEditor->name }}</title>');
            printWindow.document.write('<script src="https://cdn.tailwindcss.com"><\/script>');
            printWindow.document.write(`
                <style>
                    @page {
                        size: A4 portrait;
                        margin: 10mm 10mm 10mm 10mm;
                    }
                    body {
                        background-color: #ffffff !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        font-family: sans-serif;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                    #printable-editor-ledger-area {
                        display: block !important;
                        width: 100% !important;
                        background: #ffffff !important;
                    }
                    thead tr {
                        background-color: #BAC8D4 !important;
                        color: #000000 !important;
                    }
                    th {
                        background-color: #BAC8D4 !important;
                        color: #000000 !important;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                        text-align: center !important;
                    }
                </style>
            `);
            printWindow.document.write('</head><body>');
            printWindow.document.write(printableContent);
            printWindow.document.write('</body></html>');

            printWindow.document.close();
            printWindow.focus();

            setTimeout(() => {
                printWindow.print();
                printWindow.close();
            }, 600);
        }
    </script>

</x-app-layout>
