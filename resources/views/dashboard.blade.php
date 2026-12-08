@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Ikhtisar Usaha')
@section('page-subtitle', 'Pantau penjualan, persediaan, dan aktivitas operasional.')

@section('content')
<div class="space-y-5">
    <section class="relative isolate overflow-hidden rounded-2xl bg-gradient-to-br from-ems-ink via-ems-forest to-blue-700 px-5 py-5 text-white sm:px-7 sm:py-6"
             style="background-image: linear-gradient(90deg, rgba(8, 47, 104, .98) 0%, rgba(7, 84, 184, .9) 52%, rgba(6, 58, 131, .6) 100%), url('{{ asset('images/login-warehouse-background.png') }}'); background-position: center right; background-size: cover;">
        <div class="relative z-10 flex flex-col justify-between gap-5 lg:min-h-36 lg:flex-row lg:items-end">
            <div class="max-w-3xl">
                <p class="inline-flex min-h-8 items-center rounded-full bg-ems-accent px-3 text-xs font-semibold text-ems-ink">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
                <h2 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">Selamat datang, {{ auth()->user()->name }}</h2>
                <p class="mt-2 text-sm leading-6 text-blue-50 sm:text-base">Kelola bisnis Anda dengan lebih mudah dan efisien.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('sales.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-ems-accent px-4 text-sm font-bold text-ems-ink transition-colors hover:bg-orange-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white motion-reduce:transition-none">
                    <x-action-icon name="add" class="mr-2" />
                    Buat kasir
                </a>
                <a href="{{ route('reports.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-white/60 bg-white px-4 text-sm font-semibold text-ems-ink transition-colors hover:bg-blue-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white motion-reduce:transition-none">
                    Lihat laporan
                </a>
            </div>
        </div>
    </section>

    @include('components.admin-assistant', ['assistantConfigured' => $assistantConfigured])

    <section aria-label="Ringkasan usaha" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <x-dashboard-stat-card
            label="Penjualan hari ini"
            :value="'Rp '.number_format($todaySalesAmount, 0, ',', '.')"
            :detail="$todaySalesCount.' transaksi tercatat'"
            icon="cart"
            tone="blue" />
        <x-dashboard-stat-card
            label="Penjualan bulan ini"
            :value="'Rp '.number_format($monthSalesAmount, 0, ',', '.')"
            :detail="now()->locale('id')->translatedFormat('F Y')"
            icon="chart"
            tone="soft-blue" />
        <x-dashboard-stat-card
            label="Pembelian bulan ini"
            :value="'Rp '.number_format($monthPurchasesAmount, 0, ',', '.')"
            detail="Tidak termasuk pesanan batal"
            icon="receipt"
            tone="orange" />
        <x-dashboard-stat-card
            label="Barang terdaftar"
            :value="number_format($totalProducts, 0, ',', '.')"
            :detail="number_format($totalCategories, 0, ',', '.').' kategori'"
            icon="box"
            tone="soft-blue" />
    </section>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.65fr)_minmax(18rem,0.9fr)]">
        <section aria-labelledby="monthly-sales-chart-title" class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="monthly-sales-chart-title" class="text-base font-semibold text-ems-ink">Tren penjualan</h2>
                    <p class="mt-1 text-sm text-slate-600">Nilai transaksi per bulan, enam bulan terakhir.</p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-medium text-slate-500">Total periode</p>
                    <p class="mt-1 text-lg font-bold text-ems-forest">Rp {{ number_format($salesChartTotal, 0, ',', '.') }}</p>
                </div>
            </div>

            @if ($salesChartHasData)
                <div class="mt-6 grid grid-cols-[3.5rem_minmax(0,1fr)] items-stretch gap-3 sm:grid-cols-[4.5rem_minmax(0,1fr)] sm:gap-4">
                    <div aria-hidden="true" class="flex h-52 flex-col justify-between pb-9 text-right text-[10px] text-slate-600 sm:text-xs">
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
                                    <div class="w-4/5 max-w-10 rounded-t-md {{ $loop->last ? 'bg-ems-accent' : 'bg-blue-600' }} transition-colors hover:bg-blue-800 motion-reduce:transition-none"
                                         style="height: {{ $bar['height'] }}%"
                                         title="{{ $bar['month_label'] }}: Rp {{ number_format($bar['amount'], 0, ',', '.') }}"></div>
                                </div>
                            @endforeach
                        </div>
                        <div aria-hidden="true" class="absolute inset-x-0 bottom-0 grid h-9 grid-cols-6 gap-1 sm:gap-3">
                            @foreach ($salesChart as $bar)
                                <div class="text-center leading-tight">
                                    <span class="block text-[10px] font-semibold text-slate-700 sm:text-xs">{{ $bar['month'] }}</span>
                                    <span class="block text-[9px] text-slate-600">{{ $bar['year'] }}</span>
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
                    <p class="text-sm font-medium text-slate-700">Belum ada transaksi penjualan selama enam bulan terakhir.</p>
                </div>
            @endif
        </section>

        <section aria-labelledby="stock-status-title" class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4 sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 id="stock-status-title" class="text-base font-semibold text-ems-ink">Performa stok</h2>
                    <p class="mt-1 text-sm text-slate-600">Barang yang perlu diperhatikan.</p>
                </div>
                <a href="{{ route('products.index') }}" class="inline-flex min-h-11 shrink-0 items-center rounded-md px-2 text-sm font-semibold text-blue-700 underline-offset-2 hover:text-blue-900 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Lihat detail</a>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3">
                <div class="rounded-xl border border-rose-100 bg-rose-50 p-3">
                    <p class="text-xs font-semibold text-rose-800">Stok habis</p>
                    <p class="mt-1 text-2xl font-bold text-rose-900">{{ number_format($outOfStockCount, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl border border-amber-100 bg-amber-50 p-3">
                    <p class="text-xs font-semibold text-amber-900">Stok menipis</p>
                    <p class="mt-1 text-2xl font-bold text-amber-950">{{ number_format($lowStockCount, 0, ',', '.') }}</p>
                </div>
            </div>

            <ul class="mt-4 divide-y divide-slate-100">
                @forelse ($lowStockProducts as $product)
                    <li class="flex items-center justify-between gap-3 py-3">
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-semibold text-slate-800">{{ $product->name }}</span>
                            <span class="block truncate text-xs text-slate-600">{{ $product->category->name ?? 'Tanpa kategori' }}</span>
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
        <section aria-labelledby="recent-sales-title" class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4 sm:p-6">
            <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="recent-sales-title" class="text-base font-semibold text-ems-ink">Transaksi terbaru</h2>
                    <p class="mt-1 text-sm text-slate-600">Lima penjualan terakhir yang tercatat.</p>
                </div>
                <a href="{{ route('sales.index') }}" class="inline-flex min-h-11 items-center rounded-md px-2 text-sm font-semibold text-blue-700 underline-offset-2 hover:text-blue-900 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Semua penjualan</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[42rem] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600">
                            <th scope="col" class="px-3 py-3">No. transaksi</th>
                            <th scope="col" class="px-3 py-3">Tanggal</th>
                            <th scope="col" class="px-3 py-3">Pelanggan</th>
                            <th scope="col" class="px-3 py-3">Metode</th>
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
                                <td class="px-3 py-3 text-slate-700">{{ ucfirst($sale->payment_method) }}</td>
                                <td class="whitespace-nowrap px-3 py-3 text-right font-semibold text-slate-900">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-8 text-center text-sm text-slate-600">Belum ada transaksi penjualan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-labelledby="top-products-title" class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4 sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 id="top-products-title" class="text-base font-semibold text-ems-ink">Produk terlaris</h2>
                    <p class="mt-1 text-sm text-slate-600">Peringkat berdasarkan unit terjual.</p>
                </div>
                <a href="{{ route('reports.index') }}" class="inline-flex min-h-11 shrink-0 items-center rounded-md px-2 text-sm font-semibold text-blue-700 underline-offset-2 hover:text-blue-900 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Lihat semua</a>
            </div>

            @php($topProductMaxUnits = max((float) $topProducts->max('total_sold'), 1))
            <ol class="mt-3 divide-y divide-slate-100">
                @forelse ($topProducts as $top)
                    @php($topProductShare = min(100, max(0, ((float) $top->total_sold / $topProductMaxUnits) * 100)))
                    <li class="py-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="flex min-w-0 items-center gap-2">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-800">{{ $loop->iteration }}</span>
                                <span class="truncate text-sm font-semibold text-slate-800">{{ $top->product->name ?? 'Produk dihapus' }}</span>
                            </span>
                            <span class="shrink-0 text-right text-xs font-semibold text-slate-700">{{ $top->total_sold }} {{ $top->product->unit ?? 'unit' }}</span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100"
                             role="progressbar"
                             aria-label="Unit terjual untuk {{ $top->product->name ?? 'Produk dihapus' }}"
                             aria-valuemin="0"
                             aria-valuemax="{{ (int) $topProductMaxUnits }}"
                             aria-valuenow="{{ (int) $top->total_sold }}">
                            <div class="h-full rounded-full bg-blue-600" style="width: {{ number_format($topProductShare, 2, '.', '') }}%"></div>
                        </div>
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-slate-600">Belum ada data produk terlaris.</li>
                @endforelse
            </ol>
        </section>
    </div>
</div>
@endsection
