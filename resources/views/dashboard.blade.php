@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Ikhtisar Usaha')
@section('page-subtitle', 'Pantau penjualan, persediaan, dan aktivitas operasional.')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col justify-between gap-5 rounded-2xl bg-ems-forest p-5 text-white sm:flex-row sm:items-end sm:p-7">
        <div>
            <p class="text-sm font-medium text-white/70">{{ now()->translatedFormat('l, d F Y') }}</p>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-white/75">Ringkasan kerja hari ini, dari transaksi kasir hingga kondisi stok barang.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('sales.create') }}" class="inline-flex min-h-11 items-center rounded-lg bg-ems-orange px-4 text-sm font-semibold text-white transition-colors hover:bg-orange-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white motion-reduce:transition-none">
                <x-action-icon name="add" class="mr-2" />
                Buka kasir
            </a>
            <a href="{{ route('reports.index') }}" class="inline-flex min-h-11 items-center rounded-lg border border-white/30 px-4 text-sm font-semibold text-white transition-colors hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white motion-reduce:transition-none">
                Lihat laporan
            </a>
        </div>
    </section>

    <section aria-label="Ringkasan usaha" class="grid grid-cols-2 gap-3 md:grid-cols-3 2xl:grid-cols-5">
        <article class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <p class="text-sm font-medium text-slate-600">Penjualan hari ini</p>
            <p class="mt-3 break-words text-xl font-bold tracking-tight text-ems-ink sm:text-2xl">Rp {{ number_format($todaySalesAmount, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $todaySalesCount }} transaksi</p>
        </article>
        <article class="rounded-xl border border-slate-200 bg-ems-sage p-4 sm:p-5">
            <p class="text-sm font-medium text-slate-700">Penjualan bulan ini</p>
            <p class="mt-3 break-words text-xl font-bold tracking-tight text-ems-forest sm:text-2xl">Rp {{ number_format($monthSalesAmount, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-600">{{ now()->translatedFormat('F Y') }}</p>
        </article>
        <article class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <p class="text-sm font-medium text-slate-600">Pembelian bulan ini</p>
            <p class="mt-3 break-words text-xl font-bold tracking-tight text-ems-ink sm:text-2xl">Rp {{ number_format($monthPurchasesAmount, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">Purchase order, tidak termasuk pembatalan</p>
        </article>
        <article class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <p class="text-sm font-medium text-slate-600">Barang terdaftar</p>
            <p class="mt-3 text-2xl font-bold tracking-tight text-ems-ink">{{ $totalProducts }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $totalCategories }} kategori</p>
        </article>
        <article class="rounded-xl border border-slate-200 bg-white p-4 sm:p-5">
            <p class="text-sm font-medium text-slate-600">Pelanggan terdaftar</p>
            <p class="mt-3 text-2xl font-bold tracking-tight text-ems-ink">{{ $totalCustomers }}</p>
            <a href="{{ route('customers.index') }}" class="mt-1 inline-flex min-h-8 items-center text-xs font-semibold text-ems-ink underline-offset-2 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">Buka data pelanggan</a>
        </article>
    </section>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.7fr)_minmax(18rem,0.9fr)]">
        <section aria-labelledby="monthly-sales-chart-title" class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="monthly-sales-chart-title" class="text-base font-semibold text-slate-900">Tren penjualan</h2>
                    <p class="mt-1 text-sm text-slate-600">Nilai transaksi per bulan, enam bulan terakhir.</p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-medium text-slate-500">Total periode</p>
                    <p class="mt-1 text-lg font-bold text-ems-ink">Rp {{ number_format($salesChartTotal, 0, ',', '.') }}</p>
                </div>
            </div>

            @if ($salesChartHasData)
                <div class="mt-6 grid grid-cols-[3.5rem_minmax(0,1fr)] items-stretch gap-3 sm:grid-cols-[4.5rem_minmax(0,1fr)] sm:gap-4">
                    <div aria-hidden="true" class="flex h-52 flex-col justify-between pb-9 text-right text-[10px] text-slate-500 sm:text-xs">
                        <span class="whitespace-nowrap">{{ $salesChartMaxLabel }}</span>
                        <span class="whitespace-nowrap">{{ $salesChartMidpointLabel }}</span>
                        <span class="whitespace-nowrap">Rp 0</span>
                    </div>
                    <div class="relative h-52 min-w-0" role="img" aria-label="Grafik nilai penjualan enam bulan terakhir">
                        <div aria-hidden="true" class="absolute inset-x-0 top-0 bottom-9 flex flex-col justify-between">
                            <span class="border-t border-slate-100"></span>
                            <span class="border-t border-dashed border-slate-200"></span>
                            <span class="border-t border-slate-200"></span>
                        </div>
                        <div aria-hidden="true" class="absolute inset-x-0 top-0 bottom-9 grid grid-cols-6 gap-1 sm:gap-3">
                            @foreach ($salesChart as $bar)
                                <div class="flex items-end justify-center">
                                    <div class="w-4/5 max-w-10 rounded-t-md bg-ems-forest transition-colors hover:bg-ems-ink motion-reduce:transition-none"
                                         style="height: {{ $bar['height'] }}%"
                                         title="{{ $bar['month_label'] }}: Rp {{ number_format($bar['amount'], 0, ',', '.') }}"></div>
                                </div>
                            @endforeach
                        </div>
                        <div aria-hidden="true" class="absolute inset-x-0 bottom-0 grid h-9 grid-cols-6 gap-1 sm:gap-3">
                            @foreach ($salesChart as $bar)
                                <div class="text-center leading-tight">
                                    <span class="block text-[10px] font-semibold text-slate-700 sm:text-xs">{{ $bar['month'] }}</span>
                                    <span class="block text-[9px] text-slate-500">{{ $bar['year'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="sr-only">
                    <table>
                        <caption>Rincian nilai penjualan enam bulan terakhir</caption>
                        <thead>
                            <tr>
                                <th scope="col">Bulan</th>
                                <th scope="col">Nilai penjualan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($salesChart as $bar)
                                <tr>
                                    <th scope="row">{{ ucfirst($bar['month_label']) }}</th>
                                    <td>Rp {{ number_format($bar['amount'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="mt-6 flex min-h-40 items-center justify-center rounded-xl bg-ems-paper px-5 py-8 text-center">
                    <p class="text-sm font-medium text-slate-600">Belum ada transaksi penjualan selama enam bulan terakhir.</p>
                </div>
            @endif
        </section>

        <section aria-labelledby="stock-status-title" class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 id="stock-status-title" class="text-base font-semibold text-slate-900">Perhatian stok</h2>
                    <p class="mt-1 text-sm text-slate-600">Barang yang perlu ditinjau.</p>
                </div>
                <a href="{{ route('products.index') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-ems-ink underline-offset-2 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">Kelola stok</a>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3">
                <div class="rounded-lg bg-rose-50 p-3">
                    <p class="text-xs font-medium text-rose-800">Stok habis</p>
                    <p class="mt-1 text-2xl font-bold text-rose-900">{{ $outOfStockCount }}</p>
                </div>
                <div class="rounded-lg bg-amber-50 p-3">
                    <p class="text-xs font-medium text-amber-900">Stok menipis</p>
                    <p class="mt-1 text-2xl font-bold text-amber-950">{{ $lowStockCount }}</p>
                </div>
            </div>

            <ul class="mt-4 divide-y divide-slate-100">
                @forelse ($lowStockProducts as $product)
                    <li class="flex items-center justify-between gap-3 py-3">
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-semibold text-slate-800">{{ $product->name }}</span>
                            <span class="block truncate text-xs text-slate-500">{{ $product->category->name ?? 'Tanpa kategori' }}</span>
                        </span>
                        <span class="shrink-0 rounded-md bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-950">{{ $product->stock }} {{ $product->unit }}</span>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-slate-600">Tidak ada barang dengan stok menipis.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.4fr)_minmax(18rem,0.9fr)]">
        <section aria-labelledby="recent-sales-title" class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
            <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="recent-sales-title" class="text-base font-semibold text-slate-900">Transaksi terbaru</h2>
                    <p class="mt-1 text-sm text-slate-600">Lima penjualan terakhir yang tercatat.</p>
                </div>
                <a href="{{ route('sales.index') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-ems-ink underline-offset-2 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-orange">Semua penjualan</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[34rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs font-semibold text-slate-600">
                            <th scope="col" class="pb-3 pr-3">Nomor faktur</th>
                            <th scope="col" class="pb-3 pr-3">Pelanggan</th>
                            <th scope="col" class="pb-3 pr-3">Metode</th>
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
                                <td class="py-3 pr-3 text-slate-700">{{ ucfirst($sale->payment_method) }}</td>
                                <td class="py-3 text-right font-semibold text-slate-900">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-sm text-slate-600">Belum ada transaksi penjualan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-labelledby="top-products-title" class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
            <div>
                <h2 id="top-products-title" class="text-base font-semibold text-slate-900">Produk terlaris</h2>
                <p class="mt-1 text-sm text-slate-600">Diurutkan dari jumlah unit terjual.</p>
            </div>

            <ol class="mt-4 divide-y divide-slate-100">
                @forelse ($topProducts as $top)
                    <li class="flex items-center justify-between gap-3 py-3">
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-semibold text-slate-800">{{ $top->product->name ?? 'Produk dihapus' }}</span>
                            <span class="block text-xs text-slate-500">{{ $top->product->code ?? '-' }}</span>
                        </span>
                        <span class="shrink-0 text-right">
                            <span class="block text-sm font-semibold text-ems-forest">{{ $top->total_sold }} {{ $top->product->unit ?? 'unit' }}</span>
                            <span class="block text-xs text-slate-500">Rp {{ number_format($top->total_revenue, 0, ',', '.') }}</span>
                        </span>
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-slate-600">Belum ada data produk terlaris.</li>
                @endforelse
            </ol>
        </section>
    </div>
</div>
@endsection
