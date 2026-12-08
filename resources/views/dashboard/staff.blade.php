@extends('layouts.app')

@section('title', 'Dashboard Staf')
@section('page-title', 'Aktivitas Kasir')
@section('page-subtitle', 'Ringkasan transaksi dan akses cepat untuk pekerjaan staf.')

@section('content')
<div class="space-y-5">
    <section class="relative isolate overflow-hidden rounded-2xl bg-gradient-to-br from-ems-ink via-ems-forest to-blue-700 px-5 py-5 text-white sm:px-7 sm:py-6"
             style="background-image: linear-gradient(90deg, rgba(8, 47, 104, .98) 0%, rgba(7, 84, 184, .9) 52%, rgba(6, 58, 131, .6) 100%), url('{{ asset('images/login-warehouse-background.png') }}'); background-position: center right; background-size: cover;">
        <div class="relative z-10 flex flex-col justify-between gap-5 lg:min-h-36 lg:flex-row lg:items-end">
            <div class="max-w-3xl">
                <p class="inline-flex min-h-8 items-center rounded-full bg-ems-accent px-3 text-xs font-semibold text-ems-ink">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
                <h2 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">Halo, {{ auth()->user()->name }}</h2>
                <p class="mt-2 text-sm leading-6 text-blue-50 sm:text-base">Pantau penjualan Anda dan lanjutkan pekerjaan dari kasir atau katalog barang.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('sales.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-ems-accent px-4 text-sm font-bold text-ems-ink transition-colors hover:bg-orange-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white motion-reduce:transition-none">
                    <x-action-icon name="add" class="mr-2" />
                    Mulai transaksi
                </a>
                <a href="{{ route('products.catalog') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-white/60 bg-white px-4 text-sm font-semibold text-ems-ink transition-colors hover:bg-blue-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white motion-reduce:transition-none">
                    Buka katalog
                </a>
            </div>
        </div>
    </section>

    <section aria-label="Ringkasan aktivitas staf" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <x-dashboard-stat-card
            label="Penjualan hari ini"
            :value="'Rp '.number_format($todaySalesAmount, 0, ',', '.')"
            :detail="$todaySalesCount.' transaksi tercatat'"
            icon="cart"
            tone="blue" />
        <x-dashboard-stat-card
            label="Penjualan bulan ini"
            :value="'Rp '.number_format($monthSalesAmount, 0, ',', '.')"
            :detail="$monthSalesCount.' transaksi, '.now()->locale('id')->translatedFormat('F Y')"
            icon="chart"
            tone="soft-blue" />
        <x-dashboard-stat-card
            label="Barang terdaftar"
            :value="number_format($totalProducts, 0, ',', '.')"
            detail="Barang di katalog"
            icon="box"
            tone="orange" />
        <x-dashboard-stat-card
            label="Perlu diperiksa"
            :value="number_format($outOfStockCount + $lowStockCount, 0, ',', '.')"
            :detail="$outOfStockCount.' habis, '.$lowStockCount.' menipis'"
            icon="alert"
            :tone="$outOfStockCount + $lowStockCount > 0 ? 'warning' : 'soft-blue'" />
    </section>

    @if ($outOfStockCount > 0 || $lowStockCount > 0)
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center">
            <p class="text-sm text-amber-950">Beberapa barang memiliki stok terbatas. Periksa ketersediaan sebelum menyelesaikan transaksi.</p>
            <a href="{{ route('products.catalog') }}" class="inline-flex min-h-11 shrink-0 items-center rounded-md px-2 font-semibold text-amber-950 underline-offset-2 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-900">Periksa katalog</a>
        </div>
    @endif

    <section aria-labelledby="staff-recent-sales-title" class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4 sm:p-6">
        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 id="staff-recent-sales-title" class="text-base font-semibold text-ems-ink">Transaksi terbaru Anda</h2>
                <p class="mt-1 text-sm text-slate-600">Lima transaksi terakhir yang dibuat oleh akun ini.</p>
            </div>
            <a href="{{ route('sales.index') }}" class="inline-flex min-h-11 items-center rounded-md px-2 text-sm font-semibold text-blue-700 underline-offset-2 hover:text-blue-900 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Buka riwayat</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[36rem] text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600">
                        <th scope="col" class="px-3 py-3">No. transaksi</th>
                        <th scope="col" class="px-3 py-3">Tanggal</th>
                        <th scope="col" class="px-3 py-3">Pelanggan</th>
                        <th scope="col" class="px-3 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentSales as $sale)
                        <tr class="transition-colors hover:bg-blue-50/60 motion-reduce:transition-none">
                            <td class="whitespace-nowrap px-3 py-3 font-semibold text-ems-forest">
                                <a href="{{ route('sales.show', $sale) }}" class="rounded-sm underline-offset-2 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">{{ $sale->invoice_number }}</a>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-slate-600">{{ $sale->sale_date->locale('id')->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-3 py-3 text-slate-700">{{ $sale->customer->name ?? 'Umum' }}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-right font-semibold text-slate-900">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-3 py-8 text-center text-sm text-slate-600">
                                Belum ada transaksi. Mulai dari halaman kasir untuk mencatat penjualan.
                                <a href="{{ route('sales.create') }}" class="ml-1 font-semibold text-blue-700 underline-offset-2 hover:text-blue-900 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Buka kasir</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section aria-label="Akses fitur staf" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <a href="{{ route('sales.create') }}" class="flex min-h-20 items-center justify-between gap-4 rounded-xl bg-gradient-to-br from-ems-forest to-blue-700 px-5 py-4 text-white transition-colors hover:from-ems-ink hover:to-ems-forest focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-accent motion-reduce:transition-none">
            <span>
                <span class="block text-base font-semibold">Kasir</span>
                <span class="mt-1 block text-sm text-blue-50">Buat transaksi penjualan baru</span>
            </span>
            <x-action-icon name="add" class="h-6 w-6" />
        </a>
        <a href="{{ route('products.catalog') }}" class="flex min-h-20 items-center justify-between gap-4 rounded-xl border border-blue-200 bg-white px-5 py-4 text-ems-forest transition-colors hover:border-blue-300 hover:bg-blue-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 motion-reduce:transition-none">
            <span>
                <span class="block text-base font-semibold">Katalog barang</span>
                <span class="mt-1 block text-sm text-slate-600">Cari nama barang dan cek stok tersedia</span>
            </span>
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m7 4 5-2 5 2 5 2-2 11-8 4-8-4L2 6l5-2zm5 3v14m-8-15 8 4 8-4"/>
            </svg>
        </a>
    </section>
</div>
@endsection
