<section aria-labelledby="admin-assistant-title" class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div class="min-w-0">
            <div class="flex items-center gap-2">
                <h2 id="admin-assistant-title" class="text-base font-semibold text-ems-ink">Asisten pengelolaan AI</h2>
                <span class="inline-flex min-h-6 items-center rounded-md bg-ems-sage px-2.5 text-xs font-semibold text-ems-forest">Analisis &amp; Aksi Terkonfirmasi</span>
            </div>
            <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">
                @if ($assistantConfigured)
                    Tanya ringkasan penjualan, cek stok, pantau PO pembelian, atau kelola data EMS Dagang langsung dari panel Asisten AI di pojok kanan bawah.
                @else
                    Asisten belum aktif. Admin perlu mengatur <code class="rounded bg-amber-100 px-1 py-0.5 font-semibold text-amber-950">GEMINI_API_KEY</code> di file <code class="rounded bg-amber-100 px-1 py-0.5 font-semibold text-amber-950">.env</code> atau Environment Variables.
                @endif
            </p>
        </div>
        @if ($assistantConfigured)
            <button type="button"
                    data-assistant-open-drawer
                    class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-lg bg-ems-forest px-4 text-sm font-semibold text-white transition-colors hover:bg-ems-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 motion-reduce:transition-none">
                Buka Asisten AI
            </button>
        @endif
    </div>
</section>
