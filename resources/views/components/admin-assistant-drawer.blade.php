@php
    $assistantConfigured = filled(config('services.gemini.api_key'));
@endphp

<div data-assistant-drawer-root
     data-history-url="{{ route('admin.assistant.history') }}"
     data-store-url="{{ route('admin.assistant.store') }}"
     data-confirm-url="{{ route('admin.assistant.confirm') }}"
     data-reset-url="{{ route('admin.assistant.reset') }}"
     data-configured="{{ $assistantConfigured ? '1' : '0' }}"
     class="no-print fixed bottom-5 right-5 z-40">
    <button type="button"
            data-assistant-toggle
            aria-expanded="false"
            aria-controls="admin-assistant-panel"
            class="inline-flex min-h-12 items-center gap-2.5 rounded-full bg-ems-ink px-4 py-2.5 text-sm font-semibold text-white shadow-lg ring-2 ring-ems-accent/80 transition hover:bg-ems-forest focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ems-accent motion-reduce:transition-none">
        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-ems-accent text-ems-ink">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-5l-5 4v-4Z"/>
            </svg>
        </span>
        <span>Asisten AI</span>
    </button>

    <section id="admin-assistant-panel"
             data-assistant-panel
             hidden
             aria-label="Panel Asisten AI Manajemen EMS Dagang"
             class="fixed bottom-20 right-4 z-50 flex h-[34rem] max-h-[80vh] w-[calc(100vw-2rem)] flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl sm:right-5 sm:w-[27rem]">
        <header class="flex items-center justify-between gap-2 bg-ems-ink px-4 py-3 text-white">
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <h2 class="truncate text-sm font-bold">Asisten AI Manajemen</h2>
                    <span class="rounded-full bg-ems-accent px-2 py-0.5 text-[10px] font-bold text-ems-ink">Gemini</span>
                </div>
                <p class="mt-0.5 truncate text-[11px] text-blue-100">Analisis &amp; kelola seluruh modul EMS Dagang</p>
            </div>
            <div class="flex items-center gap-1">
                <button type="button"
                        data-assistant-reset
                        title="Mulai percakapan baru"
                        class="inline-flex min-h-9 items-center rounded-lg px-2.5 text-xs font-semibold text-blue-100 hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-ems-accent">
                    Reset
                </button>
                <button type="button"
                        data-assistant-close
                        aria-label="Tutup panel asisten"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-blue-100 hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-ems-accent">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>
        </header>

        <div data-assistant-messages
             aria-live="polite"
             class="flex-1 space-y-3 overflow-y-auto bg-ems-paper p-4 text-sm">
            @if (! $assistantConfigured)
                <div role="alert" class="rounded-xl border border-amber-300 bg-amber-50 p-3.5 text-xs leading-5 text-amber-950">
                    Asisten AI belum aktif. Tambahkan <code class="rounded bg-amber-100 px-1 py-0.5 font-semibold">GEMINI_API_KEY</code> di file <code class="rounded bg-amber-100 px-1 py-0.5 font-semibold">.env</code> atau Environment Variables, lalu muat ulang.
                </div>
            @else
                <div data-assistant-welcome class="rounded-xl border border-slate-200 bg-white p-3.5 text-xs leading-5 text-slate-600">
                    <p class="font-semibold text-ems-ink">Halo, {{ auth()->user()->name }}!</p>
                    <p class="mt-1">Saya dapat membantu mengecek stok, penjualan, PO pembelian, pelanggan, pemasok, hingga menyiapkan perubahan data dengan konfirmasi Anda.</p>
                </div>
            @endif
        </div>

        @if ($assistantConfigured)
            <div class="border-t border-slate-200 bg-white px-3 pt-2.5 pb-3">
                <div class="mb-2 flex gap-1.5 overflow-x-auto pb-1">
                    <button type="button" data-drawer-suggestion="Cek barang yang stoknya menipis atau habis."
                            class="shrink-0 rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-700 hover:border-blue-400 hover:bg-blue-50 hover:text-ems-forest">
                        Stok menipis
                    </button>
                    <button type="button" data-drawer-suggestion="Ringkas penjualan hari ini dan bulan ini."
                            class="shrink-0 rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-700 hover:border-blue-400 hover:bg-blue-50 hover:text-ems-forest">
                        Ringkas omzet
                    </button>
                    <button type="button" data-drawer-suggestion="Tampilkan daftar PO yang masih pending."
                            class="shrink-0 rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-700 hover:border-blue-400 hover:bg-blue-50 hover:text-ems-forest">
                        PO pending
                    </button>
                    <button type="button" data-drawer-suggestion="Apa 5 produk terlaris saat ini?"
                            class="shrink-0 rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-700 hover:border-blue-400 hover:bg-blue-50 hover:text-ems-forest">
                        Produk terlaris
                    </button>
                </div>

                <form data-assistant-drawer-form data-ajax-form class="flex items-end gap-2">
                    @csrf
                    <label for="admin-assistant-drawer-input" class="sr-only">Pesan untuk Asisten AI</label>
                    <textarea id="admin-assistant-drawer-input"
                              data-drawer-input
                              rows="2"
                              maxlength="1200"
                              required
                              placeholder="Tanya data atau minta kelola EMS Dagang..."
                              class="block w-full resize-none rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs leading-5 text-slate-800 placeholder:text-slate-400 focus:border-ems-forest focus:outline-none focus:ring-2 focus:ring-blue-600/20"></textarea>
                    <button type="submit"
                            data-drawer-submit
                            class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-lg bg-ems-forest px-3.5 text-xs font-semibold text-white transition hover:bg-ems-ink disabled:cursor-not-allowed disabled:bg-slate-400">
                        Kirim
                    </button>
                </form>
            </div>
        @endif
    </section>
</div>
