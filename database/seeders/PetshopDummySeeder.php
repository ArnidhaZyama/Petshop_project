<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;

class PetshopDummySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | 1. Membuat 5 Kategori
            |--------------------------------------------------------------------------
            */

            $dataKategori = [
                ['name' => 'Makanan Hewan', 'slug' => 'dummy-makanan-hewan'],
                ['name' => 'Vitamin dan Suplemen', 'slug' => 'dummy-vitamin-suplemen'],
                ['name' => 'Perawatan Hewan', 'slug' => 'dummy-perawatan-hewan'],
                ['name' => 'Aksesoris Hewan', 'slug' => 'dummy-aksesoris-hewan'],
                ['name' => 'Perlengkapan Hewan', 'slug' => 'dummy-perlengkapan-hewan'],
            ];

            $kategori = [];

            foreach ($dataKategori as $data) {
                $kategori[] = Category::updateOrCreate(
                    ['slug' => $data['slug']],
                    ['name' => $data['name']]
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 2. Membuat 15 Produk
            |--------------------------------------------------------------------------
            */

            $dataProduk = [
                ['Makanan Kucing Premium 01', 0, 85000],
                ['Makanan Kucing Tuna 02', 0, 75000],
                ['Makanan Anjing Premium 03', 0, 120000],

                ['Vitamin Kucing 04', 1, 45000],
                ['Vitamin Anjing 05', 1, 55000],
                ['Suplemen Hewan 06', 1, 65000],

                ['Shampoo Kucing 07', 2, 35000],
                ['Shampoo Anjing 08', 2, 40000],
                ['Parfum Hewan 09', 2, 30000],

                ['Kalung Kucing 10', 3, 25000],
                ['Mainan Kucing 11', 3, 20000],
                ['Tali Anjing 12', 3, 40000],

                ['Tempat Makan Hewan 13', 4, 30000],
                ['Tempat Minum Hewan 14', 4, 35000],
                ['Pasir Kucing 15', 4, 50000],
            ];

            $produk = [];

            foreach ($dataProduk as $index => $data) {
                $nomor = str_pad($index + 1, 2, '0', STR_PAD_LEFT);

                $produk[] = Product::updateOrCreate(
                    ['slug' => 'dummy-produk-' . $nomor],
                    [
                        'category_id' => $kategori[$data[1]]->id,
                        'name' => 'Dummy ' . $data[0],
                        'description' => 'Produk dummy untuk pengujian sistem e-commerce Petshop.',
                        'price' => $data[2],
                        'stock' => 20,
                        'image' => null,
                    ]
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 3. Membuat 15 Batch Produk
            |--------------------------------------------------------------------------
            */

            foreach ($produk as $index => $item) {
                $nomor = str_pad($index + 1, 2, '0', STR_PAD_LEFT);

                ProductBatch::updateOrCreate(
                    [
                        'product_id' => $item->id,
                        'batch_code' => 'DUMMY-BATCH-' . $nomor,
                    ],
                    [
                        'stock_quantity' => 20,
                        'received_at' => now()->subDays(10),
                        'expired_at' => now()->addMonths(12),
                    ]
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 4. Membuat 10 Customer
            |--------------------------------------------------------------------------
            */

            $customer = [];

            for ($i = 1; $i <= 10; $i++) {
                $nomor = str_pad($i, 2, '0', STR_PAD_LEFT);

                $customer[] = User::updateOrCreate(
                    ['email' => "dummy.customer{$nomor}@example.test"],
                    [
                        'name' => "Customer Dummy {$nomor}",
                        'password' => Hash::make('Customer123!'),
                        'role' => 'customer',
                        'email_verified_at' => now(),
                    ]
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 5. Membuat 10 Alamat Customer
            |--------------------------------------------------------------------------
            */

            $alamat = [];

            foreach ($customer as $index => $user) {
                $nomor = str_pad($index + 1, 2, '0', STR_PAD_LEFT);

                $alamat[] = Address::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'recipient_name' => $user->name,
                        'phone' => '0812345678' . $nomor,
                        'province' => 'Riau',
                        'city' => 'Pekanbaru',
                        'district' => 'Sukajadi',
                        'postal_code' => '28121',
                        'full_address' => "Jl. Contoh Dummy No. {$nomor}, Pekanbaru",
                        'is_default' => true,
                    ]
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 6. Membuat 10 Pesanan
            |--------------------------------------------------------------------------
            */

            $daftarStatus = [
                'pending',
                'processing',
                'packed',
                'shipped',
                'completed',
                'cancelled',
                'pending',
                'processing',
                'shipped',
                'completed',
            ];

            $pesanan = [];

            foreach ($customer as $index => $user) {
                $nomor = str_pad($index + 1, 4, '0', STR_PAD_LEFT);

                $status = $daftarStatus[$index];

                $pesanan[] = Order::updateOrCreate(
                    ['order_number' => 'DEMO-2026-' . $nomor],
                    [
                        'user_id' => $user->id,
                        'total_price' => 0,
                        'status' => $status,
                        'recipient_name' => $alamat[$index]->recipient_name,
                        'phone' => $alamat[$index]->phone,
                        'address' => $alamat[$index]->full_address,
                        'notes' => 'Pesanan dummy untuk pengujian aplikasi.',
                        'courier_name' => in_array($status, ['shipped', 'completed'])
                            ? 'JNE'
                            : null,
                        'tracking_number' => in_array($status, ['shipped', 'completed'])
                            ? 'DUMMYRESI' . $nomor
                            : null,
                    ]
                );
            }


            /*
            |--------------------------------------------------------------------------
            | 7. Membuat 15 Detail Pesanan
            |--------------------------------------------------------------------------
            */

            foreach ($pesanan as $index => $itemPesanan) {

                // Setiap pesanan mendapat minimal 1 produk.
                $produkPertama = $produk[$index];

                $jumlah = 1 + ($index % 3);

                OrderItem::updateOrCreate(
                    [
                        'order_id' => $itemPesanan->id,
                        'product_id' => $produkPertama->id,
                    ],
                    [
                        'product_name' => $produkPertama->name,
                        'price' => $produkPertama->price,
                        'quantity' => $jumlah,
                    ]
                );

                // Lima pesanan pertama mendapat produk tambahan.
                if ($index < 5) {
                    $produkKedua = $produk[$index + 5];

                    OrderItem::updateOrCreate(
                        [
                            'order_id' => $itemPesanan->id,
                            'product_id' => $produkKedua->id,
                        ],
                        [
                            'product_name' => $produkKedua->name,
                            'price' => $produkKedua->price,
                            'quantity' => 1,
                        ]
                    );
                }

                // Hitung total dari seluruh detail pesanan.
                $total = $itemPesanan->items()
                    ->get()
                    ->sum(fn ($detail) => $detail->price * $detail->quantity);

                $itemPesanan->update([
                    'total_price' => $total,
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | 8. Membuat 10 Data Pembayaran
            |--------------------------------------------------------------------------
            */

            foreach ($pesanan as $index => $itemPesanan) {
                $statusPembayaran = match ($itemPesanan->status) {
                    'processing', 'packed', 'shipped', 'completed' => 'paid',
                    'cancelled' => 'rejected',
                    default => $index % 2 === 0
                        ? 'waiting_verification'
                        : 'pending',
                };

                Payment::updateOrCreate(
                    ['order_id' => $itemPesanan->id],
                    [
                        'payment_method' => $index % 2 === 0
                            ? 'bank_transfer'
                            : 'cod',
                        'payment_status' => $statusPembayaran,
                        'amount' => $itemPesanan->total_price,
                        'currency' => 'IDR',
                        'provider' => null,
                        'transaction_reference' => 'DUMMY-PAY-' .
                            str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                        'proof_path' => null,
                        'paid_at' => $statusPembayaran === 'paid'
                            ? now()->subDays($index + 1)
                            : null,
                        'notes' => $statusPembayaran === 'rejected'
                            ? 'Pembayaran dummy ditolak untuk pengujian.'
                            : null,
                        'metadata' => null,
                    ]
                );
            }

        });

        $this->command->info('Berhasil membuat atau memperbarui 100 data dummy Petshop!');
    }
}