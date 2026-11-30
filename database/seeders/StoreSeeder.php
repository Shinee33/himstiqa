<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@karsa.local'],
            [
                'name' => 'Pengelola Karsa',
                'password' => Hash::make('karsa-admin-2026'),
                'is_admin' => true,
            ]
        );

        StoreSetting::setMany([
            'store_name' => 'HIMSTIQA',
            'store_tagline' => 'Pakaian & Kaos Nyaman',
            'announcement_text' => 'Pengiriman langsung dari bengkel Bandung setiap Senin–Sabtu. Gratis ongkir untuk pembelian di atas Rp 750.000.',
            'hero_title' => 'Benda kerja yang dibuat untuk dipakai bertahun-tahun.',
            'hero_subtitle' => 'Setiap produk diproduksi dalam jumlah terbatas menggunakan material padat—kuningan, kulit nabati, keramik bakar tinggi, dan kanvas tenun rapat. Tanpa gimmick, tanpa plastik sekali pakai.',
            'hero_cta_text' => 'Lihat Katalog',
            'whatsapp_number' => '6281234567890',
            'shipping_flat_rate' => '25000',
            'bank_account_info' => 'BCA 0123-456-789 a.n. Studio Karsa Nusantara',
            'footer_note' => 'Studio Karsa · Jl. Gudang Selatan No. 14, Bandung · Buka Selasa–Minggu 10.00–18.00 WIB',
        ]);

        $categories = [
            ['name' => 'Meja Kerja', 'slug' => 'meja-kerja', 'description' => 'Organisasi ruang kerja berbahan logam dan kayu solid.', 'sort_order' => 1],
            ['name' => 'Seduh & Dapur', 'slug' => 'seduh-dapur', 'description' => 'Alat seduh manual dan wadah keramik stoneware.', 'sort_order' => 2],
            ['name' => 'Bawaan Harian', 'slug' => 'bawaan-harian', 'description' => 'Tas kanvas waxed dan dompet kulit samak nabati.', 'sort_order' => 3],
            ['name' => 'Arsip Kertas', 'slug' => 'arsip-kertas', 'description' => 'Buku catatan jilid benang dan alat tulis kuningan.', 'sort_order' => 4],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat['slug']] = Category::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $products = [
            [
                'category_id' => $categoryMap['meja-kerja']->id,
                'sku' => 'KRS-MK-01',
                'name' => 'Baki Meja Kuningan Solid',
                'slug' => 'baki-meja-kuningan-solid',
                'tagline' => 'Kuningan C360 bubut CNC untuk pena, kunci, dan jam tangan',
                'description' => 'Dibentuk dari satu blok kuningan padat tanpa sambungan las. Permukaannya dibiarkan raw brushed agar membentuk patina alami seiring pemakaian harian di meja kerja.',
                'specs' => [
                    'Material' => 'Kuningan padat C360',
                    'Dimensi' => '210 × 95 × 14 mm',
                    'Berat' => '540 gram',
                    'Finishing' => 'Raw Brushed (tanpa lapisan pernis)',
                ],
                'price' => 485000,
                'compare_at_price' => 550000,
                'stock' => 14,
                'image_url' => '/images/products/baki-kuningan.svg',
                'badge' => 'Terlaris',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['seduh-dapur']->id,
                'sku' => 'KRS-SD-02',
                'name' => 'Server Kopi Keramik Stoneware 400ml',
                'slug' => 'server-kopi-keramik-stoneware',
                'tagline' => 'Bakar reduksi 1.240°C dengan glasir abu kayu matte',
                'description' => 'Didesain dengan leher tuang yang presisi untuk seduhan V60 atau Kalita. Dinding keramik tebal menjaga suhu kopi tetap stabil lebih lama tanpa membakar jari.',
                'specs' => [
                    'Material' => 'Tanah liat stoneware Sukabumi',
                    'Kapasitas' => '400 ml',
                    'Pembakaran' => '1.240°C (aman untuk air mendidih)',
                    'Perawatan' => 'Cuci tangan dengan spons lembut',
                ],
                'price' => 340000,
                'compare_at_price' => null,
                'stock' => 9,
                'image_url' => '/images/products/server-kopi.svg',
                'badge' => 'Batch Kecil',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['bawaan-harian']->id,
                'sku' => 'KRS-BH-03',
                'name' => 'Tas Jinjing Kanvas Waxed 16oz',
                'slug' => 'tas-jinjing-kanvas-waxed-16oz',
                'tagline' => 'Tahan gerimis, muat laptop 14 inci dan botol minum tegak',
                'description' => 'Dijahit dengan benang nilon terikat rangkap dan paku keling tembaga pada titik beban. Bagian dasar dilapisi kanvas ganda agar tas tetap berdiri tegak saat diletakkan.',
                'specs' => [
                    'Material' => 'Kanvas katun 16oz + lilin lebah',
                    'Dimensi' => '380 × 320 × 130 mm',
                    'Kompartemen' => '1 saku laptop 14", 2 saku botol',
                    'Hardware' => 'Paku keling tembaga padat',
                ],
                'price' => 620000,
                'compare_at_price' => null,
                'stock' => 11,
                'image_url' => '/images/products/tas-kanvas.svg',
                'badge' => null,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['arsip-kertas']->id,
                'sku' => 'KRS-AK-04',
                'name' => 'Buku Catatan Jilid Terbuka A5',
                'slug' => 'buku-catatan-jilid-terbuka-a5',
                'tagline' => 'Kertas 100gsm ramah fountain pen, terbuka rata 180 derajat',
                'description' => 'Menggunakan teknik jilid Smyth-sewn terbuka sehingga setiap halaman dapat dibuka rata sempurna di meja gambar maupun saat menulis di perjalanan.',
                'specs' => [
                    'Ukuran' => 'A5 (148 × 210 mm)',
                    'Isi' => '192 halaman, titik-titik 5mm',
                    'Kertas' => 'Munken Pure 100 gsm (acid-free)',
                    'Sampul' => 'Karton buku 2mm berlapis linen',
                ],
                'price' => 145000,
                'compare_at_price' => null,
                'stock' => 32,
                'image_url' => '/images/products/buku-catatan.svg',
                'badge' => 'Baru',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['meja-kerja']->id,
                'sku' => 'KRS-MK-05',
                'name' => 'Penahan Buku Baja Tekuk Matte',
                'slug' => 'penahan-buku-baja-tekuk',
                'tagline' => 'Pelat baja 3mm lapis powder-coat dengan alas gabus alami',
                'description' => 'Sepasang penahan buku minimalis yang cukup berat untuk menahan deretan buku arsitektur atau majalah tebal tanpa bergeser di rak kayu.',
                'specs' => [
                    'Material' => 'Baja karbon 3mm + alas gabus 2mm',
                    'Dimensi' => '150 × 120 × 175 mm (per buah)',
                    'Berat' => '1,1 kg per pasang',
                    'Warna' => 'Hitam Arang Matte',
                ],
                'price' => 275000,
                'compare_at_price' => 310000,
                'stock' => 18,
                'image_url' => '/images/products/penahan-buku.svg',
                'badge' => null,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['bawaan-harian']->id,
                'sku' => 'KRS-BH-06',
                'name' => 'Dompet Lipat Kulit Nabati',
                'slug' => 'dompet-lipat-kulit-nabati',
                'tagline' => 'Jahit tangan tusuk pelana dengan benang linen waxed',
                'description' => 'Menggunakan kulit sapi full-grain samak nabati dari Garut. Tanpa furing kain tipis—hanya kulit utuh yang menua menjadi cokelat karamel pekat.',
                'specs' => [
                    'Material' => 'Kulit sapi full-grain vegetable-tanned',
                    'Kapasitas' => '6–8 kartu + uang kertas terlipat',
                    'Konstruksi' => 'Jahit tangan saddle-stitch',
                    'Ketebalan' => '11 mm saat kosong',
                ],
                'price' => 390000,
                'compare_at_price' => null,
                'stock' => 7,
                'image_url' => '/images/products/dompet-kulit.svg',
                'badge' => 'Stok Sedikit',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categoryMap['bawaan-harian']->id,
                'sku' => 'KRS-PO-07',
                'name' => 'Jaket Kerja Kanvas Bordir (Batch PO)',
                'slug' => 'jaket-kerja-kanvas-bordir-po',
                'tagline' => 'Pre-Order batch khusus dengan bordir nama/monogram bengkel',
                'description' => 'Dijahit sesuai pesanan menggunakan kanvas katun 12oz dengan kancing logam cor dan saku dalam.',
                'specs' => [
                    'Material' => 'Kanvas katun 12oz',
                    'Bordir' => 'Bordir rantai di dada kiri',
                    'Sistem' => 'Pre-Order (Made to Order)',
                ],
                'price' => 580000,
                'compare_at_price' => null,
                'stock' => 0,
                'image_url' => '/images/products/tas-kanvas.svg',
                'badge' => 'Pre-Order',
                'is_featured' => false,
                'is_active' => true,
                'is_preorder' => true,
                'preorder_deadline' => now()->addDays(14)->toDateString(),
                'estimated_delivery' => '14–21 hari kerja setelah PO tutup',
                'preorder_note' => 'Tulis ukuran (S/M/L/XL) pada catatan checkout.',
            ],
        ];

        $productMap = [];
        foreach ($products as $prod) {
            $productMap[$prod['sku']] = Product::query()->updateOrCreate(
                ['sku' => $prod['sku']],
                $prod
            );
        }

        if (Order::query()->count() === 0) {
            $order = Order::query()->create([
                'order_number' => 'KRS-20261128-001',
                'customer_name' => 'Raka Pratama',
                'customer_phone' => '081398765432',
                'customer_email' => 'raka@studio.id',
                'shipping_address' => 'Jl. Kemang Timur No. 22, Jakarta Selatan 12730',
                'notes' => 'Tolong bungkus rapi dengan kertas kraft.',
                'subtotal' => 825000,
                'shipping_cost' => 0,
                'total' => 825000,
                'status' => 'confirmed',
                'payment_method' => 'transfer',
            ]);

            OrderItem::query()->create([
                'order_id' => $order->id,
                'product_id' => $productMap['KRS-MK-01']->id,
                'product_name' => $productMap['KRS-MK-01']->name,
                'product_sku' => $productMap['KRS-MK-01']->sku,
                'unit_price' => 485000,
                'quantity' => 1,
                'line_total' => 485000,
            ]);

            OrderItem::query()->create([
                'order_id' => $order->id,
                'product_id' => $productMap['KRS-SD-02']->id,
                'product_name' => $productMap['KRS-SD-02']->name,
                'product_sku' => $productMap['KRS-SD-02']->sku,
                'unit_price' => 340000,
                'quantity' => 1,
                'line_total' => 340000,
            ]);
        }
    }
}
