<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ __('Video Editors Management') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ __('Complete overview of video editors, per-second rates, technical specs, ratings, and locations.') }}
                </p>
            </div>
            <a href="{{ route('video-editors.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                {{ __('Add New Editor') }}
            </a>
        </div>
    </x-slot>

    <div class="w-full space-y-6">

        <!-- FILTER & SEARCH BAR SECTION -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4">
            <form method="GET" action="{{ route('video-editors.index') }}"
                class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-center">
                <!-- Search by Name, Mobile or NID -->
                <div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="{{ __('Search by Name, Mobile, NID...') }}"
                        class="w-full text-xs rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Filter by Status -->
                <div>
                    <select name="status"
                        class="w-full text-xs rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 font-semibold">
                        <option value="all" @selected(request('status') == 'all')>{{ __('All Statuses') }}</option>
                        <option value="active" @selected(request('status', 'active') == 'active')>{{ __('Active') }}</option>
                        <option value="inactive" @selected(request('status') == 'inactive')>{{ __('Inactive') }}</option>
                    </select>
                </div>

                <!-- Filter by District -->
                <div>
                    <input type="text" name="district" value="{{ request('district') }}"
                        placeholder="{{ __('Filter by District (e.g. Dhaka)...') }}"
                        class="w-full text-xs rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="w-full px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold uppercase tracking-wider rounded-lg transition shadow-sm">
                        {{ __('Filter') }}
                    </button>
                    @if (request()->anyFilled(['search', 'status', 'district']))
                        <a href="{{ route('video-editors.index') }}"
                            class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold rounded-lg transition"
                            title="Reset Filters">
                            ✕
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

            <!-- Table Header Bar -->
            <div class="p-5 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">
                    {{ __('All Video Editors Records') }}
                </h3>
                <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg font-mono">
                    Total: {{ $editors->total() ?? count($editors) }}
                </span>
            </div>

            <!-- Responsive Table Wrapper -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50 text-left text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                            <th class="px-5 py-3.5">{{ __('Editor & Identity') }}</th>
                            <th class="px-5 py-3.5">{{ __('Contact & Location Details') }}</th>
                            <th class="px-5 py-3.5">{{ __('Experience & Computer Config') }}</th>
                            <th class="px-5 py-3.5">{{ __('Ratings & Software') }}</th>
                            <th class="px-5 py-3.5">{{ __('Billing Rate') }}</th>
                            <th class="px-5 py-3.5">{{ __('Status') }}</th>
                            <th class="px-5 py-3.5 text-right">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white text-xs">
                        @forelse($editors as $editor)
                            <tr class="hover:bg-gray-50/80 transition align-top">

                                <!-- 1. Name, ID, NID & Profile Photo -->
                                <td class="px-5 py-4">
                                    <div class="flex items-start gap-3">
                                        @if ($editor->photo_path)
                                            <img src="{{ asset('storage/' . $editor->photo_path) }}"
                                                alt="{{ $editor->name }}"
                                                class="w-9 h-9 rounded-xl object-cover border border-gray-200 shadow-2xs shrink-0 mt-0.5">
                                        @else
                                            <div
                                                class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                                {{ strtoupper(substr($editor->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-bold text-gray-900 text-sm break-words leading-snug">
                                                {{ $editor->name }}
                                            </div>
                                            <div class="text-[11px] text-indigo-600 font-mono font-semibold mt-0.5">
                                                ID: #VE-{{ $editor->id }}
                                            </div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">
                                                NID: {{ $editor->nid_number ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- 2. Full Contact & Location -->
                                <td class="px-5 py-4 text-gray-600 space-y-1">
                                    <div><strong class="text-gray-800">Mobile:</strong> {{ $editor->mobile ?? 'N/A' }}
                                    </div>
                                    <div><strong class="text-gray-800">WhatsApp:</strong>
                                        {{ $editor->whatsapp ?? 'N/A' }}</div>
                                    <div><strong class="text-gray-800">Email:</strong> {{ $editor->email ?? 'N/A' }}
                                    </div>
                                    <div class="text-[11px] text-gray-500 pt-0.5">
                                        📍 <strong>Location:</strong> {{ $editor->district ?? 'N/A' }},
                                        {{ $editor->upazila ?? '' }}
                                    </div>
                                </td>

                                <!-- 3. Experience & Computer Specs -->
                                <td class="px-5 py-4 text-gray-600 space-y-1">
                                    <div><strong class="text-gray-800">Experience:</strong>
                                        {{ $editor->experience ?? 'N/A' }}</div>
                                    <div class="text-[11px] text-gray-500"
                                        title="{{ $editor->computer_configuration }}">
                                        <strong class="text-gray-700">Computer Config:</strong>
                                        {{ $editor->computer_configuration ?? 'N/A' }}
                                    </div>
                                    <div class="text-[10px] text-emerald-600 font-semibold pt-0.5">
                                        IPS Facility: {{ $editor->ip_facility ?? 'N/A' }}
                                    </div>
                                </td>

                                <!-- 4. Ratings & Software -->
                                <td class="px-5 py-4 text-gray-600 space-y-1.5">
                                    <div class="flex flex-col gap-1">
                                        <div class="text-[11px] font-semibold text-gray-800">
                                            Response Rating: <span
                                                class="text-amber-600 font-bold">{{ $editor->response_rating ?? 'N/A' }}</span>
                                        </div>
                                        <div class="text-[11px] font-semibold text-gray-800">
                                            Quality Rating: <span
                                                class="text-amber-600 font-bold">{{ $editor->quality_rating ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                    <div class="text-[11px] font-mono text-gray-500"
                                        title="{{ $editor->usable_software }}">
                                        <strong class="text-gray-700">Usable Software:</strong>
                                        {{ $editor->usable_software ?? 'N/A' }}
                                    </div>
                                </td>

                                <!-- 5. Active Rate (Per Second) -->
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        BDT {{ number_format($editor->rate, 2) }} /s
                                    </span>
                                </td>

                                <!-- 6. Status -->
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if ($editor->status == 'active')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            {{ __('Active') }}
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            {{ __('Inactive') }}
                                        </span>
                                    @endif
                                </td>

                                <!-- 7. Actions -->
                                <!-- 7. Actions -->
                                <td class="px-5 py-4 whitespace-nowrap text-right font-medium">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- View CV Button -->
                                        <a href="{{ route('video-editors.show', $editor->id) }}"
                                            class="px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg font-semibold transition flex items-center gap-1"
                                            title="View Professional CV">
                                            <span>📄</span> {{ __('CV') }}
                                        </a>

                                        <a href="{{ route('video-editors.edit', $editor->id) }}"
                                            class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-semibold transition">
                                            {{ __('Edit') }}
                                        </a>

                                        <form action="{{ route('video-editors.destroy', $editor->id) }}"
                                            method="POST" class="inline-block"
                                            onsubmit="return confirm('Are you sure you want to delete this editor?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg font-semibold transition">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-3">
                                        <div
                                            class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z" />
                                            </svg>
                                        </div>
                                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                                            {{ __('No video editors found.') }}
                                        </p>
                                        <a href="{{ route('video-editors.create') }}"
                                            class="text-xs font-bold text-indigo-600 hover:underline">
                                            + {{ __('Add your first video editor now') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            @if (method_exists($editors, 'links') && $editors->hasPages())
                <div class="p-4 border-t border-gray-200">
                    {{ $editors->links() }}
                </div>
            @endif

        </div>

    </div>
</x-app-layout>
