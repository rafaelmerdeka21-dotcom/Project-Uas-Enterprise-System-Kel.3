<!DOCTYPE html>
<html lang="id" class="h-full bg-ems-paper">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#183A34">
    <title>Masuk - EMS Dagang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-ems-paper font-sans text-slate-800 antialiased">
    <div class="relative grid min-h-screen lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)]">
        <nav aria-label="Navigasi halaman" class="absolute left-4 top-4 z-50">
            <a href="#login-form" class="sr-only rounded-lg bg-white px-4 py-3 font-semibold text-ems-ink focus:not-sr-only focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">Lewati ke formulir masuk</a>
        </nav>
        <header class="flex flex-col justify-center gap-8 bg-ems-forest px-6 py-10 text-white sm:px-10 lg:px-14">
            <div class="mx-auto w-full max-w-sm rounded-2xl bg-white p-3 sm:p-4">
                <img src="{{ asset('images/ems-dagang-logo.png') }}"
                     alt="EMS Dagang, Enterprise Management System"
                     width="891"
                     height="432"
                     fetchpriority="high"
                     class="h-auto w-full">
            </div>
            <div class="mx-auto max-w-sm">
                <p class="text-sm font-semibold text-emerald-100">Sistem operasional usaha dagang</p>
                <p class="mt-2 text-sm leading-6 text-white/75">Kelola penjualan, persediaan, dan data usaha dari satu tempat.</p>
            </div>
        </header>

        <main class="flex items-center justify-center px-5 py-10 sm:px-8">
            <section aria-labelledby="login-title" class="w-full max-w-md">
                <div class="mb-7">
                    <p class="text-sm font-semibold text-ems-orange">EMS Dagang</p>
                    <h1 id="login-title" class="mt-2 text-3xl font-bold tracking-tight text-ems-ink">Masuk ke akun Anda</h1>
                    <p class="mt-2 text-sm text-slate-600">Gunakan akun yang terdaftar untuk melanjutkan.</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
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

                    <form id="login-form" action="{{ route('login.post') }}" method="POST" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Alamat email</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', 'admin@ems.test') }}"
                                   autocomplete="username"
                                   required
                                   autofocus
                                   placeholder="nama@perusahaan.com"
                                   class="min-h-12 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-ems-ink focus:outline-none focus:ring-2 focus:ring-ems-ink/20">
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Kata sandi</label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   value="password"
                                   autocomplete="current-password"
                                   required
                                   placeholder="Masukkan kata sandi"
                                   class="min-h-12 w-full rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-500 focus:border-ems-ink focus:outline-none focus:ring-2 focus:ring-ems-ink/20">
                        </div>

                        <label class="flex min-h-11 items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-ems-ink focus:ring-ems-ink">
                            <span>Ingat sesi saya</span>
                        </label>

                        <button type="submit"
                                class="flex min-h-12 w-full items-center justify-center rounded-lg bg-ems-ink px-4 text-sm font-semibold text-white transition-colors hover:bg-ems-forest active:bg-ems-forest focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange motion-reduce:transition-none">
                            Masuk ke sistem
                        </button>
                    </form>

                    <div class="mt-6 border-t border-slate-200 pt-5">
                        <p class="mb-3 text-xs font-semibold text-slate-600">Akses cepat pengujian</p>
                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                            <button type="button"
                                    onclick="document.getElementById('email').value='admin@ems.test'; document.getElementById('password').value='password';"
                                    class="min-h-12 rounded-lg border border-slate-200 bg-slate-50 px-3 text-left transition-colors hover:border-ems-ink/30 hover:bg-ems-sage focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange motion-reduce:transition-none">
                                <span class="block text-sm font-semibold text-slate-800">Role Admin</span>
                                <span class="text-xs text-slate-600">admin@ems.test</span>
                            </button>
                            <button type="button"
                                    onclick="document.getElementById('email').value='staf@ems.test'; document.getElementById('password').value='password';"
                                    class="min-h-12 rounded-lg border border-slate-200 bg-slate-50 px-3 text-left transition-colors hover:border-ems-ink/30 hover:bg-ems-sage focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange motion-reduce:transition-none">
                                <span class="block text-sm font-semibold text-slate-800">Role Staf</span>
                                <span class="text-xs text-slate-600">staf@ems.test</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="bg-ems-paper px-5 pb-5 text-center text-xs text-slate-600 lg:col-span-2">
            &copy; {{ date('Y') }} EMS Dagang
        </footer>
    </div>
</body>
</html>
