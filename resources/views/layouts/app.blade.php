<!DOCTYPE html>
<html lang="id" class="h-full bg-ems-paper">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#082F68">
    <title>@yield('title', 'Dashboard') - EMS Dagang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: #fff !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-full bg-ems-paper font-sans text-slate-700">
    @php
        $isAdmin = auth()->user()->isAdmin();
        $navigationGroups = $isAdmin
            ? [
                ['label' => 'Utama', 'items' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => ['dashboard'], 'icon' => 'home'],
                    ['label' => 'Kasir', 'route' => 'sales.create', 'active' => ['sales.create'], 'icon' => 'cashier'],
                    ['label' => 'Penjualan', 'route' => 'sales.index', 'active' => ['sales.index', 'sales.show'], 'icon' => 'history'],
                ]],
                ['label' => 'Persediaan', 'items' => [
                    ['label' => 'Barang', 'route' => 'products.index', 'active' => ['products.index', 'products.create', 'products.edit'], 'icon' => 'box'],
                    ['label' => 'Kategori', 'route' => 'categories.index', 'active' => ['categories.*'], 'icon' => 'tag'],
                    ['label' => 'Pemasok', 'route' => 'suppliers.index', 'active' => ['suppliers.*'], 'icon' => 'truck'],
                    ['label' => 'Pembelian', 'route' => 'purchases.index', 'active' => ['purchases.*'], 'icon' => 'cart'],
                    ['label' => 'Mutasi Stok', 'route' => 'stock-movements.index', 'active' => ['stock-movements.*'], 'icon' => 'adjust'],
                ]],
                ['label' => 'Rekap & Laporan', 'items' => [
                    ['label' => 'Pelanggan', 'route' => 'customers.index', 'active' => ['customers.*'], 'icon' => 'users'],
                    ['label' => 'Laporan', 'route' => 'reports.index', 'active' => ['reports.*'], 'icon' => 'chart'],
                    ['label' => 'Pengguna', 'route' => 'users.index', 'active' => ['users.*'], 'icon' => 'shield'],
                ]],
            ]
            : [
                ['label' => 'Aktivitas', 'items' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => ['dashboard'], 'icon' => 'home'],
                    ['label' => 'Kasir', 'route' => 'sales.create', 'active' => ['sales.create'], 'icon' => 'cashier'],
                    ['label' => 'Riwayat Penjualan', 'route' => 'sales.index', 'active' => ['sales.index', 'sales.show'], 'icon' => 'history'],
                    ['label' => 'Katalog Barang', 'route' => 'products.catalog', 'active' => ['products.catalog'], 'icon' => 'box'],
                ]],
            ];
    @endphp

    <div class="min-h-screen md:flex"
         x-data="{ sidebarOpen: false, profileMenuOpen: false, searchOpen: false, searchQuery: '', navigationLoading: false, navigationItems: [], init() { this.navigationItems = Array.from(this.$el.querySelectorAll('aside nav a')).map((link) => ({ label: link.textContent.trim(), url: link.href })); }, navigateToMenu() { const query = this.searchQuery.trim().toLowerCase(); const item = this.navigationItems.find((navigationItem) => navigationItem.label.toLowerCase().includes(query)); if (item) { this.navigationLoading = true; window.location.assign(item.url); } else { this.searchOpen = true; } }, markNavigation(event) { const link = event.target.closest('a[href]'); if (link && link.origin === window.location.origin && link.target !== '_blank' && event.button === 0 && !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) { this.navigationLoading = true; } } }"
         @keydown.escape.window="sidebarOpen = false; profileMenuOpen = false; searchOpen = false"
         @click.capture="markNavigation($event)"
         @submit.capture="if (!$event.target.matches('[data-ajax-form]')) navigationLoading = true">
        <div x-cloak
             x-show="navigationLoading"
             role="status"
             aria-live="polite"
             class="pointer-events-none fixed inset-x-0 top-0 z-[60] h-1 bg-blue-100">
            <span class="block h-full w-1/3 bg-ems-accent"></span>
            <span class="sr-only">Memuat halaman...</span>
        </div>
        <aside x-cloak
               class="fixed inset-y-0 left-0 z-50 flex w-60 flex-col bg-gradient-to-b from-ems-ink via-ems-forest to-[#052a61] text-white transition-transform motion-reduce:transition-none md:sticky md:top-0 md:h-screen md:shrink-0 md:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">
            <div class="flex h-20 items-center justify-between border-b border-white/10 px-5">
                <a href="{{ route('dashboard') }}" class="rounded-lg bg-white px-3 py-2 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-700">
                    <img src="{{ asset('images/ems-dagang-logo.png') }}"
                         alt="EMS Dagang, Enterprise Management System"
                         width="891"
                         height="432"
                         class="h-auto w-36">
                </a>
                <button type="button"
                        aria-label="Tutup navigasi"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-lg text-white hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-accent md:hidden"
                        @click="sidebarOpen = false">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>

            <nav aria-label="Navigasi utama" class="flex-1 space-y-6 overflow-y-auto px-3 py-6">
                @foreach ($navigationGroups as $group)
                    <div>
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-blue-100/80">{{ $group['label'] }}</p>
                        <ul class="mt-2 space-y-1">
                            @foreach ($group['items'] as $item)
                                @php($isActive = request()->routeIs(...$item['active']))
                                <li>
                                    <a href="{{ route($item['route']) }}"
                                       @if ($isActive) aria-current="page" @endif
                                       @click="sidebarOpen = false"
                                       class="flex min-h-11 items-center gap-3 rounded-lg border-l-2 px-3 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-accent motion-reduce:transition-none {{ $isActive ? 'border-ems-accent bg-white/15 text-white' : 'border-transparent text-blue-100/80 hover:bg-white/10 hover:text-white' }}">
                                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            @if ($item['icon'] === 'home')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 10 9-7 9 7M5 9v11h14V9M9 20v-6h6v6"/>
                                            @elseif ($item['icon'] === 'cashier')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 4h14v16H5zM8 8h8M8 12h2m4 0h2m-8 4h2m4 0h2"/>
                                            @elseif ($item['icon'] === 'history')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 12a8 8 0 108-8 8 8 0 00-5.7 2.4L4 9m0-5v5h5m3-2v5l3 2"/>
                                            @elseif ($item['icon'] === 'box')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 9 4.5v9L12 21l-9-4.5v-9L12 3zm0 9 9-4.5M12 12 3 7.5m9 4.5v9"/>
                                            @elseif ($item['icon'] === 'chart')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/>
                                            @elseif ($item['icon'] === 'tag')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5l9 9-8 8-9-9V6a3 3 0 013-3z"/>
                                            @elseif ($item['icon'] === 'truck')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6h11v11H3zM14 10h4l3 3v4h-7zM7 19a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z"/>
                                            @elseif ($item['icon'] === 'cart')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 4h2l2.4 11.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 8H6m4 13a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                                            @elseif ($item['icon'] === 'adjust')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 4v12m0 0-3-3m3 3 3-3m7 7V8m0 0-3 3m3-3 3 3"/>
                                            @elseif ($item['icon'] === 'users')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 10v-2a4 4 0 00-3-3.87m-1-12a4 4 0 010 7.75"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3 5 6v5c0 4.5 2.9 8.2 7 10 4.1-1.8 7-5.5 7-10V6l-7-3zm-3 9 2 2 4-4"/>
                                            @endif
                                        </svg>
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3 px-1">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/15 text-sm font-bold text-white" aria-hidden="true">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-semibold">{{ auth()->user()->name }}</span>
                        <span class="block truncate text-xs text-blue-100/75">{{ auth()->user()->email }}</span>
                    </span>
                </div>
                <p class="mt-2 px-1 text-xs font-medium text-blue-100/75">{{ $isAdmin ? 'Administrator EMS' : 'Staf Kasir' }}</p>
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-lg border border-white/20 px-3 text-sm font-medium text-white/90 transition-colors hover:border-white/40 hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-accent motion-reduce:transition-none">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar dari Akun
                    </button>
                </form>
            </div>
        </aside>

        <div x-cloak x-show="sidebarOpen"
             class="fixed inset-0 z-40 bg-slate-950/55 md:hidden"
             aria-hidden="true"
             @click="sidebarOpen = false"></div>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white no-print">
                <div class="grid min-h-16 grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-3 px-3 py-2 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                        <button type="button"
                                aria-label="Buka navigasi"
                                :aria-expanded="sidebarOpen.toString()"
                                class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg text-ems-forest hover:bg-ems-sage focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 md:hidden"
                                @click="sidebarOpen = true">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <a href="{{ route('dashboard') }}" class="rounded-md md:hidden focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">
                            <img src="{{ asset('images/ems-dagang-logo.png') }}"
                                 alt="EMS Dagang"
                                 width="891"
                                 height="432"
                                 class="h-10 w-auto">
                        </a>
                    </div>

                    <div class="relative min-w-0 max-w-xl justify-self-stretch"
                         @click.outside="searchOpen = false">
                        <label for="navigation-search" class="flex min-h-11 min-w-0 items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm text-slate-600 transition-colors focus-within:border-blue-600 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-600/15">
                            <svg class="h-4 w-4 shrink-0 text-ems-forest" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" stroke-width="2"/>
                                <path stroke-linecap="round" stroke-width="2" d="m20 20-4-4"/>
                            </svg>
                            <span class="shrink-0 text-xs font-semibold text-slate-500 sm:text-sm">Cari</span>
                            <input id="navigation-search"
                                   type="search"
                                   autocomplete="off"
                                   aria-label="Cari menu navigasi"
                                   aria-controls="navigation-search-results"
                                   :aria-expanded="(searchOpen && searchQuery.trim() !== '').toString()"
                                   placeholder="menu..."
                                   x-model="searchQuery"
                                   @focus="searchOpen = true"
                                   @input="searchOpen = true"
                                   @keydown.escape.stop="searchOpen = false"
                                   @keydown.enter.prevent="navigateToMenu()"
                                   class="min-w-0 flex-1 border-0 bg-transparent p-0 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-0">
                        </label>

                        <div id="navigation-search-results"
                             x-cloak
                             x-show="searchOpen && searchQuery.trim() !== ''"
                             x-transition.opacity.duration.100ms
                             class="absolute left-0 right-0 top-full z-40 mt-2 overflow-hidden rounded-xl border border-slate-200 bg-white py-2 shadow-lg">
                            <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Menu yang cocok</p>
                            <ul x-show="navigationItems.some((item) => item.label.toLowerCase().includes(searchQuery.trim().toLowerCase()))">
                                <template x-for="item in navigationItems.filter((item) => item.label.toLowerCase().includes(searchQuery.trim().toLowerCase())).slice(0, 6)" :key="item.url">
                                    <li>
                                        <a :href="item.url"
                                           @click="searchOpen = false"
                                           class="flex min-h-11 items-center px-3 text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">
                                            <span x-text="item.label"></span>
                                        </a>
                                    </li>
                                </template>
                            </ul>
                            <p x-show="!navigationItems.some((item) => item.label.toLowerCase().includes(searchQuery.trim().toLowerCase()))"
                               role="status"
                               class="px-3 py-3 text-sm text-slate-600">
                                Tidak ada menu yang cocok. Coba kata lain.
                            </p>
                        </div>
                    </div>

                    <div class="relative shrink-0" @click.outside="profileMenuOpen = false">
                        <button type="button"
                                @click="profileMenuOpen = !profileMenuOpen"
                                :aria-expanded="profileMenuOpen.toString()"
                                aria-label="Buka menu akun"
                                class="flex min-h-11 items-center gap-2 rounded-lg px-2 transition-colors hover:bg-ems-paper focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 motion-reduce:transition-none">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-ems-forest">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden max-w-40 text-left sm:block">
                                <span class="block truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                                <span class="block text-xs text-slate-500">{{ $isAdmin ? 'Administrator' : 'Staf Kasir' }}</span>
                            </span>
                            <svg class="hidden h-4 w-4 text-slate-500 sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <div x-cloak x-show="profileMenuOpen"
                             class="absolute right-0 top-full mt-2 w-64 rounded-xl border border-slate-200 bg-white p-3 shadow-lg">
                            <p class="truncate px-2 text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="truncate px-2 pt-1 text-xs text-slate-500">{{ auth()->user()->email }}</p>
                            <form action="{{ route('logout') }}" method="POST" class="mt-2 border-t border-slate-100 pt-2">
                                @csrf
                                <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-lg px-2 text-left text-sm font-semibold text-rose-700 hover:bg-rose-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">
                                    <span>Keluar dari Akun</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

    <div class="mx-auto w-full max-w-screen-2xl px-4 pt-5 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-3 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-sm text-emerald-800" role="alert">
                <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 12 2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="flex-1">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-3 flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-sm text-rose-800" role="alert">
                <svg class="h-5 w-5 shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="flex-1">{{ session('error') }}</div>
            </div>
        @endif

        @if(session('warning'))
            <div class="mb-3 flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-sm text-amber-800" role="alert">
                <svg class="h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div class="flex-1">{{ session('warning') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-3 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-sm text-rose-800">
                <div class="mb-1 flex items-center gap-2 font-semibold">
                    <svg class="h-5 w-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Terdapat kesalahan pada input:
                </div>
                <ul class="list-inside list-disc space-y-0.5 text-xs text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <main class="mx-auto w-full max-w-screen-2xl px-4 pb-10 pt-6 sm:px-6 lg:px-8 lg:pt-8"
          :aria-busy="navigationLoading.toString()">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">@yield('page-title', 'Enterprise Management System')</h1>
                <p class="mt-1 text-sm text-slate-600">@yield('page-subtitle', 'Sistem Manajemen Terpadu Usaha Dagang')</p>
            </div>
            @if (!request()->routeIs('dashboard') && ($isAdmin || !request()->routeIs('sales.create')))
                <a href="{{ route('dashboard') }}"
                   class="inline-flex min-h-11 shrink-0 items-center gap-2 self-start rounded-lg border border-slate-200 bg-white px-4 text-sm font-semibold text-ems-forest transition hover:border-ems-forest/30 hover:bg-ems-sage active:bg-ems-sage/70 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 motion-reduce:transition-none sm:self-auto">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7 7-7M3 12h18"/>
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>
            @endif
        </div>
        @yield('content')
    </main>

    <footer class="mx-auto max-w-screen-2xl px-4 pb-6 text-xs text-slate-600 sm:px-6 lg:px-8">
        &copy; {{ date('Y') }} EMS Dagang
    </footer>
        </div>
    </div>

    @if ($isAdmin)
        @include('components.admin-assistant-drawer')
    @endif

    @stack('scripts')
</body>
</html>
