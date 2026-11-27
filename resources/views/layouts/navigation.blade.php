@php
    $unreadNotificationCount = \App\Models\CrmNotification::where('is_read', false)->count();
    $currentUser = Auth::user();
    $currentLocale = app()->getLocale();
@endphp

<!-- Mobile Sidebar Drawer (Off-canvas) -->
<div x-show="sidebarOpen" 
     class="relative z-50 lg:hidden" 
     role="dialog" 
     aria-modal="true" 
     x-cloak>
    
    <!-- Backdrop Overlay -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/80 backdrop-blur-xs"
         @click="sidebarOpen = false"></div>

    <div class="fixed inset-0 flex">
        <div x-show="sidebarOpen"
             x-transition:enter="transition ease-in-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-300 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative mr-16 flex w-full max-w-xs flex-1">
            
            <!-- Close Button -->
            <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                <button type="button" @click="sidebarOpen = false" class="-m-2.5 p-2.5 text-white/80 hover:text-white transition">
                    <span class="sr-only">Close sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Drawer Content -->
            <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-slate-900 px-5 pb-4 custom-scrollbar ring-1 ring-white/10 sidebar-scroll-container">
                <!-- Brand Header -->
                <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-cyan-400 flex items-center justify-center text-white font-black text-xl shadow-lg shadow-indigo-500/25">
                            PS
                        </div>
                        <div>
                            <div class="font-extrabold text-white text-base tracking-tight leading-none">{{ __('Projukti Sheba') }}</div>
                            <div class="text-[11px] font-semibold text-indigo-400 tracking-wider uppercase mt-1">CRM & Business ERP</div>
                        </div>
                    </div>
                </div>

                <!-- Language Switcher in Mobile Drawer -->
                <div class="flex items-center justify-between p-1 bg-slate-800/80 rounded-xl border border-slate-700/60">
                    <a href="{{ route('locale.switch', 'bn') }}" 
                       class="flex-1 py-1 text-center text-xs font-bold rounded-lg transition {{ $currentLocale === 'bn' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-400 hover:text-white' }}">
                        🇧🇩 বাংলা
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}" 
                       class="flex-1 py-1 text-center text-xs font-bold rounded-lg transition {{ $currentLocale === 'en' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-400 hover:text-white' }}">
                        🇬🇧 English
                    </a>
                </div>

                <!-- Navigation Links -->
                @include('layouts.partials.sidebar-nav-links')

                <!-- User Profile at bottom -->
                @include('layouts.partials.sidebar-user-pill')
            </div>
        </div>
    </div>
</div>

<!-- Desktop Fixed Sidebar -->
<aside class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col">
    <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-slate-900 border-r border-slate-800 px-5 pb-4 custom-scrollbar sidebar-scroll-container">
        <!-- Brand Header -->
        <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-800">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-cyan-400 flex items-center justify-center text-white font-black text-xl shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition">
                    PS
                </div>
                <div>
                    <div class="font-extrabold text-white text-base tracking-tight leading-none group-hover:text-indigo-400 transition">{{ __('Projukti Sheba') }}</div>
                    <div class="text-[10px] font-bold text-indigo-400 tracking-wider uppercase mt-1">CRM & ERP Platform</div>
                </div>
            </a>

            <div class="flex items-center gap-1">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-soft-pulse" title="System Live & Healthy"></span>
            </div>
        </div>

        <!-- Navigation Links -->
        @include('layouts.partials.sidebar-nav-links')

        <!-- User Profile Pill at bottom -->
        @include('layouts.partials.sidebar-user-pill')
    </div>
</aside>

<!-- Sidebar Scroll Position Persistence & Auto-Scroll to Active Menu Item -->
<script>
    (function () {
        function restoreSidebarScroll() {
            const containers = document.querySelectorAll('.sidebar-scroll-container');
            containers.forEach(container => {
                const savedPos = sessionStorage.getItem('sidebar_scroll_pos');
                const activeLink = container.querySelector('[aria-current="page"], .active-nav-link, .bg-indigo-600, .bg-blue-600, .bg-yellow-500');

                if (savedPos !== null) {
                    container.scrollTop = parseInt(savedPos, 10);
                } else if (activeLink) {
                    activeLink.scrollIntoView({ block: 'center', inline: 'nearest' });
                }

                // If active link is outside visible area even with saved pos, make sure it is visible
                if (activeLink && savedPos === null) {
                    const cRect = container.getBoundingClientRect();
                    const aRect = activeLink.getBoundingClientRect();
                    if (aRect.top < cRect.top || aRect.bottom > cRect.bottom) {
                        activeLink.scrollIntoView({ block: 'center', inline: 'nearest' });
                    }
                }

                // Save scroll position on scroll
                container.addEventListener('scroll', function () {
                    sessionStorage.setItem('sidebar_scroll_pos', container.scrollTop);
                }, { passive: true });
            });
        }

        // Run immediately when DOM is ready and after layout/Alpine rendering
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                restoreSidebarScroll();
                setTimeout(restoreSidebarScroll, 80);
            });
        } else {
            restoreSidebarScroll();
            setTimeout(restoreSidebarScroll, 80);
        }

        // Save position when any link in sidebar is clicked
        document.addEventListener('click', function (e) {
            const link = e.target.closest('.sidebar-scroll-container a');
            if (link) {
                const container = link.closest('.sidebar-scroll-container');
                if (container) {
                    sessionStorage.setItem('sidebar_scroll_pos', container.scrollTop);
                }
            }
        });

        // Save position right before page navigates away
        window.addEventListener('beforeunload', function () {
            const container = document.querySelector('aside .sidebar-scroll-container');
            if (container) {
                sessionStorage.setItem('sidebar_scroll_pos', container.scrollTop);
            }
        });
    })();
</script>
