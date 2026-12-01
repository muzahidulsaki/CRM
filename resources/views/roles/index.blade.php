<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2">
            <div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">
                    {{ __('Roles & Permissions Management') }}
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    {{ __('Configure module-wise access control for every Projukti Sheba CRM role') }}
                </p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                <span>{{ $permissions->flatten()->count() }} {{ __('Permissions') }}</span>
                <span>&bull;</span>
                <span>{{ $permissions->count() }} {{ __('Modules') }}</span>
            </span>
        </div>
    </x-slot>

    <div class="py-6" x-data="{ activeRole: {{ $activeRoleId }} }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">

                <!-- Left Sidebar: Select Role -->
                <div class="lg:col-span-1 space-y-2 lg:sticky lg:top-20">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider px-2 mb-2">
                        {{ __('System Roles') }}
                    </h3>
                    @foreach($roles as $r)
                        <button type="button"
                                @click="activeRole = {{ $r->id }}"
                                :class="activeRole === {{ $r->id }}
                                    ? 'bg-indigo-600 text-white border-indigo-600 shadow-md ring-2 ring-indigo-500/20'
                                    : 'bg-white text-gray-800 border-gray-200 hover:border-indigo-300 hover:bg-indigo-50/40'"
                                class="w-full text-left p-3.5 rounded-xl border shadow-xs flex justify-between items-center transition">
                            <div class="min-w-0 pr-2">
                                <h4 class="font-bold text-sm truncate"
                                    :class="activeRole === {{ $r->id }} ? 'text-white' : 'text-gray-800'">
                                    {{ $r->name }}
                                </h4>
                                <span class="text-[11px]"
                                      :class="activeRole === {{ $r->id }} ? 'text-indigo-100' : 'text-gray-500'">
                                    {{ $r->users->count() }} {{ __('users') }} &bull;
                                    {{ $r->slug === 'admin' ? $permissions->flatten()->count() : $r->permissions->count() }} {{ __('perms') }}
                                </span>
                            </div>
                            <span class="px-2 py-0.5 text-[10px] rounded font-mono shrink-0"
                                  :class="activeRole === {{ $r->id }} ? 'bg-indigo-800/80 text-white' : 'bg-gray-100 text-gray-600'">
                                {{ $r->slug }}
                            </span>
                        </button>
                    @endforeach
                </div>

                <!-- Right Panel: Active Role Permissions Configuration -->
                <div class="lg:col-span-3">
                    @foreach($roles as $role)
                        <div x-show="activeRole === {{ $role->id }}"
                             x-cloak
                             class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <form method="POST" action="{{ route('roles.update', $role) }}">
                                @csrf
                                @method('PUT')

                                <!-- Role Header + Save Controls -->
                                <div class="flex flex-col sm:flex-row justify-between sm:items-center pb-4 mb-5 border-b border-gray-100 gap-3">
                                    <div class="flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="text-lg font-bold text-gray-900">{{ $role->name }}</h3>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 font-mono">
                                                {{ $role->slug }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">{{ $role->description }}</p>
                                        <input type="hidden" name="name" value="{{ $role->name }}">
                                        <input type="hidden" name="description" value="{{ $role->description }}">
                                    </div>

                                    @if($role->slug === 'admin')
                                        <span class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 shrink-0">
                                            {{ __('Admin has unrestricted full access') }}
                                        </span>
                                    @else
                                        <div class="flex items-center gap-2 shrink-0">
                                            <button type="button"
                                                    onclick="toggleRoleAllPermissions(this, true)"
                                                    class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg transition">
                                                {{ __('Select All') }}
                                            </button>
                                            <button type="button"
                                                    onclick="toggleRoleAllPermissions(this, false)"
                                                    class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-lg transition">
                                                {{ __('Clear All') }}
                                            </button>
                                            <button type="submit"
                                                    class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                                {{ __('Save Changes') }}
                                            </button>
                                        </div>
                                    @endif
                                </div>

                                <!-- Module Cards Grid -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($permissions as $module => $modulePerms)
                                        @php
                                            $moduleTitle = $moduleLabels[$module] ?? ucwords(str_replace('_', ' ', $module));
                                            $checkedCount = $role->slug === 'admin'
                                                ? $modulePerms->count()
                                                : $modulePerms->filter(fn ($p) => $role->permissions->contains('id', $p->id))->count();
                                        @endphp
                                        <div class="module-card bg-slate-50/80 rounded-xl p-4 border border-slate-200/80 flex flex-col">
                                            <div class="flex items-center justify-between gap-2 mb-3 pb-2 border-b border-slate-200">
                                                <div class="flex items-center gap-2 min-w-0">
                                                    <h4 class="text-xs font-bold text-indigo-700 uppercase tracking-wider truncate">
                                                        {{ __($moduleTitle) }}
                                                    </h4>
                                                    <span class="module-counter px-1.5 py-0.5 text-[10px] font-mono font-bold rounded bg-indigo-100 text-indigo-700">
                                                        {{ $checkedCount }}/{{ $modulePerms->count() }}
                                                    </span>
                                                </div>

                                                @if($role->slug !== 'admin')
                                                    <button type="button"
                                                            onclick="toggleModulePermissions(this)"
                                                            class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-800 shrink-0">
                                                        {{ __('Toggle All') }}
                                                    </button>
                                                @endif
                                            </div>

                                            <div class="space-y-2">
                                                @foreach($modulePerms as $perm)
                                                    @php
                                                        $isChecked = $role->slug === 'admin' || $role->permissions->contains('id', $perm->id);
                                                    @endphp
                                                    <label class="flex items-start text-xs text-slate-700 hover:text-slate-950 cursor-pointer group"
                                                           title="{{ $perm->description }}">
                                                        <input type="checkbox"
                                                               name="permissions[]"
                                                               value="{{ $perm->id }}"
                                                               onchange="updateModuleCounter(this)"
                                                               {{ $isChecked ? 'checked' : '' }}
                                                               {{ $role->slug === 'admin' ? 'disabled' : '' }}
                                                               class="mt-0.5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-3.5 h-3.5 me-2 shrink-0">
                                                        <div class="leading-tight">
                                                            <span class="font-medium group-hover:text-indigo-700 transition">{{ __($perm->name) }}</span>
                                                            @if($perm->description)
                                                                <span class="block text-[10px] text-slate-400 mt-0.5">{{ $perm->description }}</span>
                                                            @endif
                                                        </div>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @if($role->slug !== 'admin')
                                    <div class="mt-6 pt-4 border-t border-gray-100 flex justify-end">
                                        <button type="submit"
                                                class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                                            {{ __('Save Changes for') }} {{ $role->name }}
                                        </button>
                                    </div>
                                @endif
                            </form>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>

    <script>
        function updateModuleCounter(el) {
            const card = el.closest('.module-card');
            if (!card) return;
            const boxes = card.querySelectorAll('input[type="checkbox"][name="permissions[]"]');
            const checked = card.querySelectorAll('input[type="checkbox"][name="permissions[]"]:checked').length;
            const counter = card.querySelector('.module-counter');
            if (counter) {
                counter.textContent = checked + '/' + boxes.length;
            }
        }

        function toggleModulePermissions(btn) {
            const card = btn.closest('.module-card');
            if (!card) return;
            const boxes = Array.from(card.querySelectorAll('input[type="checkbox"][name="permissions[]"]:not(:disabled)'));
            const allChecked = boxes.every(b => b.checked);
            boxes.forEach(b => b.checked = !allChecked);
            if (boxes.length) updateModuleCounter(boxes[0]);
        }

        function toggleRoleAllPermissions(btn, state) {
            const form = btn.closest('form');
            if (!form) return;
            form.querySelectorAll('input[type="checkbox"][name="permissions[]"]:not(:disabled)').forEach(b => {
                b.checked = state;
            });
            form.querySelectorAll('.module-card').forEach(card => {
                const first = card.querySelector('input[type="checkbox"][name="permissions[]"]');
                if (first) updateModuleCounter(first);
            });
        }
    </script>
</x-app-layout>
