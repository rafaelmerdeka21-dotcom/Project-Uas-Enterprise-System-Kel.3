@extends('layouts.app')

@section('title', 'Dashboard Staf')
@section('page-title', 'Aktivitas Kasir')
@section('page-subtitle', 'Ringkasan transaksi dan akses cepat untuk pekerjaan staf.')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col justify-between gap-5 rounded-2xl border border-ems-forest/10 bg-white p-5 sm:flex-row sm:items-end sm:p-7">
        <div>
            <p class="text-sm font-medium text-slate-600">{{ now()->translatedFormat('l, d F Y') }}</p>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ems-ink sm:text-3xl">Halo, {{ auth()->user()->name }}</h2>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Pantau penjualan Anda dan lanjutkan ke kasir atau katalog barang.</p>
        </div>
        <a href="{{ route('sales.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-ems-orange px-4 text-sm font-semibold text-white transition-colors hover:bg-orange-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-ink motion-reduce:transition-none">
            <x-action-icon name="add" class="mr-2" />
            Mulai transaksi
        </a>
    </section>

    <section aria-label="Ringkasan aktivitas staf" class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        <article class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <p class="text-sm font-medium text-slate-600">Penjualan hari ini</p>
            <p class="mt-3 break-words text-xl font-bold tracking-tight text-ems-ink sm:text-2xl">Rp {{ number_format($todaySalesAmount, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $todaySalesCount }} transaksi</p>
        </article>
        <article class="rounded-xl border border-slate-200 bg-ems-sage p-4 sm:p-5">
            <p class="text-sm font-medium text-slate-700">Penjualan bulan ini</p>
            <p class="mt-3 break-words text-xl font-bold tracking-tight text-ems-forest sm:text-2xl">Rp {{ number_format($monthSalesAmount, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-600">{{ $monthSalesCount }} transaksi</p>
        </article>
        <article class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <p class="text-sm font-medium text-slate-600">Produk katalog</p>
            <p class="mt-3 text-2xl font-bold tracking-tight text-ems-ink">{{ $totalProducts }}</p>
            <a href="{{ route('products.catalog') }}" class="mt-1 inline-flex min-h-8 items-center text-xs font-semibold text-ems-ink underline-offset-2 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">Buka katalog</a>
        </article>
        <article class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <p class="text-sm font-medium text-slate-600">Perlu diperiksa</p>
            <p class="mt-3 text-2xl font-bold tracking-tight text-amber-900">{{ $outOfStockCount + $lowStockCount }}</p>
            <p class="mt-1 text-xs text-slate-600">{{ $outOfStockCount }} habis, {{ $lowStockCount }} menipis</p>
        </article>
    </section>

    @if ($outOfStockCount > 0 || $lowStockCount > 0)
        <div class="flex flex-col justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center">
            <p class="text-sm text-amber-950">Beberapa barang memiliki stok terbatas. Periksa ketersediaan sebelum menyelesaikan transaksi.</p>
            <a href="{{ route('products.catalog') }}" class="inline-flex min-h-11 shrink-0 items-center font-semibold text-amber-950 underline-offset-2 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">Periksa katalog</a>
        </div>
    @endif

    <section aria-labelledby="staff-recent-sales-title" class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 id="staff-recent-sales-title" class="text-base font-semibold text-slate-900">Transaksi terbaru Anda</h2>
                <p class="mt-1 text-sm text-slate-600">Lima transaksi terakhir yang dibuat oleh akun ini.</p>
            </div>
            <a href="{{ route('sales.index') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-ems-ink underline-offset-2 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">Buka riwayat</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[32rem] text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th scope="col" class="pb-3 pr-3">Nomor faktur</th>
                        <th scope="col" class="pb-3 pr-3">Pelanggan</th>
                        <th scope="col" class="pb-3 pr-3">Waktu</th>
                        <th scope="col" class="pb-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentSales as $sale)
                        <tr>
                            <td class="py-3 pr-3 font-medium text-ems-ink">
                                <a href="{{ route('sales.show', $sale) }}" class="underline-offset-2 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">{{ $sale->invoice_number }}</a>
                            </td>
                            <td class="py-3 pr-3 text-slate-700">{{ $sale->customer->name ?? 'Umum' }}</td>
                            <td class="py-3 pr-3 text-slate-600">{{ $sale->sale_date->format('H:i') }}</td>
                            <td class="py-3 text-right font-semibold text-slate-900">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-sm text-slate-600">
                                Belum ada transaksi. Mulai dari halaman kasir untuk mencatat penjualan.
                                <a href="{{ route('sales.create') }}" class="ml-1 font-semibold text-ems-ink underline-offset-2 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">Buka kasir</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section aria-label="Akses fitur staf" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
        <a href="{{ route('sales.create') }}" class="flex min-h-20 items-center justify-between gap-4 rounded-xl bg-ems-forest px-5 py-4 text-white transition-colors hover:bg-ems-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange motion-reduce:transition-none">
            <span>
                <span class="block text-base font-semibold">Kasir</span>
                <span class="mt-1 block text-sm text-white/75">Buat transaksi penjualan baru</span>
            </span>
            <x-action-icon name="add" class="h-6 w-6" />
        </a>
        <a href="{{ route('products.catalog') }}" class="flex min-h-20 items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white px-5 py-4 text-ems-forest transition-colors hover:bg-ems-sage focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange motion-reduce:transition-none">
            <span>
                <span class="block text-base font-semibold">Katalog barang</span>
                <span class="mt-1 block text-sm text-slate-600">Cari nama barang dan cek stok tersedia</span>
            </span>
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"/>
            </svg>
        </a>
    </section>
</div>
@endsection
