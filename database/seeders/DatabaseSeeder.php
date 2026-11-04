<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;
use App\Models\Review;
use App\Models\Order;
use App\Models\PhotoboothBooking;
use App\Models\Ewallet;
use App\Models\Frame;
use App\Models\Sticker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@czenshop.com'],
            [
                'name' => 'Admin CZEN',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Ngantang, Kabupaten Malang, Jawa Timur',
                'city' => 'Malang',
                'postal_code' => '65392',
                'blocked' => false,
            ]
        );

        $user1 = User::firstOrCreate(
            ['email' => 'ainun.naim@gmail.com'],
            [
                'name' => 'Ainun Naim',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'provider' => 'google',
                'phone' => '081234567891',
                'address' => 'Jl. Raya Ngantang No. 45',
                'city' => 'Malang',
                'postal_code' => '65392',
                'blocked' => false,
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'budi.santoso@gmail.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'provider' => 'google',
                'phone' => '081298765432',
                'address' => 'Jl. Soekarno Hatta No. 12',
                'city' => 'Malang',
                'postal_code' => '65141',
                'blocked' => false,
            ]
        );

        $userDemo = User::firstOrCreate(
            ['email' => 'user@czenshop.com'],
            [
                'name' => 'User CZEN',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'phone' => '081333444555',
                'address' => 'Jl. Merdeka No. 10',
                'city' => 'Surabaya',
                'postal_code' => '60111',
                'blocked' => false,
            ]
        );

        // 2. Products
        $products = [
            [
                'id' => 1, 'name' => 'Keramik Foto Mickey', 'img' => '1', 'price' => 10000,
                'detail' => 'Desain Mickey Mouse klasik yang timeless, dibuat dengan teknik sablon premium di atas keramik berkualitas. Cocok untuk hadiah atau koleksi pribadi.',
                'weight' => '400g', 'dimension' => '10cm x 5cm', 'color' => 'Hitam & Putih Klasik',
                'appearance' => 'Glossy finish dengan warna tajam dan tahan lama', 'material' => 'Keramik porselen grade A',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 25, 'Hitam' => 20, 'Merah' => 15, 'Biru' => 15],
                'solds' => ['Putih' => 8, 'Hitam' => 5, 'Merah' => 3, 'Biru' => 2],
            ],
            [
                'id' => 2, 'name' => 'Keramik Foto Baju', 'img' => '2', 'price' => 10000,
                'detail' => 'Desain kaos stylish yang cocok untuk pecinta fashion. Dibuat dengan teknik cetak digital resolusi tinggi di atas keramik.',
                'weight' => '380g', 'dimension' => '10cm x 5cm', 'color' => 'Multi-warna Cerah',
                'appearance' => 'Permukaan glossy dengan detail tajam', 'material' => 'Keramik stoneware premium',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 30, 'Hitam' => 20, 'Merah' => 10, 'Biru' => 10],
                'solds' => ['Putih' => 4, 'Hitam' => 6, 'Merah' => 2, 'Biru' => 1],
            ],
            [
                'id' => 3, 'name' => 'Keramik Foto Buah', 'img' => '3', 'price' => 10000,
                'detail' => 'Desain buah segar penuh warna yang mencerahkan ruangan. Dibuat handmade dengan teknik sablon berkualitas.',
                'weight' => '390g', 'dimension' => '10cm x 5cm', 'color' => 'Merah & Hijau segar',
                'appearance' => 'Finishing glossy, warna vibrant tahan pudar', 'material' => 'Keramik porselen grade A',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 20, 'Hitam' => 15, 'Merah' => 15, 'Biru' => 10],
                'solds' => ['Putih' => 5, 'Hitam' => 2, 'Merah' => 4, 'Biru' => 1],
            ],
            [
                'id' => 4, 'name' => 'Mickey Pantai', 'img' => '4', 'price' => 10000,
                'detail' => 'Mickey Mouse edisi liburan pantai dengan nuansa tropis yang ceria. Cocok untuk dekorasi ruang santai atau kamar anak.',
                'weight' => '400g', 'dimension' => '10cm x 5cm', 'color' => 'Kuning & Biru Tropis',
                'appearance' => 'Glossy finish, tahan air dan sinar UV', 'material' => 'Keramik dolomit premium',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 25, 'Hitam' => 15, 'Merah' => 10, 'Biru' => 20],
                'solds' => ['Putih' => 10, 'Hitam' => 4, 'Merah' => 1, 'Biru' => 7],
            ],
            [
                'id' => 5, 'name' => 'Keramik Doll', 'img' => '5', 'price' => 10000,
                'detail' => 'Desain boneka teddy bear yang menggemaskan, dibuat dengan teknik sablon khusus agar detail bulu terlihat hidup.',
                'weight' => '370g', 'dimension' => '10cm x 5cm', 'color' => 'Coklat Lembut',
                'appearance' => 'Tekstur glossy lembut, warna earth-tone hangat', 'material' => 'Keramik stoneware premium',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 15, 'Hitam' => 10, 'Merah' => 10, 'Biru' => 10],
                'solds' => ['Putih' => 3, 'Hitam' => 1, 'Merah' => 2, 'Biru' => 1],
            ],
            [
                'id' => 6, 'name' => 'Keramik Foto Happy Time', 'img' => '6', 'price' => 10000,
                'detail' => 'Desain perayaan penuh keceriaan dengan pita dan confetti. Sempurna untuk hadiah ulang tahun atau momen spesial.',
                'weight' => '385g', 'dimension' => '10cm x 5cm', 'color' => 'Pink & Gold Ceria',
                'appearance' => 'Glossy premium dengan aksen metalik gold', 'material' => 'Keramik porselen grade A',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 20, 'Hitam' => 10, 'Merah' => 15, 'Biru' => 10],
                'solds' => ['Putih' => 7, 'Hitam' => 3, 'Merah' => 5, 'Biru' => 2],
            ],
            [
                'id' => 7, 'name' => 'Keramik Foto Sweet Bee', 'img' => '7', 'price' => 10000,
                'detail' => 'Desain lebah lucu dengan sentuhan warna pastel yang menggemaskan. Cocok untuk dekorasi kamar anak atau nursery.',
                'weight' => '375g', 'dimension' => '10cm x 5cm', 'color' => 'Kuning Pastel & Hitam',
                'appearance' => 'Matte-soft finish, aman untuk anak', 'material' => 'Keramik dolomit ringan',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 18, 'Hitam' => 12, 'Merah' => 10, 'Biru' => 10],
                'solds' => ['Putih' => 6, 'Hitam' => 2, 'Merah' => 1, 'Biru' => 3],
            ],
            [
                'id' => 8, 'name' => 'Keramik Foto Koala', 'img' => '8', 'price' => 10000,
                'detail' => 'Desain koala Australia yang menggemaskan dengan pose santai. Dibuat dengan teknik cetak presisi tinggi di atas keramik.',
                'weight' => '395g', 'dimension' => '10cm x 5cm', 'color' => 'Abu-abu Natural',
                'appearance' => 'Permukaan glossy dengan efek bulu halus', 'material' => 'Keramik porselen grade A',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 20, 'Hitam' => 15, 'Merah' => 10, 'Biru' => 10],
                'solds' => ['Putih' => 5, 'Hitam' => 3, 'Merah' => 1, 'Biru' => 2],
            ],
            [
                'id' => 9, 'name' => 'Keramik Foto Bunga', 'img' => '9', 'price' => 10000,
                'detail' => 'Desain rangkaian bunga garden yang elegan dan timeless. Dibuat dengan teknik sablon premium warna-warni.',
                'weight' => '390g', 'dimension' => '10cm x 5cm', 'color' => 'Multi-warna Floral',
                'appearance' => 'Glossy vibrant, tahan lama tidak pudar', 'material' => 'Keramik porselen grade A',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 25, 'Hitam' => 10, 'Merah' => 20, 'Biru' => 10],
                'solds' => ['Putih' => 9, 'Hitam' => 2, 'Merah' => 8, 'Biru' => 3],
            ],
            [
                'id' => 10, 'name' => 'Keramik Foto Sunset', 'img' => '10', 'price' => 10000,
                'detail' => 'Desain pemandangan matahari terbenam yang dramatis dan hangat. Cocok untuk menciptakan atmosfer cozy di ruangan Anda.',
                'weight' => '400g', 'dimension' => '10cm x 5cm', 'color' => 'Orange & Ungu Senja',
                'appearance' => 'Glossy premium dengan gradasi warna halus', 'material' => 'Keramik stoneware premium',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 30, 'Hitam' => 15, 'Merah' => 15, 'Biru' => 10],
                'solds' => ['Putih' => 12, 'Hitam' => 4, 'Merah' => 6, 'Biru' => 3],
            ],
            [
                'id' => 11, 'name' => 'Keramik Foto Anjing', 'img' => '11', 'price' => 10000,
                'detail' => 'Desain anjing lucu yang menggemaskan untuk pecinta hewan. Dibuat dengan teknik cetak digital berkualitas tinggi.',
                'weight' => '385g', 'dimension' => '10cm x 5cm', 'color' => 'Coklat & Krem',
                'appearance' => 'Matte finish dengan detail bulu natural', 'material' => 'Keramik dolomit ringan',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 20, 'Hitam' => 15, 'Merah' => 10, 'Biru' => 10],
                'solds' => ['Putih' => 7, 'Hitam' => 5, 'Merah' => 2, 'Biru' => 2],
            ],
            [
                'id' => 12, 'name' => 'Keramik Foto Kelinci', 'img' => '12', 'price' => 10000,
                'detail' => 'Desain kelinci imut dengan pose menggemaskan. Sempurna untuk hadiah Paskah atau dekorasi kamar anak.',
                'weight' => '375g', 'dimension' => '10cm x 5cm', 'color' => 'Putih & Pink Soft',
                'appearance' => 'Glossy soft finish, warna pastel menenangkan', 'material' => 'Keramik porselen grade A',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 22, 'Hitam' => 10, 'Merah' => 12, 'Biru' => 10],
                'solds' => ['Putih' => 8, 'Hitam' => 2, 'Merah' => 4, 'Biru' => 1],
            ],
            [
                'id' => 13, 'name' => 'Keramik Foto Burung', 'img' => '13', 'price' => 10000,
                'detail' => 'Desain burung cantik dengan detail bulu yang hidup. Dibuat handmade dengan teknik sablon presisi.',
                'weight' => '380g', 'dimension' => '10cm x 5cm', 'color' => 'Biru & Kuning Cerah',
                'appearance' => 'Glossy finish dengan detail tajam', 'material' => 'Keramik stoneware premium',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 15, 'Hitam' => 10, 'Merah' => 10, 'Biru' => 15],
                'solds' => ['Putih' => 4, 'Hitam' => 1, 'Merah' => 2, 'Biru' => 5],
            ],
            [
                'id' => 14, 'name' => 'Keramik Foto Bintang', 'img' => '14', 'price' => 10000,
                'detail' => 'Desain bintang malam yang magis dengan sentuhan glitter. Sempurna untuk dekorasi kamar tidur dengan tema langit.',
                'weight' => '390g', 'dimension' => '10cm x 5cm', 'color' => 'Gold & Navy',
                'appearance' => 'Glossy dengan efek shimmer bintang', 'material' => 'Keramik porselen grade A',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 25, 'Hitam' => 20, 'Merah' => 10, 'Biru' => 15],
                'solds' => ['Putih' => 6, 'Hitam' => 7, 'Merah' => 2, 'Biru' => 4],
            ],
            [
                'id' => 15, 'name' => 'Keramik Foto Hati', 'img' => '15', 'price' => 10000,
                'detail' => 'Desain hati romantis dengan warna-warna love yang hangat. Cocok untuk hadiah Valentine atau anniversary.',
                'weight' => '370g', 'dimension' => '10cm x 5cm', 'color' => 'Merah & Pink Romantis',
                'appearance' => 'Glossy premium, warna love yang dalam', 'material' => 'Keramik dolomit premium',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 20, 'Hitam' => 10, 'Merah' => 25, 'Biru' => 10],
                'solds' => ['Putih' => 5, 'Hitam' => 1, 'Merah' => 11, 'Biru' => 2],
            ],
            [
                'id' => 16, 'name' => 'Keramik Foto Bulan', 'img' => '16', 'price' => 10000,
                'detail' => 'Desain bulan purnama yang dramatis dengan latar langit malam. Menciptakan suasana tenang dan misterius.',
                'weight' => '395g', 'dimension' => '10cm x 5cm', 'color' => 'Silver & Dark Blue',
                'appearance' => 'Matte-soft dengan efek moonlight', 'material' => 'Keramik stoneware premium',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 18, 'Hitam' => 18, 'Merah' => 10, 'Biru' => 15],
                'solds' => ['Putih' => 4, 'Hitam' => 6, 'Merah' => 1, 'Biru' => 5],
            ],
            [
                'id' => 17, 'name' => 'Keramik Foto Matahari', 'img' => '17', 'price' => 10000,
                'detail' => 'Desain matahari ceria dengan sinar yang hangat. Memberikan energi positif untuk ruangan Anda.',
                'weight' => '385g', 'dimension' => '10cm x 5cm', 'color' => 'Kuning & Orange Terang',
                'appearance' => 'Glossy vibrant, tahan pudar di bawah sinar', 'material' => 'Keramik porselen grade A',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 20, 'Hitam' => 10, 'Merah' => 15, 'Biru' => 10],
                'solds' => ['Putih' => 5, 'Hitam' => 2, 'Merah' => 4, 'Biru' => 2],
            ],
            [
                'id' => 18, 'name' => 'Keramik Foto Awan', 'img' => '18', 'price' => 10000,
                'detail' => 'Desain awan fluffy dengan nuansa langit yang menenangkan. Cocok untuk menciptakan atmosfer dreamy di ruangan.',
                'weight' => '375g', 'dimension' => '10cm x 5cm', 'color' => 'Putih & Biru Langit',
                'appearance' => 'Soft matte finish, warna calming', 'material' => 'Keramik dolomit ringan',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 22, 'Hitam' => 10, 'Merah' => 10, 'Biru' => 18],
                'solds' => ['Putih' => 6, 'Hitam' => 1, 'Merah' => 2, 'Biru' => 6],
            ],
            [
                'id' => 19, 'name' => 'Keramik Foto Pohon', 'img' => '19', 'price' => 10000,
                'detail' => 'Desain pohon dengan dedaunan hijau yang menyegarkan. Membawa nuansa alam ke dalam ruangan Anda.',
                'weight' => '390g', 'dimension' => '10cm x 5cm', 'color' => 'Hijau Natural',
                'appearance' => 'Glossy natural, warna earthy tone', 'material' => 'Keramik stoneware premium',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 15, 'Hitam' => 12, 'Merah' => 10, 'Biru' => 10],
                'solds' => ['Putih' => 4, 'Hitam' => 3, 'Merah' => 1, 'Biru' => 2],
            ],
            [
                'id' => 20, 'name' => 'Keramik Foto Ikan', 'img' => '20', 'price' => 10000,
                'detail' => 'Desain ikan koi yang elegan dengan gerakan air yang mengalir. Simbol keberuntungan dan kemakmuran.',
                'weight' => '400g', 'dimension' => '10cm x 5cm', 'color' => 'Orange & Putih Koi',
                'appearance' => 'Glossy premium dengan efek sisik metalik', 'material' => 'Keramik porselen grade A',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 20, 'Hitam' => 10, 'Merah' => 15, 'Biru' => 10],
                'solds' => ['Putih' => 7, 'Hitam' => 2, 'Merah' => 5, 'Biru' => 1],
            ],
            [
                'id' => 21, 'name' => 'Keramik Foto Gajah', 'img' => '21', 'price' => 10000,
                'detail' => 'Desain gajah yang bijaksana dengan sentuhan etnik. Simbol kekuatan dan kebijaksanaan untuk dekorasi rumah.',
                'weight' => '410g', 'dimension' => '10cm x 5cm', 'color' => 'Abu-abu Etnik',
                'appearance' => 'Matte finish dengan tekstur alami', 'material' => 'Keramik stoneware premium',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 15, 'Hitam' => 15, 'Merah' => 10, 'Biru' => 10],
                'solds' => ['Putih' => 3, 'Hitam' => 4, 'Merah' => 1, 'Biru' => 1],
            ],
            [
                'id' => 22, 'name' => 'Keramik Foto Penguin', 'img' => '22', 'price' => 10000,
                'detail' => 'Desain penguin lucu dari kutub selatan yang menggemaskan. Cocok untuk koleksi hewan atau hadiah unik.',
                'weight' => '380g', 'dimension' => '10cm x 5cm', 'color' => 'Hitam & Putih Kontras',
                'appearance' => 'Glossy finish dengan detail tajam', 'material' => 'Keramik dolomit ringan',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 20, 'Hitam' => 20, 'Merah' => 10, 'Biru' => 10],
                'solds' => ['Putih' => 6, 'Hitam' => 8, 'Merah' => 1, 'Biru' => 2],
            ],
            [
                'id' => 23, 'name' => 'Keramik Foto Lumba', 'img' => '23', 'price' => 10000,
                'detail' => 'Desain lumba-lumba yang ceria melompat di lautan. Simbol kebebasan dan keceriaan untuk ruangan Anda.',
                'weight' => '395g', 'dimension' => '10cm x 5cm', 'color' => 'Biru Laut & Silver',
                'appearance' => 'Glossy premium dengan efek ombak', 'material' => 'Keramik porselen grade A',
                'colors' => ['Putih', 'Hitam', 'Merah', 'Biru'],
                'stocks' => ['Putih' => 25, 'Hitam' => 10, 'Merah' => 10, 'Biru' => 20],
                'solds' => ['Putih' => 8, 'Hitam' => 2, 'Merah' => 3, 'Biru' => 7],
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['id' => $p['id']], $p);
        }

        // 3. Reviews
        $reviews = [
            [
                'id' => 'rev-001',
                'user_id' => $user1->id,
                'name' => 'Sarah',
                'email' => 'sarah@example.com',
                'rating' => 4,
                'text' => 'Mantap, lengkap',
                'date' => now()->subDays(5),
            ],
            [
                'id' => 'rev-002',
                'user_id' => $user2->id,
                'name' => 'Joong',
                'email' => 'joong@example.com',
                'rating' => 5,
                'text' => 'Nice',
                'date' => now()->subDays(3),
            ],
            [
                'id' => 'rev-003',
                'user_id' => $userDemo->id,
                'name' => 'Prim',
                'email' => 'prim@example.com',
                'rating' => 4,
                'text' => 'Looks very natural is awesome',
                'date' => now()->subDays(2),
            ],
        ];

        foreach ($reviews as $rev) {
            Review::updateOrCreate(['id' => $rev['id']], $rev);
        }

        // 4. Sample Orders
        Order::updateOrCreate(
            ['id' => 'ORD-CZ2026A1'],
            [
                'user_id' => $user1->id,
                'email' => 'ainun.naim@gmail.com',
                'contact' => 'ainun.naim@gmail.com',
                'phone' => '081234567891',
                'first_name' => 'Ainun',
                'last_name' => 'Naim',
                'address' => 'Jl. Raya Ngantang No. 45',
                'city' => 'Malang',
                'province' => 'Jawa Timur',
                'postal' => '65392',
                'shipping_method' => 'Standard Shipping',
                'shipping_cost' => 0,
                'payment_method' => 'QRIS',
                'status' => 'Paid',
                'items' => [
                    ['id' => 1, 'name' => 'Keramik Foto Mickey', 'img' => '1', 'price' => 10000, 'qty' => 2, 'color' => 'Putih', 'sub' => 20000],
                    ['id' => 4, 'name' => 'Mickey Pantai', 'img' => '4', 'price' => 10000, 'qty' => 1, 'color' => 'Biru', 'sub' => 10000],
                ],
                'subtotal' => 30000,
                'total' => 30000,
                'created_at' => now()->subDays(1),
            ]
        );

        Order::updateOrCreate(
            ['id' => 'ORD-CZ2026B2'],
            [
                'user_id' => $user2->id,
                'email' => 'budi.santoso@gmail.com',
                'contact' => 'budi.santoso@gmail.com',
                'phone' => '081298765432',
                'first_name' => 'Budi',
                'last_name' => 'Santoso',
                'address' => 'Jl. Soekarno Hatta No. 12',
                'city' => 'Malang',
                'province' => 'Jawa Timur',
                'postal' => '65141',
                'shipping_method' => 'Express Shipping',
                'shipping_cost' => 15000,
                'payment_method' => 'Credit Card',
                'card_last' => '4242',
                'status' => 'Paid',
                'items' => [
                    ['id' => 10, 'name' => 'Keramik Foto Sunset', 'img' => '10', 'price' => 10000, 'qty' => 1, 'color' => 'Hitam', 'sub' => 10000],
                ],
                'subtotal' => 10000,
                'total' => 25000,
                'created_at' => now()->subHours(8),
            ]
        );

        // 5. Photobooth Bookings
        PhotoboothBooking::updateOrCreate(
            ['id' => 'PB-SESSION01'],
            [
                'user_id' => $user1->id,
                'name' => 'Ainun Naim',
                'email' => 'ainun.naim@gmail.com',
                'phone' => '081234567891',
                'date' => now()->format('Y-m-d'),
                'time' => '10:30',
                'package' => '4-Strip Y2K Edition',
                'status' => 'confirmed',
                'notes' => 'Sesi foto wisuda & kenang-kenangan.',
            ]
        );

        // 6. E-Wallet
        Ewallet::updateOrCreate(
            ['id' => 1],
            [
                'balance' => 30000,
                'transactions' => [
                    [
                        'id' => 'TRX-INIT01',
                        'amount' => 30000,
                        'method' => 'QRIS',
                        'date' => now()->subDays(1)->toISOString(),
                        'desc' => 'Pembayaran Order ORD-CZ2026A1'
                    ]
                ],
            ]
        );

        $this->call(FrameAssetSeeder::class);
    }
}
