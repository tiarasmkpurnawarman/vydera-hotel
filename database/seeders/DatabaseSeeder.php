<?php

namespace Database\Seeders;

use App\Models\Tamu;
use App\Models\User;
use App\Models\Kamar;
use App\Models\Pelanggan;
use App\Models\DetailKamar;
use App\Models\FasilitasHotel;
use App\Models\FasilitasKamar;
use App\Models\DetailFasilitas;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $dataUser = [
            [
                'username' => 'admin',
                'nama' => 'achilea',
                'email' => 'achilea@gmail.com',
                'no_hp' => '083187189610',
                'password' => bcrypt('admin'),
                'level' => 'admin',
                'status' => 'aktif',
                'photo' => 'fadel.jpeg'
            ],
            [
                'username' => 'resepsionis',
                'nama' => 'Tiara Dwi Ananda',
                'email' => 'TiaraDwiAnanda@gmail.com',
                'no_hp' => '089601806600',
                'password' => bcrypt('123456'),
                'level' => 'resepsionis',
                'status' => 'aktif',
                'photo' => 'tiara.jpg'
            ],
        ];

        foreach($dataUser as $user){
            User::create($user);
        }

       $dataKamar = [
            [
                'tipe' => 'Deluxe',
                'harga' => 850000,
                'detail' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Perferendis animi harum officiis, ducimus praesentium labore ipsum voluptates illum ipsam voluptas hic eligendi tempora ab totam aliquam? Maiores nulla labore ratione.',
                'photo' => 'deluxe.jpg',
                'jumlah' => 4
            ],
            [
                'tipe' => 'Superior',
                'harga' => 750000,
                'detail' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo esse optio neque repellendus, minus perferendis debitis sequi placeat natus! Quas labore culpa asperiores et dolor praesentium officiis cum nostrum, quos minima, repellendus eum rerum ipsam.',
                'photo' => 'superior.jpg',
                'jumlah' => 4
            ],
            [
                'tipe' => 'Executive',
                'harga' => 1000000,
                'detail' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum, cum deserunt voluptatibus consectetur quas sequi nostrum mollitia. Maiores praesentium adipisci quia placeat similique, mollitia veritatis facere necessitatibus. Architecto expedita, veniam voluptates, impedit quos exercitationem quaerat ea sunt odio aperiam iste.',
                'photo' => 'executive.webp',
                'jumlah' => 4,
            ],
       ];

       foreach($dataKamar as $kamar){
            Kamar::create($kamar);
       }

       $dataDetail = [
            [
                'kamar_id' => 1,
                'nomor' => 'D001',
                'status' => 'nonaktif'
            ],
            [
                'kamar_id' => 1,
                'nomor' => 'D002',
                'status' => 'nonaktif'
            ],
            [
                'kamar_id' => 1,
                'nomor' => 'D003',
                'status' => 'nonaktif'
            ],
            [
                'kamar_id' => 1,
                'nomor' => 'D004',
                'status' => 'nonaktif'
            ],
            [
                'kamar_id' => 2,
                'nomor' => 'S001',
                'status' => 'nonaktif'
            ],
            [
                'kamar_id' => 2,
                'nomor' => 'S002',
                'status' => 'nonaktif'
            ],
            [
                'kamar_id' => 2,
                'nomor' => 'S003',
                'status' => 'nonaktif'
            ],
            [
                'kamar_id' => 2,
                'nomor' => 'S004',
                'status' => 'nonaktif'
            ],
            [
                'kamar_id' => 3,
                'nomor' => 'E001',
                'status' => 'nonaktif'
            ],
            [
                'kamar_id' => 3,
                'nomor' => 'E002',
                'status' => 'nonaktif'
            ],
            [
                'kamar_id' => 3,
                'nomor' => 'E003',
                'status' => 'nonaktif'
            ],
            [
                'kamar_id' => 3,
                'nomor' => 'E004',
                'status' => 'nonaktif'
            ],
       ];

       foreach($dataDetail as $detail){
            DetailKamar::create($detail);
       }

       $dataFasilitasKamar = [
            [
                'nama' => 'Hot Water Shower',
                'keterangan' => 'Kamar mandi luas dengan Shower dan air hangat',
                'photo' => 'shower.jpg',
            ],
            [
                'nama' => 'Bath Tub and Shower',
                'keterangan' => 'Kamar mandi luas dengan Tub dan Shower',
                'photo' => 'tub.jpg',
            ],
            [
                'nama' => 'LED TV 32 Inch',
                'keterangan' => 'LED TV kapasitas besar dengan lebar 32 inch',
                'photo' => 'led.jpg',
            ],
            [
                'nama' => 'LED TV 42 Inch',
                'keterangan' => 'LED TV kapasitas besar dengan lebar 42 inch',
                'photo' => 'led2.jpg',
            ],
            [
                'nama' => 'Coffe Maker',
                'keterangan' => 'Coffe Maker untuk membuat coffe dengan takaran selera sesuai keinginan',
                'photo' => 'coffee.jpg',
            ],
            [
                'nama' => 'Kursi Sofa',
                'keterangan' => 'Disediakan Kursi Sofa yang lembut dan nyaman',
                'photo' => 'sofa.jpg',
            ],
            [
                'nama' => 'Free Wi-Fi',
                'keterangan' => 'Disediakan Internet yang bagus dan lancar',
                'photo' => 'wifi.jpg',
            ],
            [
                'nama' => 'Sandal Hotel',
                'keterangan' => 'Disediakan Sandal hotel bisa dibawa pulang',
                'photo' => 'sendal.webp',
            ],
            [
                'nama' => 'Free Akses Netflix',
                'keterangan' => 'Disediakan Akun netflik di Tv yang tersedia',
                'photo' => 'netflix.webp',
            ],
            [
                'nama' => 'Frezzer Mini',
                'keterangan' => 'Disediakan Wellcome Drink Sesuai Jumlah Tamu Yang Datang',
                'photo' => 'kulkas.jpg',
            ],
        ];

        foreach($dataFasilitasKamar as $fasilitas){
            FasilitasKamar::create($fasilitas);
        }

        $dataDetailFasilitas = [
            [
                'kamar_id' => 1,
                'fasilitas_kamar_id' => 1,
            ],
            [
                'kamar_id' => 1,
                'fasilitas_kamar_id' => 3,
            ], 
            [
                'kamar_id' => 1,
                'fasilitas_kamar_id' => 5,
            ], 
            [
                'kamar_id' => 1,
                'fasilitas_kamar_id' => 6,
            ],
            [
                'kamar_id' => 2,
                'fasilitas_kamar_id' => 2,
            ],
            [
                'kamar_id' => 2,
                'fasilitas_kamar_id' => 4,
            ], 
            [
                'kamar_id' => 2,
                'fasilitas_kamar_id' => 5,
            ], 
            [
                'kamar_id' => 2,
                'fasilitas_kamar_id' => 6,
            ],
            [
                'kamar_id' => 3,
                'fasilitas_kamar_id' => 2,
            ],
            [
                'kamar_id' => 3,
                'fasilitas_kamar_id' => 4,
            ], 
            [
                'kamar_id' => 3,
                'fasilitas_kamar_id' => 5,
            ], 
            [
                'kamar_id' => 3,
                'fasilitas_kamar_id' => 6,
            ],
        ];

        foreach($dataDetailFasilitas as $detail){
            DetailFasilitas::create($detail);
       }

       $dataFasilitasHotel = [
        [
            'nama_fasilitas' => 'Kolam Renang',
            'keterangan' => 'Kolam renang di Cristal Hotel adalah fasilitas rekreasi yang menawarkan pengalaman berenang yang menyenangkan dan tempat yang ideal untuk berenang, relaksasi, dan menikmati waktu bersama keluarga atau teman.',
            'photo' => 'swimmingpool.jpg',
            'status' => 'aktif',

        ],
        [
            'nama_fasilitas' => 'Restaurant',
            'keterangan' => 'Restaurant makan yang terletak di dalam hotel, yang menyajikan pengalaman kuliner yang memuaskan, dengan kualitas makanan yang tinggi, pelayanan yang ramah dan efisien, serta suasana yang nyaman dan elegan',
            'photo' => 'restaurant.jpg',
            'status' => 'aktif',

        ],
        [
            'nama_fasilitas' => 'Area Parkir',
            'keterangan' => 'Area parkir di Cristal Hotel adalah fasilitas yang nyaman dan aman untuk tamu yang membawa kendaraan',
            'photo' => 'parking.jpg',
            'status' => 'aktif',

        ],
        [
            'nama_fasilitas' => 'Meeting Room',
            'keterangan' => 'Meet Room di Cristal Hotel adalah ruang pertemuan yang luas dan modern, dengan kapasitas hingga 100 orang. Ruangan ini dilengkapi dengan fasilitas audio-visual lengkap, termasuk proyektor, layar, dan sound system, serta Wi-Fi cepat dan stabil.',
            'photo' => 'meet-room.webp',
            'status' => 'aktif',

        ],
        [
            'nama_fasilitas' => 'Gym Area',
            'keterangan' => 'Gym di Cristal Hotel adalah fasilitas kebugaran yang modern dan lengkap, dirancang untuk membantu tamu-tamu menjaga kesehatan dan kebugaran tubuh selama menginap.',
            'photo' => 'gym-area.jpg',
            'status' => 'aktif',

        ],
        ];

    foreach($dataFasilitasHotel as $fasilitas){
        FasilitasHotel::create($fasilitas);
    }

    $dataPelanggan = [
        [
            'nama' => 'Muchamad Nuridayat',
            'email' => 'duyet@gmail.com',
            'no_hp' => '085135552709',
            'password' => bcrypt('12345678'),
        ],
        [
            'nama' => 'Siti Nuraeni Rahmawati',
            'email' => 'Siti@gmail.com',
            'no_hp' => '085135558698',
            'password' => bcrypt('12345678'),
        ],
    ];

    foreach($dataPelanggan as $pelanggan) {
        Pelanggan::create($pelanggan);
    }

    $dataTamu = [
        [
            'no_identitas' => '3214092212900001',
            'jenis_identitas' => 'ktp',
            'nama_tamu' => 'Muchamad Fadel Nurhidayah',
            'no_hp' => '081210319288',
            'jk' => 'l',
            'alamat' => 'situ cigangsa Purwakarta'
        ],
        [
            'no_identitas' => '3214092212900002',
            'jenis_identitas' => 'ktp',
            'nama_tamu' => 'Tiara Dwi Ananda',
            'no_hp' => '085135552707',
            'jk' => 'p',
            'alamat' => 'Lebak Kinasih Purwakarta'
        ],
        [
            'no_identitas' => '3214092212900003',
            'jenis_identitas' => 'ktp',
            'nama_tamu' => 'Bagas Andriansyah',
            'no_hp' => '085135552787',
            'jk' => 'l',
            'alamat' => 'Rawa Roko Purwakarta'
        ],
        [
            'no_identitas' => '3214092212900004',
            'jenis_identitas' => 'ktp',
            'nama_tamu' => 'Muhammad Abdur Rouf',
            'no_hp' => '085135551407',
            'jk' => 'l',
            'alamat' => 'Royal Cempaka Purwakarta'
        ],
    ];
    foreach($dataTamu as $tamu){
        Tamu::create($tamu);
    }
    }
}
