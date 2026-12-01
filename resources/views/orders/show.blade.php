<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                        {{ $order->order_code }}
                    </h2>
                    @php
                        $stClass = match ($order->status) {
                            'Confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'Under Review' => 'bg-purple-50 text-purple-700 border-purple-200',
                            'Completed', 'Delivered' => 'bg-green-50 text-green-700 border-green-200',
                            'Cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-amber-50 text-amber-700 border-amber-200',
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-semibold border {{ $stClass }}">
                        {{ __($order->status) }}
                    </span>
                </div>
                <p class="text-sm text-gray-500 mt-1">{{ $order->title }} ({{ __($order->service_category) }})</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('orders.edit', $order) }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-lg text-sm font-semibold hover:bg-indigo-100 transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    {{ __('Edit') }}
                </a>

                <a href="{{ $returnTo ?? route('orders.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    {{ __('Back to Orders') }}
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Main Screen Dashboard Content -->
    <div class="w-full space-y-6">

        <!-- Financial Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    {{ __('Total Contract Value') }}</div>
                <div class="text-2xl font-black text-gray-900 mt-1">{{ __('BDT') }}
                    {{ number_format($order->total_amount) }}</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-emerald-200 bg-emerald-50/30 shadow-sm">
                <div class="text-xs font-semibold text-emerald-700 uppercase tracking-wider">{{ __('Paid') }}</div>
                <div class="text-2xl font-black text-emerald-700 mt-1">{{ __('BDT') }}
                    {{ number_format($order->paid_amount) }}</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-rose-200 bg-rose-50/30 shadow-sm">
                <div class="text-xs font-semibold text-rose-700 uppercase tracking-wider">{{ __('Due') }}</div>
                <div class="text-2xl font-black text-rose-600 mt-1">{{ __('BDT') }}
                    {{ number_format($order->due_amount) }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left Column (Order Details & Project) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Project Management Link Card -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                        <h3 class="font-bold text-gray-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2h0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            {{ __('Project Status') }}
                        </h3>
                        @if ($order->project)
                            <a href="{{ route('projects.show', $order->project) }}"
                                class="inline-flex items-center text-xs font-bold text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-3 py-1.5 rounded-lg border border-indigo-200">
                                {{ __('Go to Project Dashboard') }} &rarr;
                            </a>
                        @endif
                    </div>

                    <div class="mt-5">
                        @if ($order->project)
                            <div class="space-y-4">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <span
                                            class="text-xs font-mono bg-gray-100 text-gray-700 px-2 py-0.5 rounded">{{ $order->project->project_code }}</span>
                                        <h4 class="text-lg font-bold text-gray-900 mt-1">{{ $order->project->name }}
                                        </h4>
                                        <p class="text-xs text-gray-500">{{ __('PM') }}:
                                            {{ $order->project->projectManager?->name ?? __('Not Assigned') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-2xl font-black text-indigo-600">
                                            {{ $order->project->progress_percent }}%</div>
                                        <div class="text-xs text-gray-500">{{ __('Overall Progress') }}</div>
                                    </div>
                                </div>

                                <!-- Progress Bar -->
                                <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                    <div class="bg-indigo-600 h-3 rounded-full transition-all duration-500"
                                        style="width: {{ $order->project->progress_percent }}%"></div>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-2 text-center text-xs">
                                    <div class="p-2 bg-gray-50 rounded-lg">
                                        <div class="text-gray-500">{{ __('Total Tasks') }}</div>
                                        <div class="font-bold text-gray-900 text-sm mt-0.5">
                                            {{ $order->project->tasks->count() }}</div>
                                    </div>
                                    <div class="p-2 bg-blue-50 rounded-lg">
                                        <div class="text-blue-600">{{ __('Working') }}</div>
                                        <div class="font-bold text-blue-900 text-sm mt-0.5">
                                            {{ $order->project->tasks->where('status', 'Working')->count() }}</div>
                                    </div>
                                    <div class="p-2 bg-purple-50 rounded-lg">
                                        <div class="text-purple-600">{{ __('QA Passed') }}</div>
                                        <div class="font-bold text-purple-900 text-sm mt-0.5">
                                            {{ $order->project->tasks->where('status', 'Checked')->count() }}</div>
                                    </div>
                                    <div class="p-2 bg-emerald-50 rounded-lg">
                                        <div class="text-emerald-600">{{ __('Delivered') }}</div>
                                        <div class="font-bold text-emerald-900 text-sm mt-0.5">
                                            {{ $order->project->tasks->where('status', 'Delivered')->count() }}</div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-6 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <h4 class="font-bold text-gray-800">{{ __('No project has been initialized yet') }}
                                </h4>
                                <p class="text-xs text-gray-500 mt-1 max-w-sm mx-auto">
                                    {{ __('Initialize a dedicated project for this order to assign tasks to developers, designers and editors.') }}
                                </p>

                                <form method="POST" action="{{ route('orders.initialize-project', $order) }}"
                                    class="mt-4">
                                    @csrf
                                    <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 shadow-sm transition">
                                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                        {{ __('Start Project Now') }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Order Information Table -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-gray-900 border-b border-gray-100 pb-3">{{ __('Order Details') }}</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-xs font-semibold text-gray-500">{{ __('Order Code') }}</dt>
                            <dd class="font-bold text-gray-900 mt-0.5">{{ $order->order_code }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-gray-500">{{ __('Service Category') }}</dt>
                            <dd class="font-medium text-gray-900 mt-0.5">{{ __($order->service_category) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-gray-500">{{ __('Order Date') }}</dt>
                            <dd class="font-medium text-gray-900 mt-0.5">
                                {{ $order->order_date ? $order->order_date->format('d M, Y') : '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-gray-500">{{ __('Expected Delivery') }}</dt>
                            <dd class="font-medium text-gray-900 mt-0.5">
                                {{ $order->expected_delivery_date ? $order->expected_delivery_date->format('d M, Y') : __('Not Specified') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-gray-500">{{ __('Order Source') }}</dt>
                            <dd class="font-medium text-gray-900 mt-0.5">
                                <span class="px-2 py-0.5 rounded text-xs font-semibold bg-gray-100 text-gray-700">
                                    {{ $order->order_source ?? __('Direct') }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-gray-500">{{ __('Activity Status') }}</dt>
                            <dd class="font-medium text-gray-900 mt-0.5">
                                <span
                                    class="px-2 py-0.5 rounded text-xs font-semibold {{ ($order->activity_status ?? 'Active') === 'Active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $order->activity_status ?? __('Active') }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-gray-500">{{ __('Sales Representative') }}</dt>
                            <dd class="font-medium text-gray-900 mt-0.5">{{ $order->salesPerson?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-gray-500">{{ __('Project Manager') }}</dt>
                            <dd class="font-medium text-gray-900 mt-0.5">
                                {{ $order->projectManager?->name ?? __('Not Assigned') }}</dd>
                        </div>
                    </dl>

                    @if ($order->notes)
                        <div class="pt-4 border-t border-gray-100">
                            <span
                                class="text-xs font-semibold text-gray-500 block mb-1">{{ __('Notes / Special Terms') }}:</span>
                            <div class="p-3 bg-gray-50 rounded-lg text-sm text-gray-700 whitespace-pre-line">
                                {{ $order->notes }}</div>
                        </div>
                    @endif
                </div>

                <!-- Payment Installments & Transaction Log with Refund & Invoice Create Feature -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4"
                    x-data="{ showPayModal: false, showRefundModal: false }">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                        <div>
                            <h3 class="font-bold text-gray-900 text-base flex items-center gap-2">
                                <span>💳</span> {{ __('Payment Installments & Transaction Log') }}
                            </h3>
                            <p class="text-xs text-gray-500">
                                {{ __('Payment installment receipts & live transaction history log') }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <!-- NEW: Create / Print Full Ledger Invoice Button -->
                            <button type="button" onclick="printInvoice()"
                                class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-xs transition inline-flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                {{ __('Create Invoice') }}
                            </button>

                            <button type="button" @click="showRefundModal = !showRefundModal"
                                class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-xs font-semibold transition">
                                <span x-text="showRefundModal ? '✕ Cancel Refund' : '💸 Issue Refund'"></span>
                            </button>
                            <button type="button" @click="showPayModal = !showPayModal"
                                class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold shadow-xs transition">
                                <span x-text="showPayModal ? '✕ Cancel' : '+ Record New Payment'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Refund Form Box -->
                    <div x-show="showRefundModal" x-cloak
                        class="p-4 bg-rose-50/70 rounded-xl border border-rose-200 shadow-sm space-y-3">
                        <div class="font-bold text-xs text-rose-900">💸 Issue Refund / Return Over-paid Money</div>
                        <form method="POST" action="{{ route('orders.refund', $order) }}" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-2xs font-semibold text-gray-700 uppercase mb-1">Refund
                                        Date</label>
                                    <input type="date" name="payment_date" required value="{{ date('Y-m-d') }}"
                                        class="w-full text-xs rounded-lg border-gray-300">
                                </div>
                                <div>
                                    <label class="block text-2xs font-semibold text-gray-700 uppercase mb-1">Refund
                                        Amount (BDT)</label>
                                    <input type="number" step="0.01" name="amount" required placeholder="0.00"
                                        class="w-full text-xs font-mono font-bold rounded-lg border-gray-300 text-rose-700">
                                </div>
                                <div>
                                    <label class="block text-2xs font-semibold text-gray-700 uppercase mb-1">Payment
                                        Method</label>
                                    <select name="payment_method" required
                                        class="w-full text-xs rounded-lg border-gray-300">
                                        <option value="Cash">Cash</option>
                                        <option value="Bank Transfer">Bank Transfer</option>
                                        <option value="bKash">bKash</option>
                                        <option value="Nagad">Nagad</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <input type="text" name="notes" placeholder="Refund reason (Optional)"
                                    class="w-2/3 text-xs rounded-lg border-gray-300">
                                <button type="submit"
                                    class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-semibold">Process
                                    Refund</button>
                            </div>
                        </form>
                    </div>

                    <!-- Record New Payment Box -->
                    <div x-show="showPayModal" x-cloak
                        class="p-4 bg-indigo-50/70 rounded-xl border border-indigo-200 shadow-sm space-y-3">
                        <div class="font-bold text-xs text-indigo-950">📥 Record New Payment Installment</div>
                        <form method="POST" action="{{ route('orders.add-payment', $order) }}" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-2xs font-semibold text-gray-700 uppercase mb-1">Payment
                                        Date</label>
                                    <input type="date" name="payment_date" required value="{{ date('Y-m-d') }}"
                                        class="w-full text-xs rounded-lg border-gray-300">
                                </div>
                                <div>
                                    <label class="block text-2xs font-semibold text-gray-700 uppercase mb-1">Amount
                                        (BDT)</label>
                                    <input type="number" step="0.01" name="amount" required placeholder="0.00"
                                        class="w-full text-xs font-mono font-bold rounded-lg border-gray-300">
                                </div>
                                <div>
                                    <label class="block text-2xs font-semibold text-gray-700 uppercase mb-1">Payment
                                        Method</label>
                                    <select name="payment_method" required
                                        class="w-full text-xs rounded-lg border-gray-300">
                                        <option value="Cash">Cash</option>
                                        <option value="Bank">Bank</option>
                                        <option value="bKash">bKash</option>
                                        <option value="Nagad">Nagad</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <input type="text" name="notes" placeholder="Notes (Optional)"
                                    class="w-2/3 text-xs rounded-lg border-gray-300">
                                <button type="submit"
                                    class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold">Save
                                    Payment</button>
                            </div>
                        </form>
                    </div>

                    <!-- Payment History Table & Summary Footer -->
                    <div class="overflow-x-auto bg-white rounded-xl border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200 text-xs">
                            <thead class="bg-gray-50/80 text-gray-600 font-semibold uppercase">
                                <tr>
                                    <th class="py-2.5 px-3 text-left">#</th>
                                    <th class="py-2.5 px-3 text-left">{{ __('Receipt No') }}</th>
                                    <th class="py-2.5 px-3 text-left">{{ __('Date') }}</th>
                                    <th class="py-2.5 px-3 text-left">{{ __('Amount (BDT)') }}</th>
                                    <th class="py-2.5 px-3 text-left">{{ __('Method') }}</th>
                                   <th class="py-2.5 px-3 text-left">{{ __('Notes') }}</th>
                                    <th class="py-2.5 px-3 text-right">{{ __('Receipt') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @php
                                    $netPaidTotal = 0;
                                @endphp
                                @forelse($order->clientPayments as $idx => $pmt)
                                    @php
                                        $netPaidTotal += $pmt->amount;
                                    @endphp
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="py-2.5 px-3 font-mono text-gray-400">{{ $idx + 1 }}</td>
                                        <td class="py-2.5 px-3 font-mono font-bold text-indigo-700">
                                            {{ $pmt->payment_no }}</td>
                                        <td class="py-2.5 px-3">{{ $pmt->payment_date?->format('d M, Y') }}</td>
                                        <td
                                            class="py-2.5 px-3 font-mono font-bold {{ $pmt->amount < 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                                            BDT {{ number_format($pmt->amount) }}
                                        </td>
                                        <td class="py-2.5 px-3 font-semibold">{{ $pmt->payment_method }}</td>
                                       <td class="py-2.5 px-3 text-gray-600 italic">
                                        {{ $pmt->notes ?? '-' }}
                                    </td>
                                        <td class="py-2.5 px-3 text-right">
                                            <a href="{{ route('client-payments.show', $pmt) }}" target="_blank"
                                                class="text-indigo-600 hover:underline font-semibold">
                                                {{ __('Receipt ↗') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-6 text-center text-gray-400">
                                            {{ __('No payments recorded yet.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                            <!-- Summary Footer Row -->
                            @if ($order->clientPayments->isNotEmpty())
                                <tfoot class="bg-gray-50 font-mono font-bold border-t-2 border-gray-200">
                                    <tr>
                                        <td colspan="3" class="py-3 px-3 text-right uppercase text-gray-700">
                                            {{ __('Net Total Balance:') }}</td>
                                        <td colspan="3" class="py-3 px-3 text-left">
                                            @php
                                                $contractValue = floatval($order->total_amount);
                                                $balanceStatus = $netPaidTotal - $contractValue;
                                            @endphp
                                            <div class="flex items-center gap-2">
                                                <span
                                                    class="{{ $netPaidTotal < 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                                                    BDT {{ number_format($netPaidTotal) }}
                                                </span>

                                                <!-- Plus / Minus Status Indicator -->
                                                @if ($netPaidTotal > $contractValue)
                                                    <span
                                                        class="px-2 py-0.5 rounded text-[10px] font-sans font-bold bg-amber-100 text-amber-800">
                                                        ⚡ Plus (Over-paid / Advance: BDT
                                                        {{ number_format($netPaidTotal - $contractValue) }})
                                                    </span>
                                                @elseif($netPaidTotal == $contractValue)
                                                    <span
                                                        class="px-2 py-0.5 rounded text-[10px] font-sans font-bold bg-emerald-100 text-emerald-800">
                                                        ✓ Fully Paid
                                                    </span>
                                                @else
                                                    <span
                                                        class="px-2 py-0.5 rounded text-[10px] font-sans font-bold bg-rose-100 text-rose-800">
                                                        📉 Minus (Due: BDT
                                                        {{ number_format($contractValue - $netPaidTotal) }})
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>

                </div>

            </div>

            <!-- Right Column (Customer & Quick Status) -->
            <div class="space-y-6">
                <!-- Customer 360 Card -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-gray-900">{{ __('Customer Information') }}</h3>
                        @if ($order->customer)
                            <a href="{{ route('customers.show', $order->customer) }}"
                                class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                {{ __('Customer 360°') }} &rarr;
                            </a>
                        @endif
                    </div>

                    @if ($order->customer)
                        <div class="flex items-start gap-3">
                            <div
                                class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-lg shrink-0">
                                {{ mb_substr($order->customer->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">{{ $order->customer->name }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ $order->customer->company_name ?? __('Individual Client') }}</div>
                                <div class="text-xs font-mono text-indigo-600 mt-0.5">
                                    {{ $order->customer->customer_code }}</div>
                            </div>
                        </div>

                        <div class="space-y-2 text-xs text-gray-600 pt-2 border-t border-gray-100">
                            @if ($order->customer->whatsapp)
                                <div class="flex items-center gap-2">
                                    <span class="text-emerald-600">💬</span>
                                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $order->customer->whatsapp) }}"
                                        target="_blank" class="text-emerald-700 font-mono font-bold hover:underline">
                                        WhatsApp: {{ $order->customer->whatsapp }}
                                    </a>
                                </div>
                            @endif
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <a href="tel:{{ $order->customer->phone }}"
                                    class="hover:text-indigo-600 font-medium">{{ $order->customer->phone }}</a>
                            </div>
                        </div>
                    @else
                        <div class="text-xs text-gray-400">{{ __('No client linked') }}</div>
                    @endif
                </div>

                <!-- Quick Status Update -->
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-3">
                    <h3 class="font-bold text-gray-900 text-sm">{{ __('Quick Status Update') }}</h3>
                    @php
                        $orderType = $order->order_type ?? 'creative';
                        $statuses = match ($orderType) {
                            'ads' => ['Pending', 'Pused', 'Active', 'Closed'],
                            'web_software' => [
                                'Pending',
                                'Planning/ SRS',
                                'On Hold',
                                'In Development',
                                'Testing/ QA',
                                'Customization',
                                'Client Review',
                                'Modification',
                                'Delivered',
                                'Active',
                                'Deactivated',
                                'Cancel',
                                'Support',
                            ],
                            default => [
                                'Pending',
                                'Working',
                                'Re-working',
                                'Pused',
                                'Complete',
                                'Delivery',
                                'Delay',
                                'Closed',
                            ],
                        };
                    @endphp
                    <form method="POST" action="{{ route('orders.update-status', $order) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <select name="status"
                            class="w-full text-xs rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>
                                    {{ __($st) }}</option>
                            @endforeach
                        </select>
                        <button type="submit"
                            class="w-full py-2 bg-gray-900 text-white rounded-lg text-xs font-semibold hover:bg-gray-800 transition">
                            {{ __('Update Status') }}
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- PRINTABLE INVOICE / CUSTOMER LEDGER TEMPLATE (HIDDEN ON SCREEN)           -->
    <!-- ========================================================================= -->
    @php
        $totalSale = floatval($order->total_amount);
        $totalCashReceived = $order->clientPayments->where('amount', '>', 0)->sum('amount');
        $totalCashOut = abs($order->clientPayments->where('amount', '<', 0)->sum('amount'));
        $currentDue = $totalSale - ($totalCashReceived - $totalCashOut);
    @endphp

    <div id="printable-invoice-area" class="hidden font-sans text-gray-900 bg-white" style="position: relative;">

        <!-- HEADER BANNER IMAGE -->
        <div class="mb-2 mt-0">
            <img src="{{ asset('images/invoice_header.png') }}" alt="Projukti Sheba Header"
                class="w-full h-auto object-contain">
        </div>

        <!-- Customer Info & Invoice Meta Box -->
        @php
            $meta = is_array($order->meta) ? $order->meta : json_decode($order->meta, true) ?? [];
        @endphp

        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.5rem;"
            class="border border-gray-300 rounded-lg p-4 mb-5 text-xs">
            <!-- Left: Customer Details -->
            <div class="space-y-2 border-r border-gray-200 pr-4">
                <div class="grid grid-cols-3">
                    <span class="font-bold text-gray-700">Customer Name :</span>
                    <span class="col-span-2 font-semibold"> {{ $order->customer->name ?? 'N/A' }}</span>
                </div>
                <div class="grid grid-cols-3">
                    <span class="font-bold text-gray-700">Customer ID :</span>
                    <span class="col-span-2 font-mono"> {{ $order->customer->customer_code ?? 'N/A' }}</span>
                </div>
                <div class="grid grid-cols-3">
                    <span class="font-bold text-gray-700">Address :</span>
                    <span class="col-span-2"> {{ $order->customer->address ?? 'Dhaka, Bangladesh' }}</span>
                </div>
                <div class="grid grid-cols-3">
                    <span class="font-bold text-gray-700">Phone :</span>
                    <span class="col-span-2"> {{ $order->customer->phone ?? 'N/A' }}</span>
                </div>
                <div class="grid grid-cols-3">
                    <span class="font-bold text-gray-700">Email :</span>
                    <span class="col-span-2"> {{ $order->customer->email ?? 'N/A' }}</span>
                </div>
                <div class="grid grid-cols-3">
                    <span class="font-bold text-gray-700">Service :</span>
                    <span class="col-span-2 font-semibold"> {{ __($order->service_category) }}</span>
                </div>

                <!-- Single Single Rows for Meta Details -->
                @if (!empty($meta['subscription_system']))
                    <div class="grid grid-cols-3">
                        <span class="font-bold text-gray-700">Subscription :</span>
                        <span class="col-span-2 font-semibold text-indigo-700">
                            {{ $meta['subscription_system'] }}</span>
                    </div>
                @endif

                @if (!empty($meta['subscription_fee']))
                    <div class="grid grid-cols-3">
                        <span class="font-bold text-gray-700">Renew Fee :</span>
                        <span class="col-span-2 font-mono font-bold text-emerald-700">
                            ৳{{ number_format((float) $meta['subscription_fee']) }}</span>
                    </div>
                @endif

                @if (!empty($meta['domain']))
                    <div class="grid grid-cols-3">
                        <span class="font-bold text-gray-700">Live URL :</span>
                        <span class="col-span-2 font-mono text-indigo-600 truncate">
                            <a href="{{ $meta['domain'] }}" target="_blank"
                                class=" font-semibold">{{ $meta['domain'] }}</a>
                        </span>
                    </div>
                @endif

            </div>

            <!-- Right: Ledger / Invoice Meta -->
            <div class="space-y-1 pl-2">
                <div
                    class="text-sm font-black uppercase tracking-wider text-gray-900 border-b border-gray-300 pb-1 mb-2">
                    CUSTOMER INVOICE :
                </div>
                <div class="grid grid-cols-3">
                    <span class="font-bold text-gray-700">Date :</span>
                    <span> {{ now()->format('d F Y') }}</span>
                </div>
                <div class="grid grid-cols-3">
                    <span class="font-bold text-gray-700">Order / Invoice :</span>
                    <span class="col-span-2 font-mono font-bold"> {{ $order->order_code }}</span>
                </div>

                <div class="grid grid-cols-3">
                    <span class="font-bold text-gray-700">Salesperson :</span>
                    <span class="col-span-2"> {{ $order->salesPerson?->name ?? 'Admin' }}</span>
                </div>
                <div class="grid grid-cols-3">
                    <span class="font-bold text-gray-700">Ledger Period :</span>
                    <span class="col-span-2">
                        {{ $order->order_date ? $order->order_date->format('d M Y') : 'Beginning' }} to Today</span>
                </div>
            </div>
        </div>

        <!-- 4 Summary Highlight Boxes -->
        <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0.75rem;"
            class="mb-5 text-center">
            <div class="border border-gray-400 rounded p-2.5 bg-gray-50">
                <div class="text-[10px] font-bold uppercase text-gray-600">TOTAL SALE</div>
                <div class="text-sm font-black font-mono text-gray-900 mt-1">৳{{ number_format($totalSale) }}
                </div>
            </div>
            <div class="border border-gray-400 rounded p-2.5 bg-gray-50">
                <div class="text-[10px] font-bold uppercase text-gray-600">CASH RECEIVED</div>
                <div class="text-sm font-black font-mono text-emerald-700 mt-1">
                    ৳{{ number_format($totalCashReceived) }}</div>
            </div>
            <div class="border border-gray-400 rounded p-2.5 bg-gray-50">
                <div class="text-[10px] font-bold uppercase text-gray-600">CASH OUT</div>
                <div class="text-sm font-black font-mono text-gray-900 mt-1">৳{{ number_format($totalCashOut) }}
                </div>
            </div>
            <div class="border border-gray-400 rounded p-2.5 bg-gray-50">
                <div class="text-[10px] font-bold uppercase text-gray-600">CURRENT DUE</div>
                <div
                    class="text-sm font-black font-mono {{ $currentDue > 0 ? 'text-rose-700' : 'text-emerald-700' }} mt-1">
                    ৳{{ number_format(max(0, $currentDue)) }}
                </div>
            </div>
        </div>

        <!-- Ledger / Installment Transaction Table -->
        <table class="w-full border-collapse border border-gray-400 text-[11px] mb-6">
            <thead class="font-bold border-b border-gray-400 text-center"
                style="background-color: #BAC8D4 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact;">
                <tr>
                    <th class="border text-center border-gray-400 py-2.5 px-2"
                        style="background-color: #BAC8D4 !important; color: #000 !important; text-align: center !important;">
                        Date</th>
                    <th class="border text-center border-gray-400 py-2.5 px-2"
                        style="background-color: #BAC8D4 !important; color: #000 !important; text-align: center !important;">
                        Invoice / Receipt No
                    </th>
                    <th class="border text-center border-gray-400 py-2.5 px-2"
                        style="background-color: #BAC8D4 !important; color: #000 !important; text-align: center !important;">
                        Transaction</th>
                    <th class="border text-center border-gray-400 py-2.5 px-2"
                        style="background-color: #BAC8D4 !important; color: #000 !important; text-align: center !important;">
                        Total Sale</th>
                    <th class="border text-center border-gray-400 py-2.5 px-2"
                        style="background-color: #BAC8D4 !important; color: #000 !important; text-align: center !important;">
                        Cash Received</th>
                    <th class="border text-center border-gray-400 py-2.5 px-2"
                        style="background-color: #BAC8D4 !important; color: #000 !important; text-align: center !important;">
                        Cash Out</th>
                    <th class="border text-center border-gray-400 py-2.5 px-2"
                        style="background-color: #BAC8D4 !important; color: #000 !important; text-align: center !important;">
                        Running Balance</th>
                    <th class="border text-center border-gray-400 py-2.5 px-2"
                        style="background-color: #BAC8D4 !important; color: #000 !important; text-align: center !important;">
                        Status</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $runningBalance = $totalSale;
                @endphp
                <!-- Row 1: Order / Initial Sale Entry -->
                <tr>
                    <td class="border border-gray-400 py-1.5 px-2">
                        {{ $order->order_date ? $order->order_date->format('d-m-Y') : now()->format('d-m-Y') }}
                    </td>
                    <td class="border border-gray-400 py-1.5 px-2 font-mono font-semibold">
                        {{ $order->order_code }}<br>
                        <span class="text-[10px] font-sans text-gray-600">{{ $order->title }}</span>
                    </td>
                    <td class="border border-gray-400 py-1.5 px-2">Sale</td>
                    <td class="border border-gray-400 py-1.5 px-2 text-right font-mono">
                        {{ number_format($totalSale) }}</td>
                    <td class="border border-gray-400 py-1.5 px-2 text-right font-mono">0.00</td>
                    <td class="border border-gray-400 py-1.5 px-2 text-right font-mono">0.00</td>
                    <td class="border border-gray-400 py-1.5 px-2 text-right font-mono font-bold">
                        {{ number_format($runningBalance) }}</td>
                    <td class="border border-gray-400 py-1.5 px-2 text-center font-semibold">
                        {{ $runningBalance > 0 ? 'You Collect' : 'Settled' }}
                    </td>
                </tr>

                <!-- Installment & Refund Rows -->
                @foreach ($order->clientPayments as $pmt)
                    @php
                        $isRefund = $pmt->amount < 0;
                        $received = $isRefund ? 0 : $pmt->amount;
                        $cashOut = $isRefund ? abs($pmt->amount) : 0;
                        $runningBalance = $runningBalance - $received + $cashOut;
                    @endphp
                    <tr>
                        <td class="border border-gray-400 py-1.5 px-2">
                            {{ $pmt->payment_date ? $pmt->payment_date->format('d-m-Y') : '-' }}
                        </td>
                        <td class="border border-gray-400 py-1.5 px-2 font-mono">
                            {{ $pmt->payment_no }}
                            @if ($pmt->notes)
                                <br><span class="text-[10px] font-sans text-gray-500">{{ $pmt->notes }}</span>
                            @endif
                        </td>
                        <td class="border border-gray-400 py-1.5 px-2">
                            {{ $isRefund ? 'Refund (' . $pmt->payment_method . ')' : 'Payment (' . $pmt->payment_method . ')' }}
                        </td>
                        <td class="border border-gray-400 py-1.5 px-2 text-right font-mono">0.00</td>
                        <td class="border border-gray-400 py-1.5 px-2 text-right font-mono">
                            {{ number_format($received) }}</td>
                        <td class="border border-gray-400 py-1.5 px-2 text-right font-mono">
                            {{ number_format($cashOut) }}</td>
                        <td class="border border-gray-400 py-1.5 px-2 text-right font-mono font-bold">
                            {{ number_format($runningBalance) }}</td>
                        <td class="border border-gray-400 py-1.5 px-2 text-center font-semibold">
                            @if ($runningBalance > 0)
                                You Collect
                            @elseif($runningBalance < 0)
                                Advance
                            @else
                                Paid
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Bottom Balance Summary Section (Parent Wrapper for Watermark Fixed Positioning) -->
        <div style="position: relative;">

            <!-- WATERMARK STAMP (Locked directly in the blank space between Balance Summary & Notes) -->
            <div
                style="position: absolute; top: 50%; left: 75%; transform: translate(-50%, -50%) rotate(-15deg); opacity: 0.18; pointer-events: none; z-index: 10; border: 4px solid {{ $currentDue <= 0 ? '#10B981' : '#EF4444' }}; border-radius: 15px; padding: 6px 18px; text-align: center; width: 180px;">
                <div
                    style="font-size: 38px; font-weight: 900; font-family: monospace; color: {{ $currentDue <= 0 ? '#10B981' : '#EF4444' }}; text-transform: uppercase; letter-spacing: 3px; line-height: 1.1;">
                    {{ $currentDue <= 0 ? 'PAID' : 'UNPAID' }}
                </div>
                <div
                    style="font-size: 8px; font-weight: bold; color: {{ $currentDue <= 0 ? '#10B981' : '#EF4444' }}; margin-top: 2px; letter-spacing: 0.5px;">
                    PROJUKTI SHEBA &bull; {{ now()->format('Y-m-d') }}
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 2rem;"
                class="border border-gray-300 rounded-lg p-4 mb-6 text-xs bg-white">
                <div class="space-y-1.5 border-r border-gray-200 pr-6">
                    <div class="font-bold uppercase text-gray-800 border-b border-gray-300 pb-1 mb-2">Balance Summary
                    </div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">Total Sale</span>
                        <span class="font-mono ">: ৳{{ number_format($totalSale) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">Total Cash Received</span>
                        <span class="font-mono ">: ৳{{ number_format($totalCashReceived) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">Total Cash Out</span>
                        <span class="font-mono ">: ৳{{ number_format($totalCashOut) }}</span>
                    </div>
                    <div class="flex justify-between pt-1 border-t border-gray-200">
                        <span class="font-bold text-gray-900">Current Due</span>
                        <span class="font-mono font-black">: ৳{{ number_format(max(0, $currentDue)) }}</span>
                    </div>
                </div>

                <div class="space-y-1.5 pl-2">
                    <div class="font-bold uppercase text-gray-800 border-b border-gray-300 pb-1 mb-2">Account
                        Reconciliation</div>

                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">Total Sale</span>
                        <span class="font-mono">: ৳{{ number_format($totalSale) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">Total Cash Received</span>
                        <span class="font-mono">: ৳{{ number_format($totalCashReceived) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">Total Cash Out</span>
                        <span class="font-mono">: ৳{{ number_format($totalCashOut) }}</span>
                    </div>
                    <div class="flex justify-between pt-1 border-t border-gray-200">
                        <span class="font-bold text-gray-900">Closing Balance</span>
                        <span class="font-mono font-black">: ৳{{ number_format($currentDue) }}</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Notes & Signature Footer -->
        <div class="text-xs text-gray-700 mb-8">
            <span class="font-bold">Notes:</span> Thank you for your business.
        </div>

        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 3rem;"
            class="pt-2 text-xs text-gray-800 mb-6">
            <div>
                <div class="font-bold">Prepared By</div>
                <div class="mt-1">{{ auth()->user()->name ?? 'Admin User' }}</div>
                <div class="text-gray-500 mt-0.5">{{ now()->format('d F Y') }}</div>
            </div>
            <div class="text-right">
                <div class="inline-block text-center">
                    <div class="border-t border-gray-800 w-44 pt-1 font-bold">Authorized By</div>
                    <div class="text-[10px] text-gray-500">(Signature)</div>
                    <div class="text-left text-[11px] mt-2">Date: _________________</div>
                </div>
            </div>
        </div>

        <!-- FOOTER BANNER IMAGE -->
        <div class="mt-4">
            <img src="{{ asset('images/invoice_footer.jpeg') }}" alt="Projukti Sheba Footer"
                class="w-full h-auto object-contain">
        </div>

    </div>

    <!-- Bulletproof Print Script using a Temporary Print Window -->
    <script>
        function printInvoice() {
            const printableContent = document.getElementById('printable-invoice-area').innerHTML;
            const printWindow = window.open('', '_blank', 'height=800,width=900');

            printWindow.document.write('<html><head><title>Invoice Ledger - {{ $order->order_code }}</title>');
            printWindow.document.write('<script src="https://cdn.tailwindcss.com"><\/script>');
            printWindow.document.write(`
                <style>
                    @page { size: A4 portrait; margin: 0mm 10mm 5mm 10mm; }
                    body { background-color: #ffffff; padding: 0px 5px 5px 5px; font-family: sans-serif; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                    thead { background-color: #BAC8D4 !important; color: #ffffff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                    th { background-color: #BAC8D4 !important; color: #ffffff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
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
            }, 800);
        }
    </script>
</x-app-layout>