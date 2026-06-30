@php
    $user = auth()->user();
    $roleName = strtolower(optional(optional($user)->role)->name ?? '');
    $roleLabel = strtoupper($roleName ?: 'USER');
    $pageTitle = trim($__env->yieldContent('title'));

    if ($pageTitle === '' && isset($header)) {
        $pageTitle = trim(strip_tags((string) $header));
    }

    if ($pageTitle === '') {
        $pageTitle = 'Dashboard';
    }

    // ── Grouped menu structure ──
    // Each group: ['label' => string|null, 'items' => [...]]
    $menuGroups = [
        'admin' => [
            [
                'label' => null,
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'layout-dashboard'],
                ],
            ],
            [
                'label' => 'Manajemen Data',
                'items' => [
                    ['label' => 'Data User', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'user-cog'],
                    ['label' => 'Data Guru', 'route' => 'admin.gurus.index', 'active' => 'admin.gurus.*', 'icon' => 'users'],
                    ['label' => 'Jabatan', 'route' => 'admin.jabatans.index', 'active' => 'admin.jabatans.*', 'icon' => 'briefcase-business'],
                ],
            ],
            [
                'label' => 'Penilaian',
                'items' => [
                    ['label' => 'Kriteria', 'route' => 'admin.kriterias.index', 'active' => 'admin.kriterias.*', 'icon' => 'clipboard-list'],
                    ['label' => 'Kompetensi', 'route' => 'admin.sub-kriterias.index', 'active' => 'admin.sub-kriterias.*', 'icon' => 'layers-3'],
                    ['label' => 'Indikator', 'route' => 'admin.indikators.index', 'active' => 'admin.indikators.*', 'icon' => 'list-checks'],
                    ['label' => 'Rubrik Score', 'route' => 'admin.indikator-scores.index', 'active' => 'admin.indikator-scores.*', 'icon' => 'star'],
                    ['label' => 'Penugasan', 'route' => 'admin.assignments.index', 'active' => 'admin.assignments.*', 'icon' => 'user-check'],
                    ['label' => 'Validasi Evidence', 'route' => 'admin.evidences.index', 'active' => 'admin.evidences.*', 'icon' => 'file-check-2'],
                    ['label' => 'Monitoring', 'route' => 'admin.monitoring.index', 'active' => 'admin.monitoring.*', 'icon' => 'monitor'],
                ],
            ],
            [
                'label' => 'Pengaturan',
                'items' => [
                    ['label' => 'Periode', 'route' => 'admin.periods.index', 'active' => 'admin.periods.*', 'icon' => 'calendar-range'],
                ],
            ],
        ],
        'guru' => [
            [
                'label' => null,
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'guru.dashboard', 'active' => 'guru.dashboard', 'icon' => 'layout-dashboard'],
                ],
            ],
            [
                'label' => 'Aktivitas',
                'items' => [
                    ['label' => 'Evidence', 'route' => 'guru.evidence.index', 'active' => 'guru.evidence.*', 'icon' => 'folder-check'],
                    ['label' => 'Self Assessment', 'route' => 'guru.self-assessment.index', 'active' => 'guru.self-assessment.*', 'icon' => 'clipboard-check'],
                    ['label' => 'Portofolio', 'route' => 'guru.portofolio.index', 'active' => 'guru.portofolio.*', 'icon' => 'award'],
                ],
            ],
        ],
        'penilai' => [
            [
                'label' => null,
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'penilai.dashboard', 'active' => 'penilai.dashboard', 'icon' => 'layout-dashboard'],
                ],
            ],
            [
                'label' => 'Penilaian',
                'items' => [
                    ['label' => 'Data Guru', 'route' => 'penilai.guru.index', 'active' => 'penilai.guru.*', 'icon' => 'users'],
                    ['label' => 'Hasil Penilaian', 'route' => 'penilai.hasil', 'active' => 'penilai.hasil*', 'icon' => 'bar-chart-3'],
                ],
            ],
        ],
    ];

    $groups = $menuGroups[$roleName] ?? [];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }} - SIMPEG MTSs</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap"
        rel="stylesheet" />
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Color-scheme hints for dark mode */
        :root { color-scheme: light; }
        :root.dark { color-scheme: dark; }
    </style>

    <!-- Script Anti-Flicker untuk membaca LocalStorage sebelum render -->
    <script>
        (function() {
            try {
                const theme = localStorage.getItem('theme') || 'auto';
                if (theme === 'dark' || (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased dark:bg-slate-900 dark:text-slate-200">
    {{-- Ambient background blobs for subtle glassmorphism depth --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -right-32 top-16 h-[28rem] w-[28rem] rounded-full bg-cyan-500/[.07] blur-3xl"></div>
        <div class="absolute -left-32 bottom-16 h-[28rem] w-[28rem] rounded-full bg-teal-500/[.06] blur-3xl"></div>
        <div class="absolute left-1/2 top-1/2 h-64 w-64 -translate-x-1/2 -translate-y-1/2 rounded-full bg-blue-500/[.04] blur-3xl"></div>
    </div>

    <div x-data="{ sidebarOpen: false, sidebarCollapsed: false }" class="min-h-screen lg:flex">
        {{-- Mobile overlay --}}
        <div x-cloak x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-sm lg:hidden"
            @click="sidebarOpen = false"></div>

        {{-- ═══════════════ SIDEBAR ═══════════════ --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-[17.5rem] shrink-0 flex-col text-white shadow-2xl shadow-blue-950/25 transition-all duration-300 ease-in-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:rounded-none"
            style="background: linear-gradient(180deg, var(--sidebar-from) 0%, var(--sidebar-via) 45%, var(--sidebar-to) 100%); border-right: 1px solid rgba(255,255,255,0.08);"
            :class="[
                sidebarOpen ? 'translate-x-0' : '-translate-x-full',
                sidebarCollapsed ? 'lg:w-20' : 'lg:w-[17.5rem]'
            ]">

            <!-- Toggle button (desktop only, floating on border) -->
            <button type="button" 
                    class="hidden lg:flex absolute -right-3 top-[1.8rem] z-50 h-6 w-6 items-center justify-center rounded-full bg-cyan-500 text-white shadow-md border border-cyan-400 hover:bg-cyan-600 transition-all duration-300"
                    @click="sidebarCollapsed = !sidebarCollapsed">
                <i data-lucide="chevron-left" class="h-3.5 w-3.5 transition-transform duration-300" :class="sidebarCollapsed ? 'rotate-180' : ''"></i>
            </button>

            {{-- Logo / Brand --}}
            <div class="flex h-[4.5rem] shrink-0 items-center border-b border-white/[.08]"
                 :class="sidebarCollapsed ? 'lg:justify-center lg:px-0 px-5 gap-3' : 'px-5 gap-3'">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white p-0.5 shadow-md ring-1 ring-white/10 overflow-hidden">
                    <img src="{{ asset('images/logo-sekolah.jpeg') }}" 
                         alt="Logo" 
                         class="h-full w-full object-cover rounded-lg"
                         onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.classList.remove('hidden'); if(this.nextElementSibling) this.nextElementSibling.classList.add('flex');">
                    <div class="hidden h-full w-full items-center justify-center bg-white/[.12] text-white" style="display: none;">
                        <i data-lucide="graduation-cap" class="h-5 w-5"></i>
                    </div>
                </div>
                <div class="min-w-0" x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                    <h1 class="truncate text-[.95rem] font-bold leading-tight tracking-wide">SIMPEG</h1>
                    <p class="text-[.7rem] font-medium tracking-wider text-slate-300/70">MTS JIDRIS AS-SALAM</p>
                </div>
            </div>

            {{-- Navigation groups --}}
            <nav class="sidebar-nav-scroll flex-1 px-3 py-4">
                @foreach ($groups as $groupIndex => $group)
                    @if ($group['label'])
                        <p class="sidebar-group-label" x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">{{ $group['label'] }}</p>
                    @endif

                    <div class="space-y-0.5">
                        @foreach ($group['items'] as $item)
                            @if (\Illuminate\Support\Facades\Route::has($item['route']))
                                @php
                                    $isActive = request()->routeIs($item['active']);
                                @endphp
                                <a href="{{ route($item['route']) }}"
                                    class="sidebar-link {{ $isActive ? 'active' : '' }}"
                                    :class="sidebarCollapsed ? 'lg:justify-center lg:px-0 lg:gap-0 collapsed-link' : ''"
                                    :title="sidebarCollapsed ? '{{ $item['label'] }}' : ''"
                                    @if ($isActive) aria-current="page" @endif
                                    @click="{{ $isActive ? '$event.preventDefault()' : 'sidebarOpen = false' }}">
                                    <i data-lucide="{{ $item['icon'] }}"></i>
                                    <span class="truncate" x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">{{ $item['label'] }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>

                    {{-- Separator between groups (except last) --}}
                    @if (!$loop->last)
                        <div class="my-2 border-t border-white/[.06]" x-show="!sidebarCollapsed"></div>
                    @endif
                @endforeach
            </nav>

            {{-- Bottom: User card + Settings + Logout --}}
            <div class="shrink-0 border-t border-white/[.08] p-3 space-y-2">
                {{-- User card --}}
                <div class="flex items-center gap-3 rounded-2xl bg-white/[.07] p-2.5 ring-1 ring-white/[.08]"
                     :class="sidebarCollapsed ? 'lg:justify-center lg:p-2' : ''">
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400/80 to-teal-500/80 text-sm font-bold text-white shadow-sm">
                        {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1" x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                        <p class="truncate text-[.8rem] font-semibold leading-tight">{{ $user->name ?? 'User' }}</p>
                        <p class="mt-0.5 text-[.65rem] font-semibold tracking-wider text-slate-300/60">{{ $roleLabel }}</p>
                    </div>
                </div>

                {{-- Settings link --}}
                @if ($roleName === 'guru')
                    <a href="{{ route('guru.settings.index') }}"
                        class="sidebar-link {{ request()->routeIs('guru.settings.*') ? 'active' : '' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-0 lg:gap-0 collapsed-link' : ''"
                        :title="sidebarCollapsed ? 'Pengaturan' : ''">
                        <i data-lucide="settings"></i>
                        <span class="truncate" x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Pengaturan</span>
                    </a>
                @elseif ($roleName === 'penilai')
                    <a href="{{ route('penilai.settings.index') }}"
                        class="sidebar-link {{ request()->routeIs('penilai.settings.*') ? 'active' : '' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-0 lg:gap-0 collapsed-link' : ''"
                        :title="sidebarCollapsed ? 'Pengaturan' : ''">
                        <i data-lucide="settings"></i>
                        <span class="truncate" x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Pengaturan</span>
                    </a>
                @elseif ($roleName === 'admin')
                    <a href="{{ route('admin.settings.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-0 lg:gap-0 collapsed-link' : ''"
                        :title="sidebarCollapsed ? 'Pengaturan' : ''">
                        <i data-lucide="settings"></i>
                        <span class="truncate" x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Pengaturan</span>
                    </a>
                @endif

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-white/[.08] bg-white/[.06] transition-all duration-200 text-[.8rem] font-semibold text-white/80 hover:bg-white/[.12] hover:text-white"
                        :class="sidebarCollapsed ? 'lg:w-10 lg:h-10 lg:p-0 mx-auto justify-center' : 'px-3 py-2'"
                        :title="sidebarCollapsed ? 'Logout' : ''">
                        <i data-lucide="log-out" class="h-3.5 w-3.5"></i>
                        <span x-show="!sidebarCollapsed" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- ═══════════════ MAIN CONTENT ═══════════════ --}}
        <div class="relative flex min-h-screen flex-1 flex-col min-w-0 transition-all duration-300 ease-in-out">
            {{-- Header --}}
            <header class="sticky top-0 z-30 bg-transparent px-4 pt-4 sm:px-6 lg:px-8">
                <div class="glass-topbar flex h-16 items-center justify-between gap-4 px-4 sm:px-6">
                    <div class="flex min-w-0 items-center gap-3">
                        {{-- Mobile hamburger --}}
                        <button type="button"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200/80 bg-white text-slate-500 shadow-sm transition hover:bg-slate-50 lg:hidden"
                            @click="sidebarOpen = true">
                            <i data-lucide="menu" class="h-4 w-4"></i>
                        </button>

                        <div class="min-w-0">
                            <h2 class="truncate text-base font-bold text-slate-900 sm:text-lg">
                                {{ $pageTitle }}
                            </h2>
                            <p class="mt-0.5 hidden text-[11px] text-slate-400 sm:block">
                                Sistem Penilaian Kinerja Guru
                            </p>
                        </div>
                    </div>

                    {{-- Role badge --}}
                    <div
                        class="hidden items-center gap-2 rounded-xl border border-slate-200/60 bg-white/90 px-3 py-1.5 text-xs font-semibold text-slate-500 shadow-sm backdrop-blur sm:flex">
                        <i data-lucide="shield-check" class="h-3.5 w-3.5 text-cyan-600"></i>
                        {{ $roleLabel }}
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="mx-auto flex-1 w-full max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8">
                {{-- SUCCESS ALERT --}}
                @if (session('success'))
                    <div id="success-alert"
                        class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200/80 bg-emerald-50/90 px-5 py-4 text-emerald-700 shadow-sm backdrop-blur-sm transition">
                        <i data-lucide="check-circle" class="h-5 w-5 shrink-0"></i>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                @endif

                {{-- ERROR ALERT --}}
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200/80 bg-red-50/90 px-5 py-4 text-red-700 shadow-sm backdrop-blur-sm">
                        <div class="flex items-center gap-3 mb-2">
                            <i data-lucide="alert-circle" class="h-5 w-5 shrink-0"></i>
                            <span class="font-semibold text-sm">Terjadi kesalahan</span>
                        </div>
                        <ul class="space-y-1 list-disc ml-9 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- PAGE CONTENT --}}
                @hasSection('content')
                    @yield('content')
                @elseif (isset($slot))
                    {{ $slot }}
                @endif
            </main>
        </div>
    </div>

    <script>
        // Watch for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (localStorage.getItem('theme') === 'auto') {
                if (e.matches) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
        });

        // Global handler for Theme Selection Dropdown
        document.addEventListener('DOMContentLoaded', () => {
            const themeSelect = document.getElementById('theme-select');
            if (themeSelect) {
                // 1. Sync dropdown with localStorage on load
                themeSelect.value = localStorage.getItem('theme') || 'auto';
                
                // 2. Listen to changes
                themeSelect.addEventListener('change', function() {
                    const newTheme = this.value;
                    localStorage.setItem('theme', newTheme);
                    
                    if (newTheme === 'dark' || (newTheme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                });
            }
        });

        const renderIcons = () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderIcons);
        } else {
            renderIcons();
        }

        window.confirmDelete = function(url, title = null, message = null) {
            window.dispatchEvent(new CustomEvent('open-delete-modal', {
                detail: { url, title, message }
            }));
        };

        // Auto-dismiss success alert after 4 seconds
        setTimeout(() => {
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                successAlert.style.transition = 'all 0.5s ease';
                successAlert.style.opacity = '0';
                successAlert.style.transform = 'translateY(-10px)';
                setTimeout(() => successAlert.remove(), 500);
            }
        }, 4000);
    </script>
    <x-delete-confirm-modal />
    @stack('scripts')
</body>

</html>
