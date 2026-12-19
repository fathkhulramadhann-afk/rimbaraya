<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin Rimba Raya', 'email' => 'admin@rimbaraya.test', 'password' => 'password', 'is_admin' => true]);
        User::create(['name' => 'Pendaki Demo', 'email' => 'user@rimbaraya.test', 'password' => 'password']);

        // [nama, harga, stok, deskripsi]
        $catalog = [
            'Tenda & Shelter' => [
                ['Tenda Dome 2 Orang', 650000, 14, 'Tenda double layer tahan hujan, rangka fiberglass, mudah dipasang. Cocok untuk pendakian 2D1N.'],
                ['Tenda Dome 4 Orang', 1150000, 8, 'Kapasitas keluarga atau tim kecil dengan vestibule luas untuk menyimpan carrier.'],
                ['Flysheet Tarp 3x4', 185000, 25, 'Tarp ripstop ringan sebagai shelter darurat atau peneduh area masak.'],
            ],
            'Tas & Carrier' => [
                ['Carrier 60L', 780000, 10, 'Carrier dengan back system adjustable, rain cover, dan banyak kantong akses cepat.'],
                ['Daypack 25L', 320000, 18, 'Tas harian untuk tracking singkat, ringan dan nyaman dengan hydration sleeve.'],
            ],
            'Perlengkapan Camping' => [
                ['Kompor Portable Gas', 145000, 30, 'Kompor lipat ringkas dengan pemantik otomatis, hemat gas, cocok untuk mendaki.'],
                ['Nesting Set Aluminium', 175000, 20, 'Satu set panci, wajan, dan gelas yang bisa ditumpuk hemat ruang.'],
                ['Sleeping Bag Polar', 260000, 16, 'Hangat hingga suhu 5°C, bahan polar lembut, dilengkapi kantong kompresi.'],
                ['Matras Gulung', 95000, 35, 'Matras foam ringan sebagai alas tidur penahan dingin dari tanah.'],
                ['Headlamp LED Rechargeable', 135000, 28, 'Lampu kepala 3 mode terang, baterai isi ulang USB-C, tahan cipratan air.'],
            ],
            'Pakaian & Sepatu' => [
                ['Jaket Gunung Windproof', 480000, 12, 'Jaket tahan angin dan gerimis, ringan, bisa dilipat ke dalam kantongnya.'],
                ['Sepatu Hiking Waterproof', 890000, 9, 'Sol grip tinggi, bagian atas waterproof, nyaman untuk medan basah dan berbatu.'],
            ],
            'Minuman Energi' => [
                ['Isotonik Elektrolit 500ml', 12000, 120, 'Minuman isotonik pengganti ion tubuh setelah aktivitas berat.'],
                ['Energy Drink Sachet (10 pcs)', 45000, 60, 'Serbuk minuman energi dengan vitamin B kompleks, praktis dibawa naik gunung.'],
                ['BCAA Drink 330ml', 18000, 80, 'Minuman asam amino BCAA untuk membantu pemulihan otot setelah latihan.'],
                ['Energy Gel Sachet', 15000, 90, 'Gel karbohidrat cepat serap, penambah tenaga saat pendakian atau lari trail.'],
            ],
            'Makanan Protein' => [
                ['Protein Bar Cokelat Almond', 28000, 70, 'Protein bar 15 g protein per batang, tanpa pengawet, cocok untuk bekal pendakian.'],
                ['Whey Protein 1 kg', 420000, 15, 'Whey protein isolat rasa cokelat, 24 g protein per sajian untuk pemulihan otot.'],
                ['Beef Jerky 100g', 55000, 45, 'Dendeng sapi pedas manis, tinggi protein dan awet untuk perjalanan jauh.'],
                ['Trail Mix Kacang 250g', 48000, 50, 'Campuran kacang, kismis, dan biji-bijian sebagai camilan berenergi.'],
                ['Oat Instan Protein (8 sachet)', 62000, 40, 'Sarapan oat instan seduh air panas dengan tambahan protein.'],
            ],
        ];

        foreach ($catalog as $categoryName => $products) {
            $category = Category::create(['name' => $categoryName, 'slug' => Str::slug($categoryName)]);
            foreach ($products as [$name, $price, $stock, $description]) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                ]);
            }
        }

        Voucher::create(['code' => 'RIMBA10', 'type' => 'percent', 'value' => 10, 'min_purchase' => 100000, 'quota' => 100, 'expires_at' => now()->addYear()]);
        Voucher::create(['code' => 'TREKKING25K', 'type' => 'fixed', 'value' => 25000, 'min_purchase' => 150000, 'quota' => 50, 'expires_at' => now()->addMonths(6)]);
    }
}
