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
    <div class="relative flex min-h-screen items-center justify-center bg-cover bg-center p-4 sm:p-8 lg:p-10"
         style="background-image: linear-gradient(rgba(226, 237, 252, 0.42), rgba(7, 58, 131, 0.2)), url('{{ asset('images/login-warehouse-background.png') }}')">
        <nav aria-label="Navigasi halaman" class="absolute left-4 top-4 z-50">
            <a href="#login-form" class="sr-only rounded-lg bg-white px-4 py-3 font-semibold text-[#10366C] focus:not-sr-only focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#F7941D]">Lewati ke formulir masuk</a>
        </nav>

        <main class="w-full max-w-[1128px]">
            <div class="grid w-full grid-cols-1 overflow-hidden rounded-[28px] bg-white shadow-[0_28px_75px_rgba(7,42,90,0.28)] lg:min-h-[646px] lg:grid-cols-[minmax(0,0.94fr)_minmax(0,1.06fr)] lg:rounded-[38px]">
                <section aria-labelledby="login-title" class="flex flex-col px-6 py-8 sm:px-10 sm:py-10 lg:px-14 lg:py-9">
                    <div class="my-auto">
                        <div class="mb-5">
                            <img src="{{ asset('images/ems-dagang-logo.png') }}"
                                 alt="EMS Dagang, Enterprise Management System"
                                 width="891"
                                 height="432"
                                 fetchpriority="high"
                                 class="h-auto w-[250px] sm:w-[276px]">
                            <h1 id="login-title" class="mt-3 text-3xl font-bold tracking-tight text-[#10366C]">Login</h1>
                            <p class="mt-1 max-w-sm text-sm leading-5 text-[#526783]">Masuk ke akun Anda untuk melanjutkan pengelolaan bisnis.</p>
                        </div>

                        @if (session('success'))
                            <div class="mb-4 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800" role="status">
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800" role="alert">
                                <ul class="list-inside list-disc space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form id="login-form" action="{{ route('login.post') }}" method="POST" class="space-y-3">
                            @csrf

                            <div class="relative">
                                <label for="email" class="absolute -top-2 left-10 z-10 bg-white px-1 text-[11px] font-medium leading-none text-[#526783]">Alamat email</label>
                                <div class="relative">
                                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-[#10366C]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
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
                                           class="min-h-11 w-full rounded-[14px] border border-[#DCE3ED] bg-white pl-11 pr-4 text-sm text-[#10366C] placeholder:text-slate-500 focus:border-[#0754B8] focus:outline-none focus:ring-2 focus:ring-[#0754B8]/20">
                                </div>
                            </div>

                            <div class="relative">
                                <label for="password" class="absolute -top-2 left-10 z-10 bg-white px-1 text-[11px] font-medium leading-none text-[#526783]">Kata sandi</label>
                                <div class="relative">
                                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-[#10366C]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 10V7a5 5 0 0110 0v3m-11 0h12a2 2 0 012 2v7a2 2 0 01-2 2H6a2 2 0 01-2-2v-7a2 2 0 012-2zm5 4v3"/>
                                    </svg>
                                    <input type="password"
                                           id="password"
                                           name="password"
                                           value="password"
                                           autocomplete="current-password"
                                           required
                                           placeholder="Kata sandi"
                                           class="min-h-11 w-full rounded-[14px] border border-[#DCE3ED] bg-white pl-11 pr-12 text-sm text-[#10366C] placeholder:text-slate-500 focus:border-[#0754B8] focus:outline-none focus:ring-2 focus:ring-[#0754B8]/20">
                                    <button type="button"
                                            data-password-toggle
                                            aria-controls="password"
                                            aria-label="Tampilkan kata sandi"
                                            aria-pressed="false"
                                            class="absolute right-1.5 top-1/2 inline-flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-slate-600 transition-colors hover:bg-slate-100 active:scale-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-[#0754B8] disabled:cursor-not-allowed disabled:opacity-60">
                                        <svg data-password-visible class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6zm9.5-3a3 3 0 100 6 3 3 0 000-6z"/>
                                        </svg>
                                        <svg data-password-hidden class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.6 6.2A10.7 10.7 0 0112 6c6.3 0 9.5 6 9.5 6a16.8 16.8 0 01-3 3.8M6.2 6.2C3.7 7.8 2.5 12 2.5 12s3.2 6 9.5 6c1 0 1.9-.2 2.7-.5M9.9 9.9a3 3 0 004.2 4.2"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <label class="flex min-h-11 items-center gap-2 text-sm text-[#526783]">
                                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[#0754B8] focus:ring-[#0754B8]">
                                <span>Ingat sesi saya</span>
                            </label>

                            <button type="submit"
                                    data-login-submit
                                    class="flex min-h-11 w-full items-center justify-center gap-2 rounded-[14px] bg-[#0754B8] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#063A83] active:bg-[#10366C] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#F7941D] disabled:cursor-not-allowed disabled:opacity-75 motion-reduce:transition-none">
                                <svg data-login-icon class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4m-5-4 5-5m0 0-5-5m5 5H3"/>
                                </svg>
                                <svg data-login-spinner class="hidden h-5 w-5 animate-spin motion-reduce:animate-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" stroke-width="3" class="opacity-25"/>
                                    <path stroke-linecap="round" stroke-width="3" d="M21 12a9 9 0 00-9-9" class="opacity-90"/>
                                </svg>
                                <span data-login-label>Login</span>
                            </button>
                        </form>

                        <div class="mt-5 border-t border-[#DCE3ED] pt-4">
                            <p class="mb-2.5 text-sm font-semibold text-[#10366C]">Akses cepat pengujian</p>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button"
                                        data-login-email="admin@ems.test"
                                        class="min-h-16 rounded-xl border border-[#DCE3ED] bg-[#F5F7FA] px-3 py-2 text-left transition-colors hover:border-[#0754B8]/50 hover:bg-blue-50 active:scale-[0.99] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0754B8] disabled:cursor-not-allowed disabled:opacity-60 motion-reduce:transition-none">
                                    <span class="block text-sm font-semibold text-[#10366C]">Role Admin</span>
                                    <span class="break-all text-xs text-[#526783] sm:text-sm">admin@ems.test</span>
                                </button>
                                <button type="button"
                                        data-login-email="staf@ems.test"
                                        class="min-h-16 rounded-xl border border-[#DCE3ED] bg-[#F5F7FA] px-3 py-2 text-left transition-colors hover:border-[#0754B8]/50 hover:bg-blue-50 active:scale-[0.99] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0754B8] disabled:cursor-not-allowed disabled:opacity-60 motion-reduce:transition-none">
                                    <span class="block text-sm font-semibold text-[#10366C]">Role Staf</span>
                                    <span class="break-all text-xs text-[#526783] sm:text-sm">staf@ems.test</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <footer class="mt-5 text-xs text-[#526783]">&copy; {{ date('Y') }} EMS Dagang</footer>
                </section>

                <aside aria-label="Ilustrasi fitur EMS Dagang" class="relative hidden min-h-[646px] overflow-hidden bg-[#063A83] lg:block">
                    <img src="{{ asset('images/login-business-panel.png') }}"
                         alt="Kelola stok, proses penjualan, lihat laporan, dan gunakan dashboard EMS Dagang di laptop."
                         width="657"
                         height="646"
                         fetchpriority="high"
                         class="absolute inset-0 h-full w-full object-cover object-center">
                </aside>
            </div>
        </main>
    </div>
</body>
</html>
