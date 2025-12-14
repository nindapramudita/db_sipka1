<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\laporan;
use App\Models\user;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        laporan::create([
            'nama' => 'Helberd',
            'hp' => '081217851116',
            'lokasi' => 'Bogor',
            'jenis_kekerasan' => 'Fisik',
            'deskripsi_singkat' => 'Anak mengalami kekerasan fisik oleh orang tua',
            'upload_bukti' => 'bukti1.jpg',
            'status_laporan' => 'Baru',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
         laporan::create([
            'nama' => 'Febrian',
            'hp' => '082326986373',
            'lokasi' => 'Bekasi',
            'jenis_kekerasan' => 'Verbal',
            'deskripsi_singkat' => 'Anak sering dimarahi dan diancam oleh guru di sekolah',
            'upload_bukti' => 'bukti2.jpg',
            'status_laporan' => 'Diproses',
            'created_at' => now(),
            'updated_at' => now(),
         ]);
         laporan::create([
            'nama' => 'Haydar',
            'hp' => '082326976573',
            'lokasi' => 'Depok',
            'jenis_kekerasan' => 'Psikis',
            'deskripsi_singkat' => 'Anak mendapat tekanan mental dari lingkungan sekitar',
            'upload_bukti' => 'bukti3.jpg',
            'status_laporan' => 'Diproses',
            'created_at' => now(),
            'updated_at' => now(),
         ]);
         Laporan::create([
            'nama' => 'Risa Putri',
            'hp' => '08123456701',
            'lokasi' => 'Sekolah Dasar Cempaka, Jakarta Timur',
            'jenis_kekerasan' => 'Fisik',
            'deskripsi_singkat' => 'Pada jam istirahat, korban didorong dan dipukul di bagian lengan oleh penjaga sekolah dan mengalami memar ringan',
            'upload_bukti' => 'bukti1.jpg',
            'status_laporan' => 'Selesai',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Laporan::create([
            'nama' => 'Sinta Dewi',
            'hp' => '08581122303',
            'lokasi' => 'Panti Asuhan Kasih Bunda, Bandung',
            'jenis_kekerasan' => 'Psikis',
            'deskripsi_singkat' => 'Pengasuh sering mengunci korban di kamar mandi gelap sebagai hukuman jika korban berbuat salah. Hal ini menyebabkan korban mengalami kecemasan berlebihan.',
            'upload_bukti' => 'bukti3.jpg',
            'status_laporan' => 'Diproses',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Laporan::create([
            'nama' => 'Adi Nugroho',
            'hp' => '08139988704',
            'lokasi' => 'Lapangan Bermain Komplek Indah, Bekasi',
            'jenis_kekerasan' => 'Fisik',
            'deskripsi_singkat' => 'Korban dipukul di bagian kepala menggunakan helm oleh sekelompok remaja setelah dituduh merusak motor mereka. Korban pingsan di tempat.',
            'upload_bukti' => 'bukti6.mp4',
            'status_laporan' => 'Diproses',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Laporan::create([
            'nama' => 'Maya Lestari',
            'hp' => '08960011205',
            'lokasi' => 'Rumah Tinggal Jl. Kenanga, Tangerang',
            'jenis_kekerasan' => 'Verbal',
            'deskripsi_singkat' => 'Orang tua korban secara rutin membandingkan nilai rapor korban dengan saudara kandungnya sambil mengeluarkan kata-kata yang merendahkan kemampuan korban.',
            'upload_bukti' => 'bukti2.jpg',
            'status_laporan' => 'Selesai',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Laporan::create([
            'nama' => 'Kevin Pratama',
            'hp' => '08110099806',
            'lokasi' => 'SMK Negeri 1, Surabaya',
            'jenis_kekerasan' => 'Psikis',
            'deskripsi_singkat' => 'Korban menjadi target utama perundungan daring (cyberbullying) di media sosial oleh beberapa teman sekolahnya, yang berdampak pada depresi dan isolasi diri.',
            'upload_bukti' => 'bukti3.jpg',
            'status_laporan' => 'Diproses',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Laporan::create([
            'nama' => 'Lina Cahyani',
            'hp' => '08527766507',
            'lokasi' => 'Pasar Tradisional, Medan',
            'jenis_kekerasan' => 'Fisik',
            'deskripsi_singkat' => 'Korban (anak penjual koran) ditendang oleh petugas keamanan pasar karena dianggap mengganggu ketertiban. Luka di bagian kaki membutuhkan jahitan.',
            'upload_bukti' => 'bukti1.jpg',
            'status_laporan' => 'Baru',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Laporan::create([
            'nama' => 'Citra Handayani',
            'hp' => '08164532110',
            'lokasi' => 'Rumah Nenek, Semarang',
            'jenis_kekerasan' => 'Fisik',
            'deskripsi_singkat' => 'Nenek korban mencubit keras bagian paha korban karena menumpahkan minuman. Tindakan ini sering berulang dan meninggalkan bekas luka.',
            'upload_bukti' => 'bukti3.jpg',
            'status_laporan' => 'Diproses',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        Laporan::create([
            'nama' => 'Ayu Wulandari',
            'hp' => '08121212112',
            'lokasi' => 'Asrama SMA 5, Malang',
            'jenis_kekerasan' => 'Psikis',
            'deskripsi_singkat' => 'Korban diisolasi dan semua barang-barangnya disembunyikan oleh senior di asrama selama tiga hari sebagai hukuman sepihak.',
            'upload_bukti' => 'bukti3,jpg',
            'status_laporan' => 'Selesai',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Laporan::create([
            'nama' => 'Budi Santoso',
            'hp' => '081512345678',
            'lokasi' => 'Rumah Kakek, Cirebon',
            'jenis_kekerasan' => 'Fisik',
            'deskripsi_singkat' => 'Korban dipaksa berdiri berjam-jam di bawah terik matahari oleh kakeknya karena menjatuhkan piring, menyebabkan dehidrasi ringan.',
            'upload_bukti' => 'foto_halaman.jpg',
            'status_laporan' => 'Baru',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Laporan::create([
            'nama' => 'Eka Pratiwi',
            'hp' => '087898765432',
            'lokasi' => 'SMP Swasta Harapan, Malang',
            'jenis_kekerasan' => 'Verbal',
            'deskripsi_singkat' => 'Guru matematika sering mengejek nilai korban di depan kelas, menyebut korban bodoh dan tidak akan lulus, membuat korban mogok sekolah.',
            'upload_bukti' => 'bukti2.jpg',
            'status_laporan' => 'Diproses',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Laporan::create([
            'nama' => 'Gilang Ramadhan',
            'hp' => '085677889900',
            'lokasi' => 'Panti Sosial Anak, Jakarta Pusat',
            'jenis_kekerasan' => 'Psikis',
            'deskripsi_singkat' => 'Korban dipaksa melihat rekaman CCTV yang menayangkan temannya dihukum berat. Hal ini menimbulkan ketakutan dan mimpi buruk berkepanjangan.',
            'upload_bukti' => 'bukti3.jpg',
            'status_laporan' => 'Diproses',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Laporan::create([
            'nama' => 'Nadia Firdaus',
            'hp' => '081911223344',
            'lokasi' => 'Komplek Perumahan Elite, Makassar',
            'jenis_kekerasan' => 'Fisik',
            'deskripsi_singkat' => 'Korban dilempari benda keras (batu) oleh anak-anak tetangga saat bermain di taman karena dianggap mengganggu. Terdapat luka di dahi.',
            'upload_bukti' => 'bukti1.jpg',
            'status_laporan' => 'Selesai',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Laporan::create([
            'nama' => 'Chandra Kirana',
            'hp' => '082155667788',
            'lokasi' => 'Rumah Nenek, Pontianak',
            'jenis_kekerasan' => 'Psikis',
            'deskripsi_singkat' => 'Korban sering dilarang berbicara dan bermain dengan anak lain oleh neneknya. Korban menunjukkan gejala keterlambatan bicara dan malu berinteraksi.',
            'upload_bukti' => 'bukti3.jpg',
            'status_laporan' => 'Baru',
            'created_at' => now(),
            'updated_at' => now(),
        ]);


         //YANG DI BAWAH INI ISI MINGGU 5 DATABASE YANG P4 JANGAN DI HAPUS LANJUTIN DI BAWAHNYA AJA 
         // KALO UDAH DIJALANIN DULU DI TERMINAL BIAR KE UPDATE DATA DI DATABASE
            
           //PAKE  php artisan migrate:fresh --seed

           User::create([
            'nama' => 'Admin SIPKA',
            'email' => 'admin@sipka.com',
            'password' => bcrypt('admin123'),
            'role' => '0', // 0 = Admin
            'hp' => '08123456789',
        ]);

        User::create([
            'nama' => 'Helberd',
            'email' => 'helberd25@gmail.com',
            'password' => bcrypt('helberd25'),
            'role' => '1', // 1 = Pelapor
            'hp' => '08123456780',
        ]);
                // Dari data Laporan Febrian
        User::create([
            'nama' => 'Febrian',
            'email' => 'febrian@mail.com',
            'password' => bcrypt('febrian123'),
            'role' => '1',
            'hp' => '082326986373',
        ]);
        User::create([
            'nama' => 'Haydar',
            'email' => 'haydar@mail.com',
            'password' => bcrypt('haydar123'),
            'role' => '1',
            'hp' => '082326976573',
        ]);
        User::create([
            'nama' => 'Risa Putri',
            'email' => 'risa.putri@mail.com',
            'password' => bcrypt('risa123'),
            'role' => '1',
            'hp' => '08123456701',
        ]);
        User::create([
            'nama' => 'Sinta Dewi',
            'email' => 'sinta.dewi@mail.com',
            'password' => bcrypt('sinta123'),
            'role' => '1',
            'hp' => '08581122303',
        ]);
        User::create([
            'nama' => 'Adi Nugroho',
            'email' => 'adi.nugroho@mail.com',
            'password' => bcrypt('adi123'),
            'role' => '1',
            'hp' => '08139988704',
        ]);
        User::create([
            'nama' => 'Maya Lestari',
            'email' => 'maya.lestari@mail.com',
            'password' => bcrypt('maya123'),
            'role' => '1',
            'hp' => '08960011205',
        ]);
        User::create([
            'nama' => 'Kevin Pratama',
            'email' => 'kevin.pratama@mail.com',
            'password' => bcrypt('kevin123'),
            'role' => '1',
            'hp' => '08110099806',
        ]);
        User::create([
            'nama' => 'Lina Cahyani',
            'email' => 'lina.cahyani@mail.com',
            'password' => bcrypt('lina123'),
            'role' => '1',
            'hp' => '08527766507',
        ]);
        User::create([
            'nama' => 'Citra Handayani',
            'email' => 'citra.h@mail.com',
            'password' => bcrypt('citra123'),
            'role' => '1',
            'hp' => '08164532110',
        ]);
        User::create([
            'nama' => 'Ayu Wulandari',
            'email' => 'ayu.w@mail.com',
            'password' => bcrypt('ayu123'),
            'role' => '1',
            'hp' => '08121212112',
        ]);
                User::create([
            'nama' => 'Eka Pratiwi',
            'email' => 'eka.pratiwi@mail.com',
            'password' => bcrypt('eka123'),
            'role' => '1',
            'hp' => '087898765432',
        ]);

        User::create([
            'nama' => 'Gilang Ramadhan',
            'email' => 'gilang.r@mail.com',
            'password' => bcrypt('gilang123'),
            'role' => '1',
            'hp' => '085677889900',
        ]);

        User::create([
            'nama' => 'Nadia Firdaus',
            'email' => 'nadia.f@mail.com',
            'password' => bcrypt('nadia123'),
            'role' => '1',
            'hp' => '081911223344',
        ]);

        User::create([
            'nama' => 'Chandra Kirana',
            'email' => 'chandra.k@mail.com',
            'password' => bcrypt('chandra123'),
            'role' => '1',
            'hp' => '082155667788',
        ]);

            }
        }