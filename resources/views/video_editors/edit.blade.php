<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ __('Edit Video Editor: ') }} {{ $videoEditor->name }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ __('Update video editor profile information, rates, skills, and documents.') }}
                </p>
            </div>
            <a href="{{ route('video-editors.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition">
                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ __('Back to Video Editors') }}
            </a>
        </div>
    </x-slot>

    <div class="w-full space-y-6">

        @if ($errors->any())
            <div class="p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 rounded-r-lg shadow-sm">
                <div class="font-bold text-sm">{{ __('Please fix the following errors:') }}</div>
                <ul class="mt-2 list-disc list-inside text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('video-editors.update', $videoEditor->id) }}"
            enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- SECTION 1: BASIC & CONTACT INFORMATION -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between border-b pb-3">
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <span
                            class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">1</span>
                        {{ __('Basic & Contact Information') }}
                    </h3>
                    <span class="text-xs text-rose-500 font-semibold">* {{ __('Required') }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Full Name') }}
                            <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $videoEditor->name) }}" required
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Active Rate (BDT/Sec)') }}
                            <span class="text-rose-500">*</span></label>
                        <input type="number" step="0.01" name="rate"
                            value="{{ old('rate', $videoEditor->rate) }}" required
                            class="w-full text-sm font-bold font-mono rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-indigo-600">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Status') }}</label>
                        <select name="status"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 font-semibold">
                            <option value="active"
                                {{ old('status', $videoEditor->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive"
                                {{ old('status', $videoEditor->status) == 'inactive' ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Mobile Number') }}</label>
                        <input type="text" name="mobile" value="{{ old('mobile', $videoEditor->mobile) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">💬
                            {{ __('WhatsApp Number') }}</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $videoEditor->whatsapp) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Email Address') }}</label>
                        <input type="email" name="email" value="{{ old('email', $videoEditor->email) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            <!-- SECTION 2: PROFESSIONAL & TECHNICAL SKILLS -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                <div class="flex items-center gap-2 border-b pb-3">
                    <span
                        class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">2</span>
                    <h3 class="text-base font-bold text-gray-900">{{ __('Professional & Technical Skills') }}</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Editable Language') }}</label>
                        <input type="text" name="editable_language"
                            value="{{ old('editable_language', $videoEditor->editable_language) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Experience') }}</label>
                        <input type="text" name="experience"
                            value="{{ old('experience', $videoEditor->experience) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Education') }}</label>
                        <input type="text" name="education" value="{{ old('education', $videoEditor->education) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>

                    <!-- 5-Star Response Rating Dropdown -->
                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Response Rating') }}</label>
                        <select name="response_rating"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 font-semibold">
                            <option value="">{{ __('Select Response Rating') }}</option>
                            <option value="5 Stars" @selected(old('response_rating', $videoEditor->response_rating) == '5 Stars')>⭐⭐⭐⭐⭐ (5 Stars - Excellent)</option>
                            <option value="4 Stars" @selected(old('response_rating', $videoEditor->response_rating) == '4 Stars')>⭐⭐⭐⭐ (4 Stars - Very Good)</option>
                            <option value="3 Stars" @selected(old('response_rating', $videoEditor->response_rating) == '3 Stars')>⭐⭐⭐ (3 Stars - Good)</option>
                            <option value="2 Stars" @selected(old('response_rating', $videoEditor->response_rating) == '2 Stars')>⭐⭐ (2 Stars - Fair)</option>
                            <option value="1 Star" @selected(old('response_rating', $videoEditor->response_rating) == '1 Star')>⭐ (1 Star - Poor)</option>
                        </select>
                    </div>

                    <!-- 5-Star Quality Rating Dropdown -->
                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Quality Rating') }}</label>
                        <select name="quality_rating"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 font-semibold">
                            <option value="">{{ __('Select Quality Rating') }}</option>
                            <option value="5 Stars" @selected(old('quality_rating', $videoEditor->quality_rating) == '5 Stars')>⭐⭐⭐⭐⭐ (5 Stars - Excellent)</option>
                            <option value="4 Stars" @selected(old('quality_rating', $videoEditor->quality_rating) == '4 Stars')>⭐⭐⭐⭐ (4 Stars - Very Good)</option>
                            <option value="3 Stars" @selected(old('quality_rating', $videoEditor->quality_rating) == '3 Stars')>⭐⭐⭐ (3 Stars - Good)</option>
                            <option value="2 Stars" @selected(old('quality_rating', $videoEditor->quality_rating) == '2 Stars')>⭐⭐ (2 Stars - Fair)</option>
                            <option value="1 Star" @selected(old('quality_rating', $videoEditor->quality_rating) == '1 Star')>⭐ (1 Star - Poor)</option>
                        </select>
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('IPS Facility') }}</label>
                        <input type="text" name="ip_facility"
                            value="{{ old('ip_facility', $videoEditor->ip_facility) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>

                    <div class="sm:col-span-3 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label
                                class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Usable Software') }}</label>
                            <textarea name="usable_software" rows="2"
                                class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">{{ old('usable_software', $videoEditor->usable_software) }}</textarea>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Computer Configuration') }}</label>
                            <textarea name="computer_configuration" rows="2"
                                class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">{{ old('computer_configuration', $videoEditor->computer_configuration) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: LOCATION & NID VERIFICATION -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                <div class="flex items-center gap-2 border-b pb-3">
                    <span
                        class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">3</span>
                    <h3 class="text-base font-bold text-gray-900">{{ __('Location & Verification (NID)') }}</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('District') }}</label>
                        <input type="text" name="district" value="{{ old('district', $videoEditor->district) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Upazila') }}</label>
                        <input type="text" name="upazila" value="{{ old('upazila', $videoEditor->upazila) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('NID Number') }}</label>
                        <input type="text" name="nid_number"
                            value="{{ old('nid_number', $videoEditor->nid_number) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 font-mono">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Father\'s NID') }}</label>
                        <input type="text" name="fathers_nid"
                            value="{{ old('fathers_nid', $videoEditor->fathers_nid) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 font-mono">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Mother\'s NID') }}</label>
                        <input type="text" name="mothers_nid"
                            value="{{ old('mothers_nid', $videoEditor->mothers_nid) }}"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 font-mono">
                    </div>

                    <div class="sm:col-span-3">
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Full Address') }}</label>
                        <textarea name="address" rows="2" class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">{{ old('address', $videoEditor->address) }}</textarea>
                    </div>

                    <div class="sm:col-span-3 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label
                                class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Clients Comment') }}</label>
                            <textarea name="clients_comment" rows="2"
                                class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">{{ old('clients_comment', $videoEditor->clients_comment) }}</textarea>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Official Comment') }}</label>
                            <textarea name="official_comment" rows="2"
                                class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">{{ old('official_comment', $videoEditor->official_comment) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: DOCUMENTS & PROFILE PHOTO UPDATE -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                <div class="flex items-center gap-2 border-b pb-3">
                    <span
                        class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">4</span>
                    <h3 class="text-base font-bold text-gray-900">{{ __('Profile Photo & NID Document Update') }}</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Profile Photo -->
                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Profile Photo') }}</label>
                        <input type="file" name="photo" accept="image/*"
                            class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-gray-300 rounded-lg cursor-pointer">

                        @if ($videoEditor->photo_path)
                            <div class="mt-3 flex items-center gap-3">
                                <img src="{{ asset('storage/' . $videoEditor->photo_path) }}" alt="Current Photo"
                                    class="w-14 h-14 object-cover rounded-xl border border-gray-200 shadow-sm">
                                <span class="text-xs text-gray-500 font-medium">{{ __('Current Photo') }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- NID File -->
                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('NID Scan Copy (Image/PDF)') }}</label>
                        <input type="file" name="nid_file" accept="image/*,.pdf"
                            class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-gray-300 rounded-lg cursor-pointer">

                        @if ($videoEditor->nid_path)
                            <div class="mt-3">
                                <a href="{{ asset('storage/' . $videoEditor->nid_path) }}" target="_blank"
                                    class="inline-flex items-center gap-1.5 text-xs text-indigo-600 hover:underline font-semibold bg-indigo-50 px-3 py-1.5 rounded-lg border border-indigo-200">
                                    <span>📄</span> {{ __('View Current NID Document') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- SECTION: BANK DETAILS & MOBILE BANKING -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-4">
                <div class="flex items-center gap-2 border-b pb-3">
                    <span
                        class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">💳</span>
                    <h3 class="text-base font-bold text-gray-900">{{ __('Bank Details & Mobile Banking') }}</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Bank Name') }}</label>
                        <input type="text" name="bank_name"
                            value="{{ old('bank_name', $videoEditor->bank_name ?? '') }}"
                            placeholder="e.g. City Bank / EBL"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Branch Name') }}</label>
                        <input type="text" name="bank_branch"
                            value="{{ old('bank_branch', $videoEditor->bank_branch ?? '') }}"
                            placeholder="e.g. Gulshan Branch"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Account Holder Name') }}</label>
                        <input type="text" name="account_holder"
                            value="{{ old('account_holder', $videoEditor->account_holder ?? '') }}"
                            placeholder="Name as per bank account"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Bank Account Number') }}</label>
                        <input type="text" name="account_number"
                            value="{{ old('account_number', $videoEditor->account_number ?? '') }}"
                            placeholder="Account Number / IBAN"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 font-mono">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-semibold text-gray-700 uppercase mb-1">{{ __('Routing Number (Optional)') }}</label>
                        <input type="text" name="routing_number"
                            value="{{ old('routing_number', $videoEditor->routing_number ?? '') }}"
                            placeholder="Routing Number"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">📱
                            {{ __('bKash Number') }}</label>
                        <input type="text" name="bkash_no"
                            value="{{ old('bkash_no', $videoEditor->bkash_no ?? '') }}" placeholder="017XXXXXXXX"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">📱
                            {{ __('Nagad Number') }}</label>
                        <input type="text" name="nagad_no"
                            value="{{ old('nagad_no', $videoEditor->nagad_no ?? '') }}" placeholder="017XXXXXXXX"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">📱
                            {{ __('Rocket Number') }}</label>
                        <input type="text" name="rocket_no"
                            value="{{ old('rocket_no', $videoEditor->rocket_no ?? '') }}" placeholder="017XXXXXXXX"
                            class="w-full text-sm rounded-lg border-gray-300 focus:ring-indigo-500 font-mono">
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end gap-3 pt-4">
                <a href="{{ route('video-editors.index') }}"
                    class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg text-sm transition">
                    {{ __('Cancel') }}
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm shadow-sm transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ __('Update Editor Profile') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
