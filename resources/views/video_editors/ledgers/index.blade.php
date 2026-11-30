<x-app-layout>
    <div class="w-full py-6 space-y-6">
        <!-- Page Title -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 tracking-tight">
                    {{ __('Video Editor Ledger & Payout Report') }}
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ __('Track pending seconds, receivable amounts, payouts, and net payable balances.') }}
                </p>
            </div>
        </div>

        <!-- Flash Messages -->
        @if (session('success'))
            <div
                class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-xl shadow-sm text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div
                class="p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 rounded-r-xl shadow-sm text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 rounded-r-xl shadow-sm text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- SUMMARY CARDS (Matching Screenshot Format Style) -->
        <div id="ledger-summary-cards" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 transition-opacity duration-200">
            <!-- Card 1: Total Balance / Receivable -->
            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-2xs flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-600">{{ __('Total Balance') }}</span>
                    <span class="w-7 h-7 rounded-lg bg-blue-50  text-gray-600 flex items-center justify-center text-sm">
                        📊
                    </span>
                </div>
                <div class="my-2">
                    <div id="card-total-balance" class="text-xl font-extrabold  text-gray-600 font-mono">
                        BDT {{ number_format($cardTotals['total_balance'], 2) }}
                    </div>
                </div>
                <div id="card-total-sub" class="text-[11px] text-gray-400 font-medium">
                    Prev Due: BDT {{ number_format($cardTotals['prev_balance'], 2) }}
                </div>
            </div>

            <!-- Card 2: Total Pay (Paid Amount) -->
            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-2xs flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-600">{{ __('Pay Amount') }}</span>
                    <span class="w-7 h-7 rounded-lg bg-emerald-50 text-amber-600 flex items-center justify-center text-sm">
                        💵
                    </span>
                </div>
                <div class="my-2">
                    <div id="card-total-paid" class="text-xl font-extrabold text-amber-600 font-mono">
                        BDT {{ number_format($cardTotals['total_paid'], 2) }}
                    </div>
                </div>
                <div class="text-[11px] text-gray-400 font-medium">
                    {{ __('All-time recorded payout') }}
                </div>
            </div>

            <!-- Card 3: Today's Pay -->
            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-2xs flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-600">{{ __("Today's Pay") }}</span>
                    <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
                        📅
                    </span>
                </div>
                <div class="my-2">
                    <div id="card-today-pay" class="text-xl font-extrabold text-amber-600 font-mono">
                        BDT {{ number_format($todayPay, 2) }}
                    </div>
                </div>
                <div class="text-[11px] text-gray-400 font-medium">
                    {{ date('d M, Y') }}
                </div>
            </div>

            <!-- Card 4: This Month Pay -->
            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-2xs flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-600">{{ __('This Month Pay') }}</span>
                    <span class="w-7 h-7 rounded-lg bg-purple-50 text-amber-600 flex items-center justify-center text-sm">
                        🗓️
                    </span>
                </div>
                <div class="my-2">
                    <div id="card-this-month-pay" class="text-xl font-extrabold text-amber-600 font-mono">
                        BDT {{ number_format($thisMonthPay, 2) }}
                    </div>
                </div>
                <div class="text-[11px] text-gray-400 font-medium">
                    {{ date('F Y') }}
                </div>
            </div>

            <!-- Card 5: Pending Amount -->
            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-2xs flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-600">{{ __('Pending Amount') }}</span>
                    <span class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                        ⏳
                    </span>
                </div>
                <div class="my-2">
                    <div id="card-pending-amt" class="text-xl font-extrabold text-indigo-600 font-mono">
                        BDT {{ number_format($cardTotals['pending_amt'], 2) }}
                    </div>
                </div>
                <div id="card-pending-sub" class="text-[11px] text-gray-400 font-medium">
                    {{ $cardTotals['pending_sec'] }}s pending work
                </div>
            </div>

            <!-- Card 6: Net Payable -->
            <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-2xs flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-600">{{ __('Net Payable') }}</span>
                    <span class="w-7 h-7 rounded-lg bg-rose-50 text-emerald-700 flex items-center justify-center text-sm">
                        💳
                    </span>
                </div>
                <div class="my-2">
                    <div id="card-net-balance" class="text-xl font-extrabold text-emerald-700 font-mono">
                        BDT {{ number_format($cardTotals['net_balance'], 2) }}
                    </div>
                </div>
                <div class="text-[11px] text-gray-400 font-medium">
                    <span class="card-period-text">{{ $periodLabel }}</span>
                </div>
            </div>
        </div>

        <!-- Main Report Sheet Card -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <!-- Top Header + Auto-Filter Toolbar -->
            <div class="p-5 border-b border-gray-200 bg-white flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <span
                            class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 text-sm">
                            📋
                        </span>
                        <span>
                            Video Editor Ledger Sheet (<span id="ledger-period-label"
                                class="text-indigo-600">{{ $periodLabel }}</span>)
                        </span>
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Filter by Editor, Month, Single Date, or Custom Date Range.
                    </p>
                </div>

                <!-- Filter Controls -->
                <div class="flex flex-wrap items-center gap-2 print:hidden">
                    <select id="filter-editor"
                        class="bg-gray-50 border border-gray-300 text-gray-800 text-xs font-semibold rounded-lg px-3 py-2 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All Editors</option>
                        @foreach ($allEditors as $ed)
                            <option value="{{ $ed->id }}" @selected($editorId == $ed->id)>
                                {{ $ed->name }}
                            </option>
                        @endforeach
                    </select>

                    <input type="month" id="filter-month" value="{{ $month }}"
                        class="bg-gray-50 border border-gray-300 text-gray-800 text-xs font-semibold rounded-lg px-3 py-2 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">

                    <span class="text-[11px] font-bold text-gray-400 px-1 uppercase">OR</span>

                    <input type="date" id="filter-start-date" value="{{ $startDate }}" title="Start Date"
                        class="bg-gray-50 border border-gray-300 text-gray-800 text-xs font-semibold rounded-lg px-3 py-2 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">

                    <input type="date" id="filter-end-date" value="{{ $endDate }}" title="End Date"
                        class="bg-gray-50 border border-gray-300 text-gray-800 text-xs font-semibold rounded-lg px-3 py-2 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">

                    <button type="button" id="filter-reset" title="Reset Filters (Show All)"
                        class="inline-flex items-center justify-center px-2.5 py-2 bg-gray-100 hover:bg-gray-200 border border-gray-300 text-gray-700 rounded-lg text-xs font-bold transition">
                        🔄
                    </button>

                    <a id="btn-export-excel"
                        href="{{ route('video-editors.ledgers.index', array_merge(request()->query(), ['export' => 'excel'])) }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs transition shadow-sm">
                        📊 Excel
                    </a>

                    <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-lg text-xs transition shadow-sm">
                        🖨️ Print / PDF
                    </button>
                </div>
            </div>

            <!-- AJAX Loading Bar -->
            <div id="ledger-loading" class="hidden h-1 w-full bg-indigo-100 overflow-hidden">
                <div class="h-full bg-indigo-600 animate-pulse w-full"></div>
            </div>

            <!-- Table Container -->
            <div id="ledger-table-container">
                @include('video_editors.ledgers.partials._table', ['editorSummaries' => $editorSummaries])
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const baseUrl = "{{ route('video-editors.ledgers.index') }}";
            const editorEl = document.getElementById('filter-editor');
            const monthEl = document.getElementById('filter-month');
            const startDateEl = document.getElementById('filter-start-date');
            const endDateEl = document.getElementById('filter-end-date');
            const resetBtn = document.getElementById('filter-reset');
            const excelBtn = document.getElementById('btn-export-excel');
            const tableBox = document.getElementById('ledger-table-container');
            const cardsBox = document.getElementById('ledger-summary-cards');
            const periodLabel = document.getElementById('ledger-period-label');
            const loadingBar = document.getElementById('ledger-loading');

            // Card DOM elements
            const cardTotalBalance = document.getElementById('card-total-balance');
            const cardTotalSub = document.getElementById('card-total-sub');
            const cardTotalPaid = document.getElementById('card-total-paid');
            const cardTodayPay = document.getElementById('card-today-pay');
            const cardThisMonthPay = document.getElementById('card-this-month-pay');
            const cardPendingAmt = document.getElementById('card-pending-amt');
            const cardPendingSub = document.getElementById('card-pending-sub');
            const cardNetBalance = document.getElementById('card-net-balance');
            const cardPeriodTexts = document.querySelectorAll('.card-period-text');

            function buildParams(extra = {}) {
                const params = new URLSearchParams();
                if (editorEl.value) params.set('editor_id', editorEl.value);
                if (monthEl.value) params.set('month', monthEl.value);
                if (startDateEl.value) params.set('start_date', startDateEl.value);
                if (endDateEl.value) params.set('end_date', endDateEl.value);
                Object.entries(extra).forEach(([k, v]) => params.set(k, v));
                return params;
            }

            async function fetchFilteredLedger(isResetAll = false) {
                const noDateSelected = !monthEl.value && !startDateEl.value && !endDateEl.value;
                const extraParams = (isResetAll || noDateSelected) ? {
                    all: '1'
                } : {};

                const params = buildParams(extraParams);
                const queryString = params.toString();
                const fetchUrl = queryString ? `${baseUrl}?${queryString}` : baseUrl;

                const excelParams = buildParams({
                    ...extraParams,
                    export: 'excel'
                });
                excelBtn.href = `${baseUrl}?${excelParams.toString()}`;

                loadingBar.classList.remove('hidden');
                tableBox.style.opacity = '0.5';
                if (cardsBox) cardsBox.style.opacity = '0.5';

                try {
                    const res = await fetch(fetchUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    if (!res.ok) throw new Error(`HTTP ${res.status}`);
                    const data = await res.json();

                    // Update Table & Period Label
                    tableBox.innerHTML = data.html;
                    periodLabel.textContent = data.period_label;
                    cardPeriodTexts.forEach(el => el.textContent = data.period_label);

                    // Update Summary Cards dynamically
                    if (data.cards) {
                        cardTotalBalance.textContent = data.cards.total_balance;
                        cardTotalSub.textContent = data.cards.total_sub;
                        cardTotalPaid.textContent = data.cards.total_paid;
                        cardTodayPay.textContent = data.cards.today_pay;
                        cardThisMonthPay.textContent = data.cards.this_month_pay;
                        cardPendingAmt.textContent = data.cards.pending_amt;
                        cardPendingSub.textContent = data.cards.pending_sub;
                        cardNetBalance.textContent = data.cards.net_balance;
                    }

                    window.history.replaceState({}, '', fetchUrl);
                } catch (err) {
                    console.error('Filter error:', err);
                } finally {
                    loadingBar.classList.add('hidden');
                    tableBox.style.opacity = '1';
                    if (cardsBox) cardsBox.style.opacity = '1';
                }
            }

            monthEl.addEventListener('change', () => {
                startDateEl.value = '';
                endDateEl.value = '';
                fetchFilteredLedger();
            });

            [startDateEl, endDateEl].forEach(el => {
                el.addEventListener('change', () => {
                    monthEl.value = '';
                    fetchFilteredLedger();
                });
            });

            editorEl.addEventListener('change', () => fetchFilteredLedger());

            resetBtn.addEventListener('click', () => {
                editorEl.value = '';
                monthEl.value = '';
                startDateEl.value = '';
                endDateEl.value = '';
                fetchFilteredLedger(true);
            });
        });
    </script>
</x-app-layout>
