<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\StockTransactionDetail;
use App\Models\StoreSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@azkajaya.id'],
            [
                'name' => 'Azka Admin',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $categoriesData = [
            [
                'name' => 'Keripik Pisang',
                'slug' => 'keripik-pisang',
                'description' => 'Olahan pisang kepok pilihan dengan balutan cokelat, keju, hingga matcha khas Lampung.',
                'image' => 'images/cat-keripik-pisang.jpg',
            ],
            [
                'name' => 'Keripik Singkong',
                'slug' => 'keripik-singkong',
                'description' => 'Irisan singkong renyah berpadu bumbu balado pedas manis dan gurih tradisional.',
                'image' => 'images/cat-keripik-singkong.jpg',
            ],
            [
                'name' => 'Kopi Lampung',
                'slug' => 'kopi-lampung',
                'description' => 'Biji kopi robusta petik merah dari dataran tinggi Liwa dan Lampung Barat.',
                'image' => 'images/cat-kopi-lampung.jpg',
            ],
            [
                'name' => 'Makanan Ringan',
                'slug' => 'makanan-ringan',
                'description' => 'Kemplang panggang ikan tenggiri, lempok durian, dan camilan khas daerah.',
                'image' => 'images/cat-makanan-ringan.jpg',
            ],
            [
                'name' => 'Sambal & Produk Khas',
                'slug' => 'sambal-produk-khas',
                'description' => 'Sambal tempoyak, sambal terasi limau, dan bumbu khas dapur Lampung.',
                'image' => 'images/cat-sambal.jpg',
            ],
            [
                'name' => 'Cinderamata',
                'slug' => 'cinderamata',
                'description' => 'Kain tapis, dompet tenun, dan suvenir kerajinan tangan asli pengrajin Lampung.',
                'image' => 'images/cat-cinderamata.jpg',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $item) {
            $categories[$item['slug']] = Category::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        $productsData = [
            [
                'category_id' => $categories['keripik-pisang']->id,
                'code' => 'KP-CKL-001',
                'name' => 'Keripik Pisang Kepok Cokelat Lumer',
                'slug' => 'keripik-pisang-kepok-cokelat-lumer',
                'description' => 'Dibuat dari pisang kepok matang pohon pilihan dari perkebunan lokal Lampung. Diiris tipis dan digoreng dengan suhu terjaga agar renyah sempurna, lalu dibalut cokelat lumer premium yang manis legit dan tidak mudah enek.',
                'price' => 28000,
                'stock' => 42,
                'min_stock' => 10,
                'variant' => 'Cokelat Lumer, Keju Susu, Matcha, Original Manis, Balado Pedas',
                'weight' => '200 gram',
                'shelf_life' => '3 Bulan (Kemasan Segel)',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['kopi-lampung']->id,
                'code' => 'KL-RBS-002',
                'name' => 'Kopi Robusta Petik Merah Liwa 250g',
                'slug' => 'kopi-robusta-petik-merah-liwa-250g',
                'description' => 'Kopi robusta single origin dari kebun rakyat Liwa, Lampung Barat. Dipetik merah dan disangrai medium-dark untuk menghasilkan aroma cokelat karamel yang kuat dan body tebal.',
                'price' => 48000,
                'stock' => 15,
                'min_stock' => 10,
                'variant' => 'Bubuk Halus, Bubuk Kasar, Biji Sangrai',
                'weight' => '250 gram',
                'shelf_life' => '12 Bulan',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['keripik-pisang']->id,
                'code' => 'KP-KJU-003',
                'name' => 'Keripik Pisang Keju Gurih 200g',
                'slug' => 'keripik-pisang-keju-gurih-200g',
                'description' => 'Perpaduan keripik pisang kepok renyah dengan taburan keju cheddar gurih yang melimpah. Favorit keluarga untuk teman perjalanan maupun sajian tamu.',
                'price' => 26000,
                'stock' => 35,
                'min_stock' => 10,
                'variant' => 'Keju Gurih, Keju Susu',
                'weight' => '200 gram',
                'shelf_life' => '3 Bulan (Kemasan Segel)',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['sambal-produk-khas']->id,
                'code' => 'SB-TMP-004',
                'name' => 'Sambal Tempoyak Durian Asli 180g',
                'slug' => 'sambal-tempoyak-durian-asli-180g',
                'description' => 'Sambal khas Sumatera dari fermentasi daging durian pilihan, cabai merah segar, dan rempah tradisional. Dikemas dalam toples kaca higienis siap santap.',
                'price' => 35000,
                'stock' => 24,
                'min_stock' => 8,
                'variant' => 'Sedang, Ekstra Pedas',
                'weight' => '180 gram',
                'shelf_life' => '2 Bulan',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['makanan-ringan']->id,
                'code' => 'MR-KMP-005',
                'name' => 'Kemplang Panggang Ikan Tenggiri',
                'slug' => 'kemplang-panggang-ikan-tenggiri',
                'description' => 'Kemplang panggang tanpa minyak berbahan ikan tenggiri segar dan tapioka pilihan. Gurih, renyah, dan dilengkapi sambal terasi khas Lampung di dalam kemasan.',
                'price' => 32000,
                'stock' => 28,
                'min_stock' => 10,
                'variant' => 'Original + Sambal Terasi',
                'weight' => '250 gram',
                'shelf_life' => '4 Bulan',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['keripik-singkong']->id,
                'code' => 'KS-BLD-006',
                'name' => 'Keripik Singkong Balado Kering 200g',
                'slug' => 'keripik-singkong-balado-kering-200g',
                'description' => 'Keripik singkong tipis berbalut bumbu balado pedas manis yang kering dan tidak lengket. Cocok untuk oleh-oleh praktis dan tahan lama.',
                'price' => 20000,
                'stock' => 30,
                'min_stock' => 10,
                'variant' => 'Balado Pedas, Original Asin',
                'weight' => '200 gram',
                'shelf_life' => '3 Bulan',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['cinderamata']->id,
                'code' => 'CM-TPS-007',
                'name' => 'Dompet Tenun Tapis Lampung',
                'slug' => 'dompet-tenun-tapis-lampung',
                'description' => 'Dompet kerajinan tangan berbahan kain tapis Lampung dengan sulaman benang emas motif tradisional. Elegan untuk hadiah maupun koleksi pribadi.',
                'price' => 85000,
                'stock' => 8,
                'min_stock' => 10,
                'variant' => 'Motif Klasik Emas, Motif Merah Marun',
                'weight' => '150 gram',
                'shelf_life' => 'Non-Pangan',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['sambal-produk-khas']->id,
                'code' => 'SB-TRG-008',
                'name' => 'Sambal Terasi Limau 180g',
                'slug' => 'sambal-terasi-limau-180g',
                'description' => 'Sambal terasi bakar dengan perasan jeruk limau segar. Pedas harum menggugah selera, dimasak lambat agar tahan dibawa bepergian.',
                'price' => 25000,
                'stock' => 0,
                'min_stock' => 10,
                'variant' => 'Original Limau',
                'weight' => '180 gram',
                'shelf_life' => '2 Bulan',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['kopi-lampung']->id,
                'code' => 'KL-LWK-009',
                'name' => 'Kopi Luwak Lampung 150g',
                'slug' => 'kopi-luwak-lampung-150g',
                'description' => 'Kopi luwak liar pilihan dari pegunungan Lampung Barat dengan karakter rasa bersih, tingkat keasaman seimbang, dan aftertaste manis.',
                'price' => 95000,
                'stock' => 12,
                'min_stock' => 5,
                'variant' => 'Bubuk Halus, Biji Sangrai',
                'weight' => '150 gram',
                'shelf_life' => '12 Bulan',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['keripik-pisang']->id,
                'code' => 'KP-MTC-010',
                'name' => 'Keripik Pisang Matcha Greentea 200g',
                'slug' => 'keripik-pisang-matcha-greentea-200g',
                'description' => 'Keripik pisang kepok renyah dengan balutan cokelat putih dan bubuk matcha autentik yang lembut dan wangi.',
                'price' => 28000,
                'stock' => 19,
                'min_stock' => 10,
                'variant' => 'Matcha Greentea',
                'weight' => '200 gram',
                'shelf_life' => '3 Bulan',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['makanan-ringan']->id,
                'code' => 'MR-LMP-011',
                'name' => 'Lempok Durian Asli Lampung 250g',
                'slug' => 'lempok-durian-asli-lampung-250g',
                'description' => 'Dodol durian tradisional yang dibuat dari 100% daging durian matang dan gula aren tanpa pengawet.',
                'price' => 45000,
                'stock' => 7,
                'min_stock' => 10,
                'variant' => 'Original Durian',
                'weight' => '250 gram',
                'shelf_life' => '2 Bulan',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['cinderamata']->id,
                'code' => 'CM-SGR-012',
                'name' => 'Gantungan Kunci Siger Lampung',
                'slug' => 'gantungan-kunci-siger-lampung',
                'description' => 'Suvenir gantungan kunci logam bermotif mahkota Siger Lampung dengan detail ukiran halus.',
                'price' => 18000,
                'stock' => 40,
                'min_stock' => 10,
                'variant' => 'Kuningan Emas, Perak',
                'weight' => '50 gram',
                'shelf_life' => 'Non-Pangan',
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        $categoryImageMap = collect($categoriesData)->pluck('image', 'slug')->toArray();

        $products = [];
        foreach ($productsData as $item) {
            $catSlug = array_search($item['category_id'], array_map(fn ($c) => $c->id, $categories), true);
            if ($catSlug && isset($categoryImageMap[$catSlug])) {
                $item['image'] = $categoryImageMap[$catSlug];
            }
            $products[$item['code']] = Product::query()->updateOrCreate(
                ['code' => $item['code']],
                $item
            );
        }

        if (StockTransaction::query()->count() === 0) {
            $sampleTransactions = [
                [
                    'transaction_number' => 'TRX-IN-20261208-001',
                    'type' => 'in',
                    'days_ago' => 6,
                    'description' => 'Restok mingguan dari dapur produksi Bandar Lampung',
                    'items' => [
                        ['code' => 'KP-CKL-001', 'qty' => 25],
                        ['code' => 'KP-KJU-003', 'qty' => 20],
                    ],
                ],
                [
                    'transaction_number' => 'TRX-OUT-20261209-001',
                    'type' => 'out',
                    'days_ago' => 5,
                    'description' => 'Penjualan rombongan wisata & pesanan toko',
                    'items' => [
                        ['code' => 'KP-CKL-001', 'qty' => 12],
                        ['code' => 'MR-KMP-005', 'qty' => 8],
                    ],
                ],
                [
                    'transaction_number' => 'TRX-IN-20261210-001',
                    'type' => 'in',
                    'days_ago' => 4,
                    'description' => 'Pengiriman kopi robusta & kopi luwak dari Liwa',
                    'items' => [
                        ['code' => 'KL-RBS-002', 'qty' => 20],
                        ['code' => 'KL-LWK-009', 'qty' => 10],
                    ],
                ],
                [
                    'transaction_number' => 'TRX-OUT-20261211-001',
                    'type' => 'out',
                    'days_ago' => 3,
                    'description' => 'Penjualan harian toko & paket oleh-oleh',
                    'items' => [
                        ['code' => 'KL-RBS-002', 'qty' => 5],
                        ['code' => 'SB-TMP-004', 'qty' => 6],
                    ],
                ],
                [
                    'transaction_number' => 'TRX-IN-20261212-001',
                    'type' => 'in',
                    'days_ago' => 2,
                    'description' => 'Masuk stok keripik singkong dan cinderamata',
                    'items' => [
                        ['code' => 'KS-BLD-006', 'qty' => 30],
                        ['code' => 'CM-SGR-012', 'qty' => 25],
                    ],
                ],
                [
                    'transaction_number' => 'TRX-OUT-20261213-001',
                    'type' => 'out',
                    'days_ago' => 1,
                    'description' => 'Pengambilan paket hampers akhir pekan',
                    'items' => [
                        ['code' => 'KP-CKL-001', 'qty' => 15],
                        ['code' => 'CM-TPS-007', 'qty' => 4],
                    ],
                ],
                [
                    'transaction_number' => 'TRX-IN-20261214-001',
                    'type' => 'in',
                    'days_ago' => 0,
                    'description' => 'Tambahan stok sambal tempoyak segar',
                    'items' => [
                        ['code' => 'SB-TMP-004', 'qty' => 18],
                    ],
                ],
            ];

            foreach ($sampleTransactions as $trxData) {
                $trx = StockTransaction::query()->create([
                    'transaction_number' => $trxData['transaction_number'],
                    'user_id' => $admin->id,
                    'type' => $trxData['type'],
                    'date' => Carbon::now()->subDays($trxData['days_ago'])->toDateString(),
                    'description' => $trxData['description'],
                ]);

                foreach ($trxData['items'] as $line) {
                    StockTransactionDetail::query()->create([
                        'stock_transaction_id' => $trx->id,
                        'product_id' => $products[$line['code']]->id,
                        'quantity' => $line['qty'],
                    ]);
                }
            }
        }

        $settings = [
            'store_name' => 'Azka Jaya',
            'store_tagline' => 'Toko Oleh-Oleh Khas Lampung',
            'store_description' => 'Toko oleh-oleh khas Lampung dengan pilihan keripik pisang, kopi robusta, sambal tempoyak, dan cinderamata pilihan untuk keluarga.',
            'address' => 'Jl. Raden Intan No. 45, Enggal, Kota Bandar Lampung, Lampung 35118',
            'whatsapp' => '+62 812-7890-4455',
            'email' => 'halo@azkajaya.id',
            'opening_hours' => 'Setiap Hari, 08.00 - 21.00 WIB',
            'instagram' => '@azkajaya.lpg',
            'tiktok' => '@azkajayalampung',
            'maps_note' => 'Pusat Kota Bandar Lampung, 5 menit dari Tugu Adipura',
        ];

        foreach ($settings as $key => $value) {
            StoreSetting::setValue($key, $value);
        }
    }
}
