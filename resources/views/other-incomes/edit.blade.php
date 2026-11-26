<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Edit Others Income (#{{ $income->income_no }})
                </h2>
                <p class="text-xs text-slate-500 mt-1">Update miscellaneous revenue, commissions, or secondary earnings
                    details.</p>
            </div>
            <a href="{{ route('other-incomes.index') }}"
                class="px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">
                &larr; Back to Others Income
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-rose-50 border border-rose-300 rounded-xl text-rose-800 text-sm">
                        <h4 class="font-bold mb-1">Please fix the following issues:</h4>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('other-incomes.update', $income) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Category <span class="text-rose-500">*</span>
                            </label>
                            <select name="category" required
                                class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}"
                                        {{ old('category', $income->category) === $cat ? 'selected' : '' }}>
                                        {{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Income Details <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title', $income->title) }}" required
                                class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none"
                                placeholder="e.g. Server Commission - October">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Amount ({{ __('BDT') }}) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" step="0.01" min="1" name="amount"
                                value="{{ old('amount', $income->amount) }}" required
                                class="w-full text-xs font-bold px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none"
                                placeholder="e.g. 15000">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Date of Income <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="income_date"
                                value="{{ old('income_date', optional($income->income_date)->toDateString()) }}"
                                required
                                class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Payment Method <span class="text-rose-500">*</span>
                            </label>
                            <select name="payment_method" required
                                class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                                @foreach ($methods as $m)
                                    <option value="{{ $m }}"
                                        {{ old('payment_method', $income->payment_method) === $m ? 'selected' : '' }}>
                                        {{ $m }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Received
                                From</label>
                            <input type="text" name="received_from"
                                value="{{ old('received_from', $income->received_from) }}"
                                class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none"
                                placeholder="e.g. Partner Company / Client Name">
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Recurring
                                Tracker</label>
                            <select name="recurring_frequency"
                                class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="">-- One-time Income --</option>
                                <option value="Monthly"
                                    {{ old('recurring_frequency', $income->recurring_frequency) === 'Monthly' ? 'selected' : '' }}>
                                    Monthly</option>
                                <option value="Yearly"
                                    {{ old('recurring_frequency', $income->recurring_frequency) === 'Yearly' ? 'selected' : '' }}>
                                    Yearly</option>
                                <option value="Initial"
                                    {{ old('recurring_frequency', $income->recurring_frequency) === 'Initial' ? 'selected' : '' }}>
                                    Initial</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Attach
                                Receipt (Optional)</label>
                            @if (!empty($income->attachment_path))
                                <div class="mb-2 text-xs text-indigo-600 font-semibold">
                                    Current File: <a href="{{ asset('storage/' . $income->attachment_path) }}"
                                        target="_blank" class="underline">View Attachment</a>
                                </div>
                            @endif
                            <input type="file" name="attachment"
                                class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-slate-100 file:font-semibold">
                        </div>

                        <div class="sm:col-span-2">
                            <label
                                class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Note</label>
                            <textarea name="notes" rows="2"
                                class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none"
                                placeholder="Any additional notes or transaction details...">{{ old('notes', $income->notes) }}</textarea>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                        <a href="{{ route('other-incomes.index') }}"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-lg transition">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg shadow-md transition">
                            Update Income Voucher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
