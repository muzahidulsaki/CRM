<x-app-layout>
    <div class="w-full py-6 space-y-5">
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

        <!-- Main Report Sheet Card (Projukti Sheba CRM Standard Light Theme) -->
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

                <!-- Filter Controls (AJAX Auto-Filter) -->
                <div class="flex flex-wrap items-center gap-2 print:hidden">
                    <!-- All Editors Dropdown -->
                    <select id="filter-editor"
                        class="bg-gray-50 border border-gray-300 text-gray-800 text-xs font-semibold rounded-lg px-3 py-2 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">All Editors</option>
                        @foreach ($allEditors as $ed)
                            <option value="{{ $ed->id }}" @selected($editorId == $ed->id)>
                                {{ $ed->name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Month Picker -->
                    <input type="month" id="filter-month" value="{{ $month }}"
                        class="bg-gray-50 border border-gray-300 text-gray-800 text-xs font-semibold rounded-lg px-3 py-2 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">

                    <span class="text-[11px] font-bold text-gray-400 px-1 uppercase">OR</span>

                    <!-- Start Date -->
                    <input type="date" id="filter-start-date" value="{{ $startDate }}" title="Start Date"
                        class="bg-gray-50 border border-gray-300 text-gray-800 text-xs font-semibold rounded-lg px-3 py-2 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">

                    <!-- End Date -->
                    <input type="date" id="filter-end-date" value="{{ $endDate }}" title="End Date"
                        class="bg-gray-50 border border-gray-300 text-gray-800 text-xs font-semibold rounded-lg px-3 py-2 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500">

                    <!-- Reset Button -->
                    <button type="button" id="filter-reset" title="Reset Filters (Show All)"
                        class="inline-flex items-center justify-center px-2.5 py-2 bg-gray-100 hover:bg-gray-200 border border-gray-300 text-gray-700 rounded-lg text-xs font-bold transition">
                        🔄
                    </button>

                    <!-- Excel Export Button -->
                    <a id="btn-export-excel"
                        href="{{ route('video-editors.ledgers.index', array_merge(request()->query(), ['export' => 'excel'])) }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs transition shadow-sm">
                        📊 Excel
                    </a>

                    <!-- Print / PDF Button -->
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

            <!-- Table Container (Updated via AJAX) -->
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
            const periodLabel = document.getElementById('ledger-period-label');
            const loadingBar = document.getElementById('ledger-loading');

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

                try {
                    const res = await fetch(fetchUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    if (!res.ok) throw new Error(`HTTP ${res.status}`);
                    const data = await res.json();
                    tableBox.innerHTML = data.html;
                    periodLabel.textContent = data.period_label;
                    window.history.replaceState({}, '', fetchUrl);
                } catch (err) {
                    console.error('Filter error:', err);
                } finally {
                    loadingBar.classList.add('hidden');
                    tableBox.style.opacity = '1';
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
