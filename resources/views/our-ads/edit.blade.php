<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">Edit Ad Campaign (#{{ $ad->ad_no }})</h2>
                <p class="text-xs text-slate-500 mt-1">Update campaign spending, engagements, and auto-calculated metrics.</p>
            </div>
            <a href="{{ route('our-ads.index') }}" class="px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">
                &larr; Back to Ads Tracker
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">

                @if($errors->any())
                    <div class="mb-6 p-4 bg-rose-50 border border-rose-300 rounded-xl text-rose-800 text-sm">
                        <h4 class="font-bold mb-1">Please fix the following issues:</h4>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('our-ads.update', $ad) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Date <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="ad_date" value="{{ old('ad_date', optional($ad->ad_date)->toDateString()) }}" required
                                class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Category <span class="text-rose-500">*</span>
                            </label>
                            <select name="category" required class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $ad->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Country / Campaign Name <span class="text-rose-500">*</span>
                            </label>
                            <select name="country" required class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                                @foreach($countries as $cnt)
                                    <option value="{{ $cnt }}" {{ old('country', $ad->country) === $cnt ? 'selected' : '' }}>{{ $cnt }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Previous Dollar ($) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" step="0.01" min="0" name="previous_dollar" value="{{ old('previous_dollar', $ad->previous_dollar) }}" required
                                class="w-full text-xs font-mono font-bold px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Running Dollar ($) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" step="0.01" min="0" name="running_dollar" value="{{ old('running_dollar', $ad->running_dollar) }}" required
                                class="w-full text-xs font-mono font-bold px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Previous Engage Qty <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" min="0" name="previous_engage_q" value="{{ old('previous_engage_q', $ad->previous_engage_q) }}" required
                                class="w-full text-xs font-mono font-bold px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                Running Engage Qty <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" min="0" name="running_engage_q" value="{{ old('running_engage_q', $ad->running_engage_q) }}" required
                                class="w-full text-xs font-mono font-bold px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                        <a href="{{ route('our-ads.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-lg transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-lg shadow-md transition">
                            Update Campaign Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
