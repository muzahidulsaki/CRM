<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 print:hidden">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                    <span>📄</span> {{ $videoEditor->name }} - {{ __('Professional Profile & CV') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ __('Comprehensive CV overview including technical specs, billing rates, ratings, and financial details.') }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="printEditorCV()"
                    class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-xl text-xs transition shadow-sm flex items-center gap-1.5">
                    🖨️ {{ __('Print CV') }}
                </button>
                <a href="{{ route('video-editors.index') }}"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl text-xs transition">
                    ← {{ __('Back to Editors') }}
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Printable CV Wrapper Area -->
    <div id="printable-cv-area" class="w-full space-y-6 py-6 max-w-6xl mx-auto bg-white">

        <!-- Top CV Header Card -->
        <div
            class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8 flex flex-col sm:flex-row items-center gap-6 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-2 h-full bg-indigo-600"></div>

            <!-- Profile Photo -->
            <div class="shrink-0">
                @if ($videoEditor->photo_path)
                    <img src="{{ asset('storage/' . $videoEditor->photo_path) }}" alt="{{ $videoEditor->name }}"
                        class="w-28 h-28 rounded-2xl object-cover border-2 border-indigo-100 shadow-md">
                @else
                    <div
                        class="w-28 h-28 rounded-2xl bg-indigo-100 text-indigo-700 font-bold text-3xl flex items-center justify-center shadow-md">
                        {{ strtoupper(substr($videoEditor->name, 0, 2)) }}
                    </div>
                @endif
            </div>

            <!-- Basic Info -->
            <div class="flex-1 text-center sm:text-left space-y-2.5">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5">
                    <h1 class="text-2xl font-black text-gray-900">{{ $videoEditor->name }}</h1>
                    <span
                        class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        ID: #VE-{{ $videoEditor->id }}
                    </span>
                    @if ($videoEditor->status == 'active')
                        <span
                            class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            ● Active
                        </span>
                    @else
                        <span
                            class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                            ● Inactive
                        </span>
                    @endif
                </div>

                <div
                    class="text-xs text-gray-600 flex flex-wrap items-center justify-center sm:justify-start gap-4 font-medium">
                    <span class="flex items-center gap-1">📞 {{ $videoEditor->mobile ?? 'N/A' }}</span>
                    <span class="flex items-center gap-1">💬 WhatsApp: <strong
                            class="text-emerald-700 font-mono">{{ $videoEditor->whatsapp ?? 'N/A' }}</strong></span>
                    <span class="flex items-center gap-1">✉️ {{ $videoEditor->email ?? 'N/A' }}</span>
                    <span class="flex items-center gap-1">📍
                        {{ $videoEditor->district ?? 'N/A' }}{{ $videoEditor->upazila ? ', ' . $videoEditor->upazila : '' }}</span>
                </div>

                <div class="pt-2 flex flex-wrap items-center justify-center sm:justify-start gap-3">
                    <span
                        class="px-3.5 py-1.5 bg-indigo-600 text-white text-xs font-bold font-mono rounded-xl shadow-xs">
                        Rate: BDT {{ number_format($videoEditor->rate, 2) }} /s
                    </span>
                    <span class="px-3.5 py-1.5 bg-gray-100 text-gray-700 text-xs font-semibold rounded-xl">
                        Experience: {{ $videoEditor->experience ?? 'N/A' }}
                    </span>
                    <span
                        class="px-3.5 py-1.5 bg-amber-50 text-amber-800 text-xs font-semibold rounded-xl border border-amber-200">
                        Response: {{ $videoEditor->response_rating ?? 'N/A' }} | Quality:
                        {{ $videoEditor->quality_rating ?? 'N/A' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Grid Details Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Technical & Software Specs -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                <h3
                    class="text-xs font-bold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3 flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">💻</span>
                    {{ __('Technical & Software Expertise') }}
                </h3>
                <div class="space-y-3.5 text-xs">
                    <div>
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase mb-1">{{ __('Usable Software') }}</span>
                        <div class="font-semibold text-gray-800 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                            {{ $videoEditor->usable_software ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase mb-1">{{ __('Computer Configuration') }}</span>
                        <div class="font-mono text-gray-800 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                            {{ $videoEditor->computer_configuration ?? 'N/A' }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <div>
                            <span
                                class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Editable Language') }}</span>
                            <strong
                                class="text-gray-900 font-semibold">{{ $videoEditor->editable_language ?? 'N/A' }}</strong>
                        </div>
                        <div>
                            <span
                                class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Education') }}</span>
                            <strong class="text-gray-900 font-semibold">{{ $videoEditor->education ?? 'N/A' }}</strong>
                        </div>
                    </div>
                    <div class="pt-1 border-t border-gray-100">
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('IPS Facility') }}</span>
                        <strong
                            class="text-emerald-700 font-semibold">{{ $videoEditor->ip_facility ?? 'N/A' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Bank & Payout Details -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                <h3
                    class="text-xs font-bold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3 flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">🏦</span>
                    {{ __('Bank & Mobile Payout Details') }}
                </h3>
                <div class="space-y-3.5 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <span
                                class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Bank Name') }}</span>
                            <strong class="text-gray-900 font-semibold">{{ $videoEditor->bank_name ?? 'N/A' }}</strong>
                        </div>
                        <div>
                            <span
                                class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Branch Name') }}</span>
                            <strong
                                class="text-gray-900 font-semibold">{{ $videoEditor->bank_branch ?? 'N/A' }}</strong>
                        </div>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Account Holder') }}</span>
                        <strong
                            class="text-gray-900 font-semibold">{{ $videoEditor->account_holder ?? 'N/A' }}</strong>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Account Number') }}</span>
                        <strong
                            class="font-mono text-indigo-700 text-sm font-bold">{{ $videoEditor->account_number ?? 'N/A' }}</strong>
                    </div>
                    <div
                        class="pt-2 border-t border-gray-100 grid grid-cols-3 gap-2 bg-emerald-50/40 p-3 rounded-xl border border-emerald-100">
                        <div>
                            <span class="block text-[10px] font-bold text-emerald-800 uppercase">bKash</span>
                            <strong
                                class="font-mono text-emerald-900 text-xs">{{ $videoEditor->bkash_no ?? 'N/A' }}</strong>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-emerald-800 uppercase">Nagad</span>
                            <strong
                                class="font-mono text-emerald-900 text-xs">{{ $videoEditor->nagad_no ?? 'N/A' }}</strong>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-emerald-800 uppercase">Rocket</span>
                            <strong
                                class="font-mono text-emerald-900 text-xs">{{ $videoEditor->rocket_no ?? 'N/A' }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- NID & Verification Details -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                <h3
                    class="text-xs font-bold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3 flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">🪪</span>
                    {{ __('Identity & Verification (NID)') }}
                </h3>
                <div class="space-y-3.5 text-xs">
                    <div>
                        <span class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('NID Number') }}</span>
                        <strong
                            class="font-mono text-gray-900 text-sm font-bold">{{ $videoEditor->nid_number ?? 'N/A' }}</strong>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <span
                                class="block text-[10px] font-bold text-gray-400 uppercase">{{ __("Father's NID") }}</span>
                            <strong
                                class="font-mono text-gray-700 text-[11px]">{{ $videoEditor->fathers_nid ?? 'N/A' }}</strong>
                        </div>
                        <div>
                            <span
                                class="block text-[10px] font-bold text-gray-400 uppercase">{{ __("Mother's NID") }}</span>
                            <strong
                                class="font-mono text-gray-700 text-[11px]">{{ $videoEditor->mothers_nid ?? 'N/A' }}</strong>
                        </div>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase">{{ __('Full Address') }}</span>
                        <p class="text-gray-800 mt-0.5 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                            {{ $videoEditor->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <!-- Comments & Remarks -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                <h3
                    class="text-xs font-bold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3 flex items-center gap-2">
                    <span
                        class="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">📝</span>
                    {{ __('Comments & Remarks') }}
                </h3>
                <div class="space-y-3.5 text-xs">
                    <div>
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase mb-1">{{ __("Client's Comment") }}</span>
                        <p
                            class="text-gray-700 bg-gray-50 p-3 rounded-xl border border-gray-100 italic leading-relaxed">
                            {{ $videoEditor->clients_comment ?? __('No comments added.') }}</p>
                    </div>
                    <div>
                        <span
                            class="block text-[10px] font-bold text-gray-400 uppercase mb-1">{{ __('Official Admin Comment') }}</span>
                        <p
                            class="text-gray-700 bg-gray-50 p-3 rounded-xl border border-gray-100 italic leading-relaxed">
                            {{ $videoEditor->official_comment ?? __('No official notes added.') }}</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

   <!-- Print Script Optimized for 100% Single Page A4 Fit -->
    <script>
        function printEditorCV() {
            const printableContent = document.getElementById('printable-cv-area').innerHTML;
            const printWindow = window.open('', '_blank', 'height=900,width=800');

            printWindow.document.write('<html><head><title>Professional CV - {{ $videoEditor->name }}</title>');
            printWindow.document.write('<script src="https://cdn.tailwindcss.com"><\/script>');
            printWindow.document.write(`
                <style>
                    @page {
                        size: A4 portrait;
                        margin: 6mm;
                    }
                    * {
                        box-sizing: border-box;
                    }
                    body {
                        background-color: #ffffff !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        font-family: sans-serif;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                        font-size: 11px !important;
                        line-height: 1.25 !important;
                    }
                    #printable-cv-area {
                        width: 100% !important;
                        max-width: 100% !important;
                        margin: 0 auto !important;
                        padding: 0 !important;
                    }
                    /* Reduce spacing and paddings specifically for single page print */
                    #printable-cv-area .space-y-6 > :not([hidden]) ~ :not([hidden]) {
                        margin-top: 0.75rem !important;
                    }
                    #printable-cv-area .gap-6 {
                        gap: 0.75rem !important;
                    }
                    #printable-cv-area .p-6, #printable-cv-area .p-8 {
                        padding: 0.75rem !important;
                    }
                    #printable-cv-area .space-y-4 > :not([hidden]) ~ :not([hidden]) {
                        margin-top: 0.5rem !important;
                    }
                    #printable-cv-area .space-y-3\\.5 > :not([hidden]) ~ :not([hidden]) {
                        margin-top: 0.35rem !important;
                    }
                    #printable-cv-area img.w-28 {
                        width: 80px !important;
                        height: 80px !important;
                    }
                    #printable-cv-area h1 {
                        font-size: 18px !important;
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
