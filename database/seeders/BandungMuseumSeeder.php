<?php

namespace Database\Seeders;

use App\Models\Museum;
use App\Models\MuseumGallery;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class BandungMuseumSeeder extends Seeder
{
    public function run(): void
    {
        $closed = ['closed' => true, 'sessions' => []];
        $open = fn (string $o, string $c): array => [
            'closed' => false,
            'sessions' => [['open' => $o, 'close' => $c]],
        ];
        $split = fn (string $o1, string $c1, string $o2, string $c2): array => [
            'closed' => false,
            'sessions' => [
                ['open' => $o1, 'close' => $c1],
                ['open' => $o2, 'close' => $c2],
            ],
        ];

        $museums = [
            [
                'match' => ['Museum Barli'],
                'data' => [
                    'name' => 'Museum Barli',
                    'category' => 'seni',
                    'status' => 'active',
                    'address' => 'Jl. Prof. Dr. Sutami No.91, Sukarasa, Kec. Sukasari, Kota Bandung, Jawa Barat 40152',
                    'description' => 'Museum yang menampilkan koleksi pribadi berupa lukisan dan patung karya seniman lokal, sering digunakan juga untuk kegiatan seni, dan dilengkapi dengan ruang santai.',
                    'image' => 'museums/museum-barli.jpg',
                    'opening_time' => '10:00:00',
                    'closing_time' => '17:00:00',
                    'facilities' => ['Area parkir', 'Toilet', 'Ruang pameran', 'Kafe', 'Restoran'],
                    'operational_hours' => [
                        'senin' => $open('10:00', '17:00'),
                        'selasa' => $open('10:00', '17:00'),
                        'rabu' => $open('10:00', '17:00'),
                        'kamis' => $open('10:00', '17:00'),
                        'jumat' => $open('10:00', '17:00'),
                        'sabtu' => $open('10:00', '17:00'),
                        'minggu' => $open('10:00', '17:00'),
                    ],
                ],
                'tickets' => [
                    ['ticket_name' => 'Dewasa', 'price' => 20000, 'slot' => 100],
                    ['ticket_name' => 'Anak-anak', 'price' => 10000, 'slot' => 100],
                ],
            ],
            [
                'match' => ['Museum Geologi', 'Museum Geologi Bandung'],
                'data' => [
                    'name' => 'Museum Geologi Bandung',
                    'category' => 'alam',
                    'status' => 'active',
                    'address' => 'Jl. Diponegoro No.57, Cihaur Geulis, Kec. Cibeunying Kaler, Kota Bandung, Jawa Barat 40122',
                    'description' => 'Museum peninggalan tahun 1928 yang memamerkan koleksi batuan, mineral, serta fosil vertebrata prasejarah seperti dinosaurus dan manusia purba.',
                    'image' => 'museums/museum-geologi.jpg',
                    'opening_time' => '09:00:00',
                    'closing_time' => '16:00:00',
                    'facilities' => ['Area parkir', 'Mushola', 'Toilet', 'Ruang auditorium', 'Toko suvenir', 'Layanan pemandu'],
                    'operational_hours' => [
                        'senin' => $open('09:00', '16:00'),
                        'selasa' => $open('09:00', '16:00'),
                        'rabu' => $open('09:00', '16:00'),
                        'kamis' => $open('09:00', '16:00'),
                        'jumat' => $closed,
                        'sabtu' => $open('09:00', '14:00'),
                        'minggu' => $open('09:00', '14:00'),
                    ],
                ],
                'tickets' => [
                    ['ticket_name' => 'Dewasa', 'price' => 25000, 'slot' => 100],
                    ['ticket_name' => 'Pelajar', 'price' => 15000, 'slot' => 100],
                ],
            ],
            [
                'match' => ['Museum Konferensi Asia Afrika'],
                'data' => [
                    'name' => 'Museum Konferensi Asia Afrika',
                    'category' => 'museum',
                    'status' => 'active',
                    'address' => 'Jl. Asia Afrika No.65, Braga, Kec. Sumur Bandung, Kota Bandung, Jawa Barat 40111',
                    'description' => 'Museum bersejarah yang didedikasikan untuk memperingati Konferensi Bandung tahun 1955 antara negara-negara Afrika dan Asia yang baru merdeka.',
                    'image' => 'museums/museum-konferensi-asia-afrika.jpg',
                    'opening_time' => '09:00:00',
                    'closing_time' => '15:30:00',
                    'facilities' => ['Ruang pameran tetap', 'Perpustakaan', 'Ruang audio visual', 'Toilet', 'Mushola', 'Area parkir'],
                    'operational_hours' => [
                        'senin' => $split('09:00', '12:00', '13:00', '15:00'),
                        'selasa' => $split('09:00', '12:00', '13:00', '15:00'),
                        'rabu' => $split('09:00', '12:00', '13:00', '15:00'),
                        'kamis' => $split('09:00', '12:00', '13:00', '15:00'),
                        'jumat' => $split('09:00', '11:30', '13:30', '15:30'),
                        'sabtu' => $closed,
                        'minggu' => $closed,
                    ],
                ],
                'tickets' => [
                    ['ticket_name' => 'Umum', 'price' => 15000, 'slot' => 100],
                    ['ticket_name' => 'Mahasiswa', 'price' => 10000, 'slot' => 50],
                ],
            ],
            [
                'match' => ['Museum Pendidikan Nasional Universitas Pendidikan Indonesia'],
                'data' => [
                    'name' => 'Museum Pendidikan Nasional Universitas Pendidikan Indonesia',
                    'category' => 'museum',
                    'status' => 'active',
                    'address' => 'Jl. Dr. Setiabudi No.229, Isola, Kec. Sukasari, Kota Bandung, Jawa Barat 40154',
                    'description' => 'Museum pendidikan kontemporer yang mendokumentasikan serta memamerkan perkembangan metode pembelajaran sejak masa prasejarah, era kolonial, hingga pendidikan modern.',
                    'image' => 'museums/museum-pendidikan-nasional-upi.jpg',
                    'opening_time' => '08:00:00',
                    'closing_time' => '15:00:00',
                    'facilities' => ['Ruang teater', 'Kafe', 'Area parkir', 'Toilet', 'Taman', 'Mushola'],
                    'operational_hours' => [
                        'senin' => $open('08:00', '15:00'),
                        'selasa' => $open('08:00', '15:00'),
                        'rabu' => $open('08:00', '15:00'),
                        'kamis' => $open('08:00', '15:00'),
                        'jumat' => $open('08:00', '15:00'),
                        'sabtu' => $closed,
                        'minggu' => $closed,
                    ],
                ],
                'tickets' => [
                    ['ticket_name' => 'Umum', 'price' => 15000, 'slot' => 100],
                    ['ticket_name' => 'Pelajar / Mahasiswa', 'price' => 10000, 'slot' => 100],
                ],
            ],
            [
                'match' => ['Museum Pos Indonesia'],
                'data' => [
                    'name' => 'Museum Pos Indonesia',
                    'category' => 'museum',
                    'status' => 'active',
                    'address' => 'Jl. Cilaki No.73, Citarum, Kec. Bandung Wetan, Kota Bandung, Jawa Barat 40115',
                    'description' => 'Museum yang mengulas sejarah pos, telekomunikasi, sarana pengiriman masa lalu di Indonesia, lengkap dengan koleksi transportasi pos dan berbagai prangko kuno.',
                    'image' => 'museums/museum-pos-indonesia.jpg',
                    'opening_time' => '09:00:00',
                    'closing_time' => '15:00:00',
                    'facilities' => ['Area parkir', 'Toilet', 'Ruang pameran koleksi', 'Pemandu museum'],
                    'operational_hours' => [
                        'senin' => $open('09:00', '15:00'),
                        'selasa' => $open('09:00', '15:00'),
                        'rabu' => $open('09:00', '15:00'),
                        'kamis' => $open('09:00', '15:00'),
                        'jumat' => $open('09:00', '15:00'),
                        'sabtu' => $open('09:00', '13:00'),
                        'minggu' => $closed,
                    ],
                ],
                'tickets' => [
                    ['ticket_name' => 'Umum', 'price' => 0, 'slot' => 100],
                ],
            ],
            [
                'match' => ['Museum Gedung Sate'],
                'data' => [
                    'name' => 'Museum Gedung Sate',
                    'category' => 'museum',
                    'status' => 'active',
                    'address' => '3JW9+XM5, Citarum, Kec. Bandung Wetan, Kota Bandung, Jawa Barat 40115 (Kompleks Gedung Sate)',
                    'description' => 'Museum modern berkonsep "Smart Museum" yang menceritakan sejarah awal mula pembangunan hingga fungsi arsitektur Gedung Sate secara interaktif.',
                    'image' => 'museums/museum-gedung-sate.jpg',
                    'opening_time' => '09:30:00',
                    'closing_time' => '16:00:00',
                    'facilities' => ['Instalasi digital interaktif', 'Teater audio visual', 'Kacamata Virtual Reality (VR)', 'Toilet', 'Mushola', 'Area parkir pengunjung'],
                    'operational_hours' => [
                        'senin' => $closed,
                        'selasa' => $open('09:30', '16:00'),
                        'rabu' => $open('09:30', '16:00'),
                        'kamis' => $open('09:30', '16:00'),
                        'jumat' => $open('09:30', '16:00'),
                        'sabtu' => $open('09:30', '16:00'),
                        'minggu' => $open('09:30', '16:00'),
                    ],
                ],
                'tickets' => [
                    ['ticket_name' => 'Umum', 'price' => 5000, 'slot' => 150],
                ],
            ],
            [
                'match' => ['Museum Sri Baduga'],
                'data' => [
                    'name' => 'Museum Sri Baduga',
                    'category' => 'budaya',
                    'status' => 'renovation',
                    'address' => 'Jl. BKR No.185, Pelindung Hewan, Kec. Astanaanyar, Kota Bandung, Jawa Barat 40243',
                    'description' => 'Museum negeri provinsi yang menampilkan beragam koleksi mulai dari sejarah lokal, etnografi, peninggalan arkeologi, koin numismatik, hingga karya seni rupa lokal. Saat ini sedang Tutup Sementara (Temporarily Closed).',
                    'image' => 'museums/museum-sri-baduga.jpg',
                    'opening_time' => '08:00:00',
                    'closing_time' => '16:00:00',
                    'facilities' => ['Ruang auditorium', 'Toilet', 'Mushola', 'Taman luar yang luas', 'Area parkir'],
                    'operational_hours' => [
                        'senin' => $closed,
                        'selasa' => $closed,
                        'rabu' => $closed,
                        'kamis' => $closed,
                        'jumat' => $closed,
                        'sabtu' => $closed,
                        'minggu' => $closed,
                    ],
                ],
                'tickets' => [
                    ['ticket_name' => 'Dewasa', 'price' => 5000, 'slot' => 100],
                    ['ticket_name' => 'Pelajar', 'price' => 3000, 'slot' => 100],
                ],
            ],
            [
                'match' => ['Museum Mandala Wangsit Siliwangi'],
                'data' => [
                    'name' => 'Museum Mandala Wangsit Siliwangi',
                    'category' => 'museum',
                    'status' => 'active',
                    'address' => 'Jl. Lembong No.38, Braga, Kec. Sumur Bandung, Kota Bandung, Jawa Barat 40111',
                    'description' => 'Galeri pajangan indoor dan outdoor yang memperlihatkan saksi perjuangan prajurit berupa senjata, kendaraan lapis baja, serta artileri yang digunakan oleh angkatan bersenjata.',
                    'image' => 'museums/museum-mandala-wangsit-siliwangi.jpg',
                    'opening_time' => '08:00:00',
                    'closing_time' => '14:30:00',
                    'facilities' => ['Area parkir', 'Ruang pameran senjata', 'Diorama', 'Mushola', 'Toilet'],
                    'operational_hours' => [
                        'senin' => $open('08:00', '14:30'),
                        'selasa' => $open('08:00', '14:30'),
                        'rabu' => $open('08:00', '14:30'),
                        'kamis' => $open('08:00', '14:30'),
                        'jumat' => $open('13:00', '14:30'),
                        'sabtu' => $open('08:00', '14:30'),
                        'minggu' => $open('08:00', '14:30'),
                    ],
                ],
                'tickets' => [
                    ['ticket_name' => 'Umum', 'price' => 10000, 'slot' => 100],
                ],
            ],
            [
                'match' => ['Museum Kota Bandung'],
                'data' => [
                    'name' => 'Museum Kota Bandung',
                    'category' => 'museum',
                    'status' => 'active',
                    'address' => 'Jl. Aceh No.47, Babakan Ciamis, Kec. Sumur Bandung, Kota Bandung, Jawa Barat 40117',
                    'description' => 'Tempat yang mendokumentasikan lintasan dan catatan sejarah Kota Bandung dari masa awal terbentuknya pemukiman hingga perkembangannya menjadi kota metropolis.',
                    'image' => 'museums/museum-kota-bandung.jpg',
                    'opening_time' => '10:00:00',
                    'closing_time' => '15:00:00',
                    'facilities' => ['Area parkir', 'Ruang pamer benda historis', 'Toilet', 'Fasilitas akses ramah disabilitas (ram)'],
                    'operational_hours' => [
                        'senin' => $closed,
                        'selasa' => $open('10:00', '15:00'),
                        'rabu' => $open('10:00', '15:00'),
                        'kamis' => $open('10:00', '15:00'),
                        'jumat' => $open('10:00', '15:00'),
                        'sabtu' => $open('10:00', '15:00'),
                        'minggu' => $open('10:00', '15:00'),
                    ],
                ],
                'tickets' => [
                    ['ticket_name' => 'Umum', 'price' => 0, 'slot' => 100],
                ],
            ],
            [
                'match' => ['Museum Sejarah Tionghoa'],
                'data' => [
                    'name' => 'Museum Sejarah Tionghoa',
                    'category' => 'budaya',
                    'status' => 'active',
                    'address' => 'Jl. Nana Rohana No.37, Wr. Muncang, Kec. Bandung Kulon, Kota Bandung, Jawa Barat 40211',
                    'description' => 'Galeri yang dikelola oleh Yayasan Dana Sosial Priangan (YDSP) untuk melestarikan memori, kebudayaan, serta kontribusi dan kiprah tokoh-tokoh etnis Tionghoa di Indonesia.',
                    'image' => 'museums/museum-sejarah-tionghoa.jpg',
                    'opening_time' => '10:00:00',
                    'closing_time' => '16:00:00',
                    'facilities' => ['Ruang diorama/pameran', 'Aula pertemuan/serbaguna', 'Toilet', 'Area parkir'],
                    'operational_hours' => [
                        'senin' => $open('10:00', '16:00'),
                        'selasa' => $open('10:00', '16:00'),
                        'rabu' => $open('10:00', '16:00'),
                        'kamis' => $open('10:00', '16:00'),
                        'jumat' => $open('10:00', '16:00'),
                        'sabtu' => $open('10:00', '14:00'),
                        'minggu' => $open('10:00', '16:00'),
                    ],
                ],
                'tickets' => [
                    ['ticket_name' => 'Umum', 'price' => 15000, 'slot' => 100],
                ],
            ],
        ];

        $galleryMap = [
            'Museum Barli' => [
                'museums/galleries/museum-barli/foto-1.jpg',
                'museums/galleries/museum-barli/foto-2.jpeg',
                'museums/galleries/museum-barli/foto-3.jpeg',
            ],
            'Museum Geologi Bandung' => [
                'museums/galleries/museum-geologi-bandung/foto-1.jpg',
                'museums/galleries/museum-geologi-bandung/foto-2.jpeg',
                'museums/galleries/museum-geologi-bandung/foto-3.jpeg',
            ],
            'Museum Konferensi Asia Afrika' => [
                'museums/galleries/museum-konferensi-asia-afrika/foto-1.webp',
                'museums/galleries/museum-konferensi-asia-afrika/foto-2.webp',
                'museums/galleries/museum-konferensi-asia-afrika/foto-3.jpeg',
            ],
            'Museum Pendidikan Nasional Universitas Pendidikan Indonesia' => [
                'museums/galleries/museum-pendidikan-nasional-upi/foto-1.jpeg',
                'museums/galleries/museum-pendidikan-nasional-upi/foto-2.jpeg',
                'museums/galleries/museum-pendidikan-nasional-upi/foto-3.jpg',
            ],
            'Museum Pos Indonesia' => [
                'museums/galleries/museum-pos-indonesia/foto-1.jpg',
                'museums/galleries/museum-pos-indonesia/foto-2.jpeg',
                'museums/galleries/museum-pos-indonesia/foto-3.jpeg',
            ],
            'Museum Gedung Sate' => [
                'museums/galleries/museum-gedung-sate/foto-1.jpg',
                'museums/galleries/museum-gedung-sate/foto-2.jpeg',
                'museums/galleries/museum-gedung-sate/foto-3.jpg',
            ],
            'Museum Sri Baduga' => [
                'museums/galleries/museum-sri-baduga/foto-1.webp',
                'museums/galleries/museum-sri-baduga/foto-2.jpeg',
                'museums/galleries/museum-sri-baduga/foto-3.jpg',
            ],
            'Museum Mandala Wangsit Siliwangi' => [
                'museums/galleries/museum-mandala-wangsit-siliwangi/foto-1.jpeg',
                'museums/galleries/museum-mandala-wangsit-siliwangi/foto-2.jpg',
                'museums/galleries/museum-mandala-wangsit-siliwangi/foto-3.jpg',
            ],
            'Museum Kota Bandung' => [
                'museums/galleries/museum-kota-bandung/foto-1.jpeg',
                'museums/galleries/museum-kota-bandung/foto-2.jpeg',
                'museums/galleries/museum-kota-bandung/foto-3.webp',
            ],
            'Museum Sejarah Tionghoa' => [
                'museums/galleries/museum-sejarah-tionghoa/foto-1.jpeg',
                'museums/galleries/museum-sejarah-tionghoa/foto-2.jpeg',
                'museums/galleries/museum-sejarah-tionghoa/foto-3.jpg',
            ],
        ];

        foreach ($museums as $entry) {
            $museum = Museum::whereIn('name', $entry['match'])->first();

            if ($museum) {
                $museum->update($entry['data']);
            } else {
                $museum = Museum::create($entry['data']);
            }

            if ($museum->tickets()->count() === 0) {
                foreach ($entry['tickets'] as $ticketData) {
                    Ticket::create([
                        'museum_id' => $museum->id,
                        'ticket_name' => $ticketData['ticket_name'],
                        'price' => $ticketData['price'],
                        'slot' => $ticketData['slot'],
                    ]);
                }
            }

            $paths = $galleryMap[$museum->name] ?? [];
            if (! empty($paths)) {
                $museum->galleries()->delete();
                foreach ($paths as $index => $path) {
                    MuseumGallery::create([
                        'museum_id' => $museum->id,
                        'image_path' => $path,
                        'caption' => $museum->name.' — Foto '.($index + 1),
                        'order' => $index + 1,
                    ]);
                }
            }
        }
    }
}
