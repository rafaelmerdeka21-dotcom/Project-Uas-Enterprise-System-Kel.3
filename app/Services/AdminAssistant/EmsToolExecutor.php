<?php

namespace App\Services\AdminAssistant;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EmsToolExecutor
{
    public const WRITE_TOOLS = [
        'create_product',
        'update_product',
        'create_category',
        'create_supplier',
        'create_customer',
        'create_purchase',
        'update_purchase_status',
        'adjust_stock',
    ];

    /**
     * Gemini functionDeclarations schema for all EMS Dagang modules.
     *
     * @return array<int, array<string, mixed>>
     */
    public function functionDeclarations(): array
    {
        return [
            [
                'name' => 'get_business_overview',
                'description' => 'Ambil ringkasan eksekutif EMS Dagang: penjualan hari ini & bulan ini, pembelian bulan ini, PO pending, inventaris, serta jumlah kategori, pemasok, pelanggan, dan pengguna.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => (object) [],
                ],
            ],
            [
                'name' => 'search_products',
                'description' => 'Cari atau filter daftar barang/produk di EMS Dagang.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'search' => ['type' => 'STRING', 'description' => 'Kata kunci nama atau kode SKU barang.'],
                        'stock_status' => ['type' => 'STRING', 'description' => 'Filter stok: all, low (menipis), atau out (habis).'],
                        'category_id' => ['type' => 'INTEGER', 'description' => 'Filter berdasarkan ID kategori.'],
                        'limit' => ['type' => 'INTEGER', 'description' => 'Maksimal jumlah data (default 15, maks 30).'],
                    ],
                ],
            ],
            [
                'name' => 'list_categories',
                'description' => 'Daftar semua kategori barang beserta jumlah produk di setiap kategori.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => (object) [],
                ],
            ],
            [
                'name' => 'list_suppliers',
                'description' => 'Cari atau lihat daftar pemasok (supplier).',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'search' => ['type' => 'STRING', 'description' => 'Kata kunci nama atau kode pemasok.'],
                    ],
                ],
            ],
            [
                'name' => 'list_customers',
                'description' => 'Cari atau lihat daftar pelanggan.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'search' => ['type' => 'STRING', 'description' => 'Kata kunci nama atau kode pelanggan.'],
                    ],
                ],
            ],
            [
                'name' => 'list_purchases',
                'description' => 'Lihat daftar transaksi pembelian (Purchase Order / PO) beserta status dan itemnya.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'status' => ['type' => 'STRING', 'description' => 'Filter status: pending, received, atau canceled.'],
                        'search' => ['type' => 'STRING', 'description' => 'Cari nomor faktur PO atau nama pemasok.'],
                        'limit' => ['type' => 'INTEGER', 'description' => 'Maksimal jumlah data (default 10, maks 25).'],
                    ],
                ],
            ],
            [
                'name' => 'list_sales',
                'description' => 'Lihat daftar transaksi penjualan terbaru dan produk terlaris.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'search' => ['type' => 'STRING', 'description' => 'Cari nomor invoice penjualan.'],
                        'payment_method' => ['type' => 'STRING', 'description' => 'Filter metode bayar: cash, transfer, atau qris.'],
                        'start_date' => ['type' => 'STRING', 'description' => 'Tanggal mulai (YYYY-MM-DD).'],
                        'end_date' => ['type' => 'STRING', 'description' => 'Tanggal akhir (YYYY-MM-DD).'],
                        'limit' => ['type' => 'INTEGER', 'description' => 'Maksimal jumlah data (default 10, maks 25).'],
                    ],
                ],
            ],
            [
                'name' => 'list_stock_movements',
                'description' => 'Lihat riwayat mutasi stok dan opname fisik.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'product_id' => ['type' => 'INTEGER', 'description' => 'Filter berdasarkan ID barang.'],
                        'type' => ['type' => 'STRING', 'description' => 'Filter tipe mutasi: in, out, atau adjustment.'],
                        'limit' => ['type' => 'INTEGER', 'description' => 'Maksimal jumlah data (default 15, maks 30).'],
                    ],
                ],
            ],
            [
                'name' => 'list_users',
                'description' => 'Lihat daftar pengguna EMS Dagang (admin dan staf) beserta status aktifnya.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => (object) [],
                ],
            ],
            [
                'name' => 'create_product',
                'description' => 'Ajukan pembuatan barang baru. Memerlukan konfirmasi admin sebelum disimpan.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'code' => ['type' => 'STRING', 'description' => 'Kode SKU unik barang (maks 50 karakter).'],
                        'name' => ['type' => 'STRING', 'description' => 'Nama barang.'],
                        'category_id' => ['type' => 'INTEGER', 'description' => 'ID kategori (opsional).'],
                        'purchase_price' => ['type' => 'NUMBER', 'description' => 'Harga beli (Rupiah).'],
                        'selling_price' => ['type' => 'NUMBER', 'description' => 'Harga jual (Rupiah).'],
                        'stock' => ['type' => 'INTEGER', 'description' => 'Stok awal (default 0).'],
                        'min_stock' => ['type' => 'INTEGER', 'description' => 'Batas stok minimum.'],
                        'unit' => ['type' => 'STRING', 'description' => 'Satuan barang (mis. pcs, kg, dus).'],
                        'description' => ['type' => 'STRING', 'description' => 'Deskripsi singkat (opsional).'],
                    ],
                    'required' => ['code', 'name', 'purchase_price', 'selling_price', 'min_stock', 'unit'],
                ],
            ],
            [
                'name' => 'update_product',
                'description' => 'Ajukan pembaruan data barang (kecuali stok langsung). Memerlukan konfirmasi admin.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'product_id' => ['type' => 'INTEGER', 'description' => 'ID barang yang akan diubah.'],
                        'name' => ['type' => 'STRING', 'description' => 'Nama barang baru (opsional).'],
                        'category_id' => ['type' => 'INTEGER', 'description' => 'ID kategori baru (opsional).'],
                        'purchase_price' => ['type' => 'NUMBER', 'description' => 'Harga beli baru (opsional).'],
                        'selling_price' => ['type' => 'NUMBER', 'description' => 'Harga jual baru (opsional).'],
                        'min_stock' => ['type' => 'INTEGER', 'description' => 'Batas stok minimum baru (opsional).'],
                        'unit' => ['type' => 'STRING', 'description' => 'Satuan baru (opsional).'],
                        'description' => ['type' => 'STRING', 'description' => 'Deskripsi baru (opsional).'],
                    ],
                    'required' => ['product_id'],
                ],
            ],
            [
                'name' => 'create_category',
                'description' => 'Ajukan pembuatan kategori barang baru. Memerlukan konfirmasi admin.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'code' => ['type' => 'STRING', 'description' => 'Kode unik kategori (maks 50 karakter).'],
                        'name' => ['type' => 'STRING', 'description' => 'Nama kategori.'],
                        'description' => ['type' => 'STRING', 'description' => 'Deskripsi kategori (opsional).'],
                    ],
                    'required' => ['code', 'name'],
                ],
            ],
            [
                'name' => 'create_supplier',
                'description' => 'Ajukan penambahan pemasok baru. Memerlukan konfirmasi admin.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'code' => ['type' => 'STRING', 'description' => 'Kode unik pemasok.'],
                        'name' => ['type' => 'STRING', 'description' => 'Nama pemasok.'],
                        'phone' => ['type' => 'STRING', 'description' => 'Nomor telepon (opsional).'],
                        'email' => ['type' => 'STRING', 'description' => 'Email (opsional).'],
                        'address' => ['type' => 'STRING', 'description' => 'Alamat (opsional).'],
                    ],
                    'required' => ['code', 'name'],
                ],
            ],
            [
                'name' => 'create_customer',
                'description' => 'Ajukan penambahan pelanggan baru. Memerlukan konfirmasi admin.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'code' => ['type' => 'STRING', 'description' => 'Kode unik pelanggan.'],
                        'name' => ['type' => 'STRING', 'description' => 'Nama pelanggan.'],
                        'phone' => ['type' => 'STRING', 'description' => 'Nomor telepon (opsional).'],
                        'email' => ['type' => 'STRING', 'description' => 'Email (opsional).'],
                        'address' => ['type' => 'STRING', 'description' => 'Alamat (opsional).'],
                    ],
                    'required' => ['code', 'name'],
                ],
            ],
            [
                'name' => 'create_purchase',
                'description' => 'Ajukan pembuatan Purchase Order (PO) pembelian ke pemasok. Memerlukan konfirmasi admin.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'supplier_id' => ['type' => 'INTEGER', 'description' => 'ID pemasok.'],
                        'purchase_date' => ['type' => 'STRING', 'description' => 'Tanggal pembelian (YYYY-MM-DD).'],
                        'status' => ['type' => 'STRING', 'description' => 'Status PO: pending atau received.'],
                        'notes' => ['type' => 'STRING', 'description' => 'Catatan PO (opsional).'],
                        'items' => [
                            'type' => 'ARRAY',
                            'description' => 'Daftar barang yang dibeli.',
                            'items' => [
                                'type' => 'OBJECT',
                                'properties' => [
                                    'product_id' => ['type' => 'INTEGER', 'description' => 'ID barang.'],
                                    'quantity' => ['type' => 'INTEGER', 'description' => 'Jumlah barang (>= 1).'],
                                    'unit_price' => ['type' => 'NUMBER', 'description' => 'Harga beli satuan.'],
                                ],
                                'required' => ['product_id', 'quantity', 'unit_price'],
                            ],
                        ],
                    ],
                    'required' => ['supplier_id', 'purchase_date', 'status', 'items'],
                ],
            ],
            [
                'name' => 'update_purchase_status',
                'description' => 'Ajukan perubahan status Purchase Order (PO), misalnya dari pending ke received atau canceled. Memerlukan konfirmasi admin.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'purchase_id' => ['type' => 'INTEGER', 'description' => 'ID transaksi pembelian (PO).'],
                        'status' => ['type' => 'STRING', 'description' => 'Status baru: pending, received, atau canceled.'],
                    ],
                    'required' => ['purchase_id', 'status'],
                ],
            ],
            [
                'name' => 'adjust_stock',
                'description' => 'Ajukan penyesuaian stok fisik (stock opname) suatu barang beserta alasan audit. Memerlukan konfirmasi admin.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'product_id' => ['type' => 'INTEGER', 'description' => 'ID barang.'],
                        'physical_stock' => ['type' => 'INTEGER', 'description' => 'Jumlah stok fisik aktual (>= 0).'],
                        'reason' => ['type' => 'STRING', 'description' => 'Alasan audit penyesuaian stok.'],
                    ],
                    'required' => ['product_id', 'physical_stock', 'reason'],
                ],
            ],
        ];
    }

    public function isWriteTool(string $toolName): bool
    {
        return in_array($toolName, self::WRITE_TOOLS, true);
    }

    /**
     * Execute a read-only tool and return structured array output for Gemini.
     *
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    public function executeReadTool(string $toolName, array $args): array
    {
        return match ($toolName) {
            'get_business_overview' => $this->getBusinessOverview(),
            'search_products' => $this->searchProducts($args),
            'list_categories' => $this->listCategories(),
            'list_suppliers' => $this->listSuppliers($args),
            'list_customers' => $this->listCustomers($args),
            'list_purchases' => $this->listPurchases($args),
            'list_sales' => $this->listSales($args),
            'list_stock_movements' => $this->listStockMovements($args),
            'list_users' => $this->listUsers(),
            default => ['error' => "Tool '{$toolName}' tidak dikenali."],
        };
    }

    /**
     * Validate a write tool request and build a human-readable confirmation card.
     *
     * @param  array<string, mixed>  $args
     * @return array{valid: bool, error?: string, title?: string, summary?: string, details?: array<int, string>, payload?: array<string, mixed>}
     */
    public function prepareWriteAction(string $toolName, array $args): array
    {
        try {
            return match ($toolName) {
                'create_product' => $this->prepareCreateProduct($args),
                'update_product' => $this->prepareUpdateProduct($args),
                'create_category' => $this->prepareCreateCategory($args),
                'create_supplier' => $this->prepareCreateSupplier($args),
                'create_customer' => $this->prepareCreateCustomer($args),
                'create_purchase' => $this->prepareCreatePurchase($args),
                'update_purchase_status' => $this->prepareUpdatePurchaseStatus($args),
                'adjust_stock' => $this->prepareAdjustStock($args),
                default => ['valid' => false, 'error' => "Aksi '{$toolName}' tidak didukung."],
            };
        } catch (ValidationException $exception) {
            return [
                'valid' => false,
                'error' => implode(' ', $exception->validator->errors()->all()),
            ];
        }
    }

    /**
     * Execute a previously validated & admin-confirmed write action inside DB::transaction.
     *
     * @param  array<string, mixed>  $payload
     * @return array{ok: bool, message: string}
     */
    public function executeConfirmedAction(string $toolName, array $payload, int $userId): array
    {
        return match ($toolName) {
            'create_product' => $this->executeCreateProduct($payload, $userId),
            'update_product' => $this->executeUpdateProduct($payload),
            'create_category' => $this->executeCreateCategory($payload),
            'create_supplier' => $this->executeCreateSupplier($payload),
            'create_customer' => $this->executeCreateCustomer($payload),
            'create_purchase' => $this->executeCreatePurchase($payload, $userId),
            'update_purchase_status' => $this->executeUpdatePurchaseStatus($payload, $userId),
            'adjust_stock' => $this->executeAdjustStock($payload, $userId),
            default => ['ok' => false, 'message' => 'Aksi tidak dikenali.'],
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function getBusinessOverview(): array
    {
        $now = now();
        $todaySales = Sale::query()->whereDate('sale_date', $now->toDateString());
        $monthSales = Sale::query()->whereBetween('sale_date', [
            $now->copy()->startOfMonth()->startOfDay(),
            $now->copy()->endOfMonth()->endOfDay(),
        ]);
        $monthPurchases = Purchase::query()
            ->whereBetween('purchase_date', [
                $now->copy()->startOfMonth()->toDateString(),
                $now->copy()->endOfMonth()->toDateString(),
            ])
            ->where('status', '!=', 'canceled');

        return [
            'tanggal' => $now->toDateString(),
            'penjualan_hari_ini' => [
                'omzet_rupiah' => (float) (clone $todaySales)->sum('total_amount'),
                'jumlah_transaksi' => $todaySales->count(),
            ],
            'penjualan_bulan_ini' => [
                'omzet_rupiah' => (float) (clone $monthSales)->sum('total_amount'),
                'jumlah_transaksi' => $monthSales->count(),
            ],
            'pembelian_bulan_ini' => [
                'total_rupiah' => (float) $monthPurchases->sum('total_amount'),
                'po_pending' => Purchase::where('status', 'pending')->count(),
            ],
            'inventaris' => [
                'jumlah_produk' => Product::count(),
                'stok_habis' => Product::where('stock', '<=', 0)->count(),
                'stok_menipis' => Product::whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0)->count(),
            ],
            'master_data' => [
                'kategori' => Category::count(),
                'pemasok' => Supplier::count(),
                'pelanggan' => Customer::count(),
                'pengguna_aktif' => User::where('status', 'active')->count(),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function searchProducts(array $args): array
    {
        $search = isset($args['search']) ? trim((string) $args['search']) : '';
        $stockStatus = (string) ($args['stock_status'] ?? 'all');
        $categoryId = isset($args['category_id']) ? (int) $args['category_id'] : null;
        $limit = max(1, min(30, (int) ($args['limit'] ?? 15)));

        $products = Product::query()
            ->with('category:id,name')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($stockStatus === 'out', fn ($query) => $query->where('stock', '<=', 0))
            ->when($stockStatus === 'low', fn ($query) => $query->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0))
            ->orderBy('stock')
            ->limit($limit)
            ->get()
            ->map(static fn (Product $product): array => [
                'id' => $product->id,
                'kode' => $product->code,
                'nama' => $product->name,
                'kategori' => $product->category?->name,
                'harga_beli' => (float) $product->purchase_price,
                'harga_jual' => (float) $product->selling_price,
                'stok' => $product->stock,
                'batas_minimum' => $product->min_stock,
                'satuan' => $product->unit,
            ])
            ->all();

        return ['products' => $products, 'count' => count($products)];
    }

    /**
     * @return array<string, mixed>
     */
    private function listCategories(): array
    {
        $categories = Category::query()
            ->withCount('products')
            ->orderBy('name')
            ->get()
            ->map(static fn (Category $category): array => [
                'id' => $category->id,
                'kode' => $category->code,
                'nama' => $category->name,
                'jumlah_produk' => $category->products_count,
            ])
            ->all();

        return ['categories' => $categories];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function listSuppliers(array $args): array
    {
        $search = isset($args['search']) ? trim((string) $args['search']) : '';

        $suppliers = Supplier::query()
            ->withCount('purchases')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->limit(25)
            ->get()
            ->map(static fn (Supplier $supplier): array => [
                'id' => $supplier->id,
                'kode' => $supplier->code,
                'nama' => $supplier->name,
                'telepon' => $supplier->phone,
                'email' => $supplier->email,
                'jumlah_po' => $supplier->purchases_count,
            ])
            ->all();

        return ['suppliers' => $suppliers];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function listCustomers(array $args): array
    {
        $search = isset($args['search']) ? trim((string) $args['search']) : '';

        $customers = Customer::query()
            ->withCount('sales')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->limit(25)
            ->get()
            ->map(static fn (Customer $customer): array => [
                'id' => $customer->id,
                'kode' => $customer->code,
                'nama' => $customer->name,
                'telepon' => $customer->phone,
                'jumlah_transaksi' => $customer->sales_count,
            ])
            ->all();

        return ['customers' => $customers];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function listPurchases(array $args): array
    {
        $status = isset($args['status']) ? trim((string) $args['status']) : '';
        $search = isset($args['search']) ? trim((string) $args['search']) : '';
        $limit = max(1, min(25, (int) ($args['limit'] ?? 10)));

        $purchases = Purchase::query()
            ->with(['supplier:id,name', 'details.product:id,name,unit'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('supplier', fn ($sub) => $sub->where('name', 'like', "%{$search}%"));
            })
            ->latest('purchase_date')
            ->latest('id')
            ->limit($limit)
            ->get()
            ->map(static fn (Purchase $purchase): array => [
                'id' => $purchase->id,
                'nomor_po' => $purchase->invoice_number,
                'pemasok' => $purchase->supplier?->name,
                'tanggal' => $purchase->purchase_date?->toDateString(),
                'status' => $purchase->status,
                'total_rupiah' => (float) $purchase->total_amount,
                'items' => $purchase->details->map(static fn (PurchaseDetail $detail): array => [
                    'produk' => $detail->product?->name,
                    'jumlah' => $detail->quantity,
                    'harga_satuan' => (float) $detail->unit_price,
                ])->all(),
            ])
            ->all();

        return ['purchases' => $purchases];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function listSales(array $args): array
    {
        $search = isset($args['search']) ? trim((string) $args['search']) : '';
        $paymentMethod = isset($args['payment_method']) ? trim((string) $args['payment_method']) : '';
        $startDate = isset($args['start_date']) ? trim((string) $args['start_date']) : '';
        $endDate = isset($args['end_date']) ? trim((string) $args['end_date']) : '';
        $limit = max(1, min(25, (int) ($args['limit'] ?? 10)));

        $sales = Sale::query()
            ->with(['customer:id,name', 'user:id,name'])
            ->when($search !== '', fn ($query) => $query->where('invoice_number', 'like', "%{$search}%"))
            ->when($paymentMethod !== '', fn ($query) => $query->where('payment_method', $paymentMethod))
            ->when($startDate !== '', fn ($query) => $query->whereDate('sale_date', '>=', $startDate))
            ->when($endDate !== '', fn ($query) => $query->whereDate('sale_date', '<=', $endDate))
            ->latest('sale_date')
            ->limit($limit)
            ->get()
            ->map(static fn (Sale $sale): array => [
                'id' => $sale->id,
                'invoice' => $sale->invoice_number,
                'tanggal' => $sale->sale_date?->format('Y-m-d H:i'),
                'pelanggan' => $sale->customer?->name ?? 'Umum',
                'kasir' => $sale->user?->name,
                'metode_bayar' => $sale->payment_method,
                'total_rupiah' => (float) $sale->total_amount,
            ])
            ->all();

        $topProducts = SaleDetail::query()
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->with('product:id,name,unit')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get()
            ->map(static fn (SaleDetail $row): array => [
                'produk' => $row->product?->name,
                'terjual' => (int) $row->total_qty,
                'omzet_rupiah' => (float) $row->total_revenue,
            ])
            ->all();

        return [
            'sales' => $sales,
            'top_products' => $topProducts,
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function listStockMovements(array $args): array
    {
        $productId = isset($args['product_id']) ? (int) $args['product_id'] : null;
        $type = isset($args['type']) ? trim((string) $args['type']) : '';
        $limit = max(1, min(30, (int) ($args['limit'] ?? 15)));

        $movements = StockMovement::query()
            ->with(['product:id,name,unit', 'user:id,name'])
            ->when($productId, fn ($query) => $query->where('product_id', $productId))
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->latest()
            ->limit($limit)
            ->get()
            ->map(static fn (StockMovement $movement): array => [
                'tanggal' => $movement->created_at?->format('Y-m-d H:i'),
                'produk' => $movement->product?->name,
                'tipe' => $movement->type,
                'jumlah' => $movement->quantity,
                'stok_sebelum' => $movement->stock_before,
                'stok_sesudah' => $movement->stock_after,
                'alasan' => $movement->reason,
                'oleh' => $movement->user?->name,
            ])
            ->all();

        return ['stock_movements' => $movements];
    }

    /**
     * @return array<string, mixed>
     */
    private function listUsers(): array
    {
        $users = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'status'])
            ->map(static fn (User $user): array => [
                'id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'peran' => $user->role,
                'status' => $user->status,
            ])
            ->all();

        return ['users' => $users];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function prepareCreateProduct(array $args): array
    {
        $validated = Validator::make($args, [
            'code' => ['required', 'string', 'max:50', Rule::unique('products', 'code')],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
        ])->validate();

        $validated['stock'] = (int) ($validated['stock'] ?? 0);
        $categoryName = isset($validated['category_id'])
            ? Category::find($validated['category_id'])?->name
            : 'Tanpa Kategori';

        return [
            'valid' => true,
            'title' => 'Tambah Barang Baru',
            'summary' => "Menambahkan barang {$validated['name']} ({$validated['code']}).",
            'details' => [
                "Kode / SKU: {$validated['code']}",
                "Nama: {$validated['name']}",
                "Kategori: {$categoryName}",
                'Harga Beli: Rp '.number_format((float) $validated['purchase_price'], 0, ',', '.'),
                'Harga Jual: Rp '.number_format((float) $validated['selling_price'], 0, ',', '.'),
                "Stok Awal: {$validated['stock']} {$validated['unit']} (Min: {$validated['min_stock']})",
            ],
            'payload' => $validated,
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function prepareUpdateProduct(array $args): array
    {
        $productId = (int) ($args['product_id'] ?? 0);
        $product = Product::find($productId);

        if (! $product) {
            return ['valid' => false, 'error' => "Barang dengan ID {$productId} tidak ditemukan."];
        }

        $validated = Validator::make($args, [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'category_id' => ['sometimes', 'nullable', 'integer', 'exists:categories,id'],
            'purchase_price' => ['sometimes', 'numeric', 'min:0'],
            'selling_price' => ['sometimes', 'numeric', 'min:0'],
            'min_stock' => ['sometimes', 'integer', 'min:0'],
            'unit' => ['sometimes', 'string', 'max:50'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ])->validate();

        $changes = [];
        foreach (['name' => 'Nama', 'purchase_price' => 'Harga Beli', 'selling_price' => 'Harga Jual', 'min_stock' => 'Stok Minimum', 'unit' => 'Satuan'] as $field => $label) {
            if (array_key_exists($field, $validated)) {
                $val = in_array($field, ['purchase_price', 'selling_price'], true)
                    ? 'Rp '.number_format((float) $validated[$field], 0, ',', '.')
                    : (string) $validated[$field];
                $changes[] = "{$label}: {$val}";
            }
        }

        if ($changes === [] && ! array_key_exists('category_id', $validated) && ! array_key_exists('description', $validated)) {
            return ['valid' => false, 'error' => 'Tidak ada perubahan data barang yang dikirim.'];
        }

        return [
            'valid' => true,
            'title' => 'Perbarui Data Barang',
            'summary' => "Memperbarui barang {$product->name} ({$product->code}).",
            'details' => $changes !== [] ? $changes : ['Memperbarui kategori atau deskripsi barang.'],
            'payload' => $validated,
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function prepareCreateCategory(array $args): array
    {
        $validated = Validator::make($args, [
            'code' => ['required', 'string', 'max:50', Rule::unique('categories', 'code')],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
        ])->validate();

        return [
            'valid' => true,
            'title' => 'Tambah Kategori Baru',
            'summary' => "Menambahkan kategori {$validated['name']} ({$validated['code']}).",
            'details' => [
                "Kode: {$validated['code']}",
                "Nama: {$validated['name']}",
            ],
            'payload' => $validated,
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function prepareCreateSupplier(array $args): array
    {
        $validated = Validator::make($args, [
            'code' => ['required', 'string', 'max:50', Rule::unique('suppliers', 'code')],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ])->validate();

        return [
            'valid' => true,
            'title' => 'Tambah Pemasok Baru',
            'summary' => "Menambahkan pemasok {$validated['name']} ({$validated['code']}).",
            'details' => array_values(array_filter([
                "Kode: {$validated['code']}",
                "Nama: {$validated['name']}",
                isset($validated['phone']) ? "Telepon: {$validated['phone']}" : null,
                isset($validated['email']) ? "Email: {$validated['email']}" : null,
            ])),
            'payload' => $validated,
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function prepareCreateCustomer(array $args): array
    {
        $validated = Validator::make($args, [
            'code' => ['required', 'string', 'max:50', Rule::unique('customers', 'code')],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ])->validate();

        return [
            'valid' => true,
            'title' => 'Tambah Pelanggan Baru',
            'summary' => "Menambahkan pelanggan {$validated['name']} ({$validated['code']}).",
            'details' => array_values(array_filter([
                "Kode: {$validated['code']}",
                "Nama: {$validated['name']}",
                isset($validated['phone']) ? "Telepon: {$validated['phone']}" : null,
            ])),
            'payload' => $validated,
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function prepareCreatePurchase(array $args): array
    {
        $validated = Validator::make($args, [
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,received'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ])->validate();

        $supplier = Supplier::find($validated['supplier_id']);
        $total = 0;
        $details = [
            "Pemasok: {$supplier?->name}",
            "Tanggal: {$validated['purchase_date']} | Status: {$validated['status']}",
        ];

        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);
            $subtotal = $item['quantity'] * $item['unit_price'];
            $total += $subtotal;
            $details[] = "- {$product?->name}: {$item['quantity']} x Rp ".number_format((float) $item['unit_price'], 0, ',', '.');
        }

        $details[] = 'Total PO: Rp '.number_format((float) $total, 0, ',', '.');

        return [
            'valid' => true,
            'title' => 'Buat Purchase Order (PO)',
            'summary' => "Membuat PO ke {$supplier?->name} senilai Rp ".number_format((float) $total, 0, ',', '.').'.',
            'details' => $details,
            'payload' => $validated,
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function prepareUpdatePurchaseStatus(array $args): array
    {
        $validated = Validator::make($args, [
            'purchase_id' => ['required', 'integer', 'exists:purchases,id'],
            'status' => ['required', 'in:pending,received,canceled'],
        ])->validate();

        $purchase = Purchase::with('supplier')->find($validated['purchase_id']);

        if ($purchase->status === $validated['status']) {
            return ['valid' => false, 'error' => "Status PO #{$purchase->invoice_number} sudah '{$purchase->status}'."];
        }

        return [
            'valid' => true,
            'title' => 'Ubah Status Purchase Order',
            'summary' => "Mengubah status PO #{$purchase->invoice_number} dari '{$purchase->status}' menjadi '{$validated['status']}'.",
            'details' => [
                "Nomor PO: {$purchase->invoice_number}",
                "Pemasok: {$purchase->supplier?->name}",
                "Perubahan: {$purchase->status} -> {$validated['status']}",
            ],
            'payload' => $validated,
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function prepareAdjustStock(array $args): array
    {
        $validated = Validator::make($args, [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'physical_stock' => ['required', 'integer', 'min:0'],
            'reason' => ['required', 'string', 'max:500'],
        ])->validate();

        $product = Product::find($validated['product_id']);
        $diff = (int) $validated['physical_stock'] - $product->stock;

        if ($diff === 0) {
            return ['valid' => false, 'error' => "Stok sistem {$product->name} sudah {$product->stock} {$product->unit}."];
        }

        $diffLabel = $diff > 0 ? "+{$diff}" : (string) $diff;

        return [
            'valid' => true,
            'title' => 'Penyesuaian Stok (Opname)',
            'summary' => "Menyesuaikan stok {$product->name} dari {$product->stock} menjadi {$validated['physical_stock']} {$product->unit} ({$diffLabel}).",
            'details' => [
                "Barang: {$product->name} ({$product->code})",
                "Stok Sistem: {$product->stock} {$product->unit}",
                "Stok Fisik Baru: {$validated['physical_stock']} {$product->unit} ({$diffLabel})",
                "Alasan: {$validated['reason']}",
            ],
            'payload' => $validated,
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{ok: bool, message: string}
     */
    private function executeCreateProduct(array $payload, int $userId): array
    {
        $product = DB::transaction(function () use ($payload, $userId): Product {
            $initialStock = (int) ($payload['stock'] ?? 0);

            $product = Product::create([
                'category_id' => $payload['category_id'] ?? null,
                'code' => $payload['code'],
                'name' => $payload['name'],
                'description' => $payload['description'] ?? null,
                'purchase_price' => $payload['purchase_price'],
                'selling_price' => $payload['selling_price'],
                'stock' => $initialStock,
                'min_stock' => $payload['min_stock'],
                'unit' => $payload['unit'],
            ]);

            if ($initialStock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $userId,
                    'type' => 'in',
                    'quantity' => $initialStock,
                    'stock_before' => 0,
                    'stock_after' => $initialStock,
                    'reference_type' => 'initial',
                    'reference_id' => $product->id,
                    'reason' => 'Stok awal via Asisten AI',
                ]);
            }

            return $product;
        });

        return ['ok' => true, 'message' => "Barang '{$product->name}' ({$product->code}) berhasil ditambahkan."];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{ok: bool, message: string}
     */
    private function executeUpdateProduct(array $payload): array
    {
        $product = Product::findOrFail((int) $payload['product_id']);
        unset($payload['product_id']);
        $product->update($payload);

        return ['ok' => true, 'message' => "Data barang '{$product->name}' ({$product->code}) berhasil diperbarui."];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{ok: bool, message: string}
     */
    private function executeCreateCategory(array $payload): array
    {
        $category = Category::create($payload);

        return ['ok' => true, 'message' => "Kategori '{$category->name}' ({$category->code}) berhasil ditambahkan."];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{ok: bool, message: string}
     */
    private function executeCreateSupplier(array $payload): array
    {
        $supplier = Supplier::create($payload);

        return ['ok' => true, 'message' => "Pemasok '{$supplier->name}' ({$supplier->code}) berhasil ditambahkan."];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{ok: bool, message: string}
     */
    private function executeCreateCustomer(array $payload): array
    {
        $customer = Customer::create($payload);

        return ['ok' => true, 'message' => "Pelanggan '{$customer->name}' ({$customer->code}) berhasil ditambahkan."];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{ok: bool, message: string}
     */
    private function executeCreatePurchase(array $payload, int $userId): array
    {
        $purchase = DB::transaction(function () use ($payload, $userId): Purchase {
            $invoiceNumber = 'PO-'.date('Ymd').'-'.strtoupper(substr(uniqid('', true), -4));
            $totalAmount = 0;

            foreach ($payload['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['unit_price'];
            }

            $purchase = Purchase::create([
                'invoice_number' => $invoiceNumber,
                'supplier_id' => $payload['supplier_id'],
                'user_id' => $userId,
                'purchase_date' => $payload['purchase_date'],
                'status' => $payload['status'],
                'total_amount' => $totalAmount,
                'notes' => $payload['notes'] ?? null,
            ]);

            foreach ($payload['items'] as $item) {
                $subtotal = $item['quantity'] * $item['unit_price'];

                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal,
                ]);

                if ($purchase->status === 'received') {
                    $product = Product::where('id', $item['product_id'])->lockForUpdate()->firstOrFail();
                    $before = $product->stock;
                    $after = $before + (int) $item['quantity'];
                    $product->increment('stock', (int) $item['quantity']);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $userId,
                        'type' => 'in',
                        'quantity' => (int) $item['quantity'],
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'reference_type' => 'purchase',
                        'reference_id' => $purchase->id,
                        'reason' => "Penerimaan Barang PO #{$purchase->invoice_number}",
                    ]);
                }
            }

            return $purchase;
        });

        return ['ok' => true, 'message' => "Purchase Order #{$purchase->invoice_number} berhasil dibuat (status: {$purchase->status})."];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{ok: bool, message: string}
     */
    private function executeUpdatePurchaseStatus(array $payload, int $userId): array
    {
        $newStatus = (string) $payload['status'];

        $message = DB::transaction(function () use ($payload, $newStatus, $userId): string {
            $purchase = Purchase::with('details')->lockForUpdate()->findOrFail((int) $payload['purchase_id']);

            if ($purchase->status === $newStatus) {
                return "Status PO #{$purchase->invoice_number} sudah '{$newStatus}'.";
            }

            if ($purchase->status === 'pending' && $newStatus === 'received') {
                foreach ($purchase->details as $detail) {
                    $product = Product::where('id', $detail->product_id)->lockForUpdate()->firstOrFail();
                    $before = $product->stock;
                    $after = $before + $detail->quantity;
                    $product->increment('stock', $detail->quantity);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $userId,
                        'type' => 'in',
                        'quantity' => $detail->quantity,
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'reference_type' => 'purchase',
                        'reference_id' => $purchase->id,
                        'reason' => "Penerimaan Barang PO #{$purchase->invoice_number}",
                    ]);
                }
            } elseif ($purchase->status === 'received' && $newStatus === 'canceled') {
                foreach ($purchase->details as $detail) {
                    $product = Product::where('id', $detail->product_id)->lockForUpdate()->firstOrFail();
                    $before = $product->stock;
                    $after = $before - $detail->quantity;
                    $product->decrement('stock', $detail->quantity);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $userId,
                        'type' => 'out',
                        'quantity' => $detail->quantity,
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'reference_type' => 'purchase',
                        'reference_id' => $purchase->id,
                        'reason' => "Pembatalan Penerimaan PO #{$purchase->invoice_number}",
                    ]);
                }
            }

            $purchase->update(['status' => $newStatus]);

            return "Status PO #{$purchase->invoice_number} berhasil diubah menjadi '{$newStatus}'.";
        });

        return ['ok' => true, 'message' => $message];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{ok: bool, message: string}
     */
    private function executeAdjustStock(array $payload, int $userId): array
    {
        $message = DB::transaction(function () use ($payload, $userId): string {
            $product = Product::where('id', (int) $payload['product_id'])->lockForUpdate()->firstOrFail();
            $before = $product->stock;
            $physicalStock = (int) $payload['physical_stock'];
            $diff = $physicalStock - $before;

            if ($diff === 0) {
                return "Stok {$product->name} tidak berubah ({$before} {$product->unit}).";
            }

            $product->update(['stock' => $physicalStock]);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $userId,
                'type' => 'adjustment',
                'quantity' => abs($diff),
                'stock_before' => $before,
                'stock_after' => $physicalStock,
                'reference_type' => 'adjustment',
                'reference_id' => null,
                'reason' => '[Opname Fisik] '.$payload['reason'],
            ]);

            $diffLabel = $diff > 0 ? "+{$diff}" : (string) $diff;

            return "Stok '{$product->name}' disesuaikan dari {$before} menjadi {$physicalStock} {$product->unit} ({$diffLabel}).";
        });

        return ['ok' => true, 'message' => $message];
    }
}
