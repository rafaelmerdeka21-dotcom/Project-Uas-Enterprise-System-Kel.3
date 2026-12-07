<!DOCTYPE html>
<html lang="id" class="h-full bg-[#eaf1fb]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#eaf1fb">
    <title>Login - EMS Dagang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#eaf1fb] font-sans text-slate-800 antialiased">
    <div class="relative flex min-h-screen items-center justify-center">
        <nav aria-label="Navigasi halaman" class="absolute left-4 top-4 z-50">
            <a href="#login-form" class="sr-only rounded-lg bg-white px-4 py-3 font-semibold text-ems-ink focus:not-sr-only focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">Lewati ke formulir masuk</a>
        </nav>

        <main class="w-full max-w-[1180px]">
            <div class="grid w-full grid-cols-1 overflow-hidden bg-white shadow-xl sm:rounded-2xl lg:min-h-[680px] lg:grid-cols-[minmax(0,0.94fr)_minmax(0,1.06fr)] lg:shadow-2xl">
                <section aria-labelledby="login-title" class="flex flex-col justify-center px-6 py-9 sm:px-12 sm:py-12 lg:px-14">
                    <div class="mb-7">
                        <img src="{{ asset('images/ems-dagang-logo.png') }}"
                             alt="EMS Dagang, Enterprise Management System"
                             width="891"
                             height="432"
                             fetchpriority="high"
                             class="h-auto w-52 sm:w-56">
                        <h1 id="login-title" class="mt-6 text-3xl font-bold tracking-tight text-ems-ink">Login</h1>
                        <p class="mt-2 max-w-sm text-sm leading-6 text-slate-600">Masuk ke akun Anda untuk melanjutkan pengelolaan bisnis.</p>
                    </div>

                    @if (session('success'))
                        <div class="mb-5 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800" role="status">
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800" role="alert">
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="login-form" action="{{ route('login.post') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="sr-only">Alamat email</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-ems-ink" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 10v-2a4 4 0 00-3-3.87m-1-12a4 4 0 010 7.75"/>
                                </svg>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email', 'admin@ems.test') }}"
                                       autocomplete="username"
                                       required
                                       autofocus
                                       placeholder="Alamat email"
                                       class="min-h-12 w-full rounded-xl border border-slate-300 bg-white pl-12 pr-4 text-sm text-slate-900 placeholder:text-slate-500 focus:border-ems-ink focus:outline-none focus:ring-2 focus:ring-ems-ink/20">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="sr-only">Kata sandi</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-ems-ink" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 10V7a5 5 0 0110 0v3m-11 0h12a2 2 0 012 2v7a2 2 0 01-2 2H6a2 2 0 01-2-2v-7a2 2 0 012-2zm5 4v3"/>
                                </svg>
                                <input type="password"
                                       id="password"
                                       name="password"
                                       value="password"
                                       autocomplete="current-password"
                                       required
                                       placeholder="Kata sandi"
                                       class="min-h-12 w-full rounded-xl border border-slate-300 bg-white pl-12 pr-12 text-sm text-slate-900 placeholder:text-slate-500 focus:border-ems-ink focus:outline-none focus:ring-2 focus:ring-ems-ink/20">
                                <button type="button"
                                        data-password-toggle
                                        aria-controls="password"
                                        aria-label="Tampilkan kata sandi"
                                        aria-pressed="false"
                                        class="absolute right-2 top-1/2 inline-flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-slate-600 hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ems-ink">
                                    <svg data-password-visible class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6zm9.5-3a3 3 0 100 6 3 3 0 000-6z"/>
                                    </svg>
                                    <svg data-password-hidden class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.6 6.2A10.7 10.7 0 0112 6c6.3 0 9.5 6 9.5 6a16.8 16.8 0 01-3 3.8M6.2 6.2C3.7 7.8 2.5 12 2.5 12s3.2 6 9.5 6c1 0 1.9-.2 2.7-.5M9.9 9.9a3 3 0 004.2 4.2"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <label class="flex min-h-11 items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-ems-ink focus:ring-ems-ink">
                            <span>Ingat sesi saya</span>
                        </label>

                        <button type="submit"
                                class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-ems-ink px-4 text-sm font-semibold text-white transition-colors hover:bg-blue-800 active:bg-blue-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange motion-reduce:transition-none">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4m-5-4 5-5m0 0-5-5m5 5H3"/>
                            </svg>
                            Login
                        </button>
                    </form>

                    <div class="mt-6 border-t border-slate-200 pt-5">
                        <p class="mb-3 text-sm font-medium text-slate-700">Akses cepat pengujian</p>
                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                            <button type="button"
                                    data-login-email="admin@ems.test"
                                    class="min-h-16 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-left transition-colors hover:border-ems-ink/40 hover:bg-ems-sage focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-ink motion-reduce:transition-none">
                                <span class="block text-sm font-semibold text-slate-900">Role Admin</span>
                                <span class="text-sm text-slate-600">admin@ems.test</span>
                            </button>
                            <button type="button"
                                    data-login-email="staf@ems.test"
                                    class="min-h-16 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-left transition-colors hover:border-ems-ink/40 hover:bg-ems-sage focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-ink motion-reduce:transition-none">
                                <span class="block text-sm font-semibold text-slate-900">Role Staf</span>
                                <span class="text-sm text-slate-600">staf@ems.test</span>
                            </button>
                        </div>
                    </div>

                    <p class="mt-7 text-xs text-slate-600">&copy; {{ date('Y') }} EMS Dagang</p>
                </section>

                <aside aria-label="Ilustrasi fitur EMS Dagang" class="relative h-56 overflow-hidden bg-ems-ink sm:h-72 lg:h-auto">
                    <img src="{{ asset('images/login-business-panel.png') }}"
                         alt="Ilustrasi toko, proses penjualan, pengelolaan stok, dan laporan EMS Dagang."
                         width="657"
                         height="646"
                         class="absolute inset-0 h-full w-full object-cover object-[center_45%]">
                    <div class="absolute inset-x-0 bottom-0 hidden h-36 bg-gradient-to-t from-ems-ink via-ems-ink/95 to-transparent lg:block"></div>
                    <div class="absolute bottom-7 left-[28%] hidden w-[48%] rounded-xl bg-ems-ink px-4 py-3 text-white shadow-lg lg:block">
                        <p class="text-base font-bold tracking-wide">EMS DAGANG</p>
                        <p class="mt-1 text-xs text-white/85">Sistem manajemen usaha dagang</p>
                    </div>
                </aside>
            </div>
        </main>
    </div>
</body>
</html>
