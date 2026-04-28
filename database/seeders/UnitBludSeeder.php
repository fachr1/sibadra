<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitBludSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('unit_bluds')->insert([
            [
                'nama' => 'UPTD Laboratorium Kesehatan',
                'kepala' => 'DEWI KUNIA, S.ST.AK',
                'kasubbag_tu' => 'Fajar Nugraha',
                'kontak' => '0266-123456',
                'alamat' => 'Jl. Surya Kencana No.43, Selabatu, Kec. Cikole'
            ],
            [
                'nama' => 'PUSKESMAS SELABATU',
                'kepala' => 'dr. Riska Rachmawati',
                'kasubbag_tu' => 'Rina Marlina',
                'kontak' => '0266-234567',
                'alamat' => 'Jl. Kenari No. 3 Kelurahan Selabatu Kec. Cikole'
            ],
            [
                'nama' => 'PUSKESMAS SUKABUMI',
                'kepala' => 'Dr. Dedi Kurniawan',
                'kasubbag_tu' => 'Lina Suryani',
                'kontak' => '0266-345678',
                'alamat' => 'Jl. R.A. Kosasih No. 147 Ciaul, Kota Sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS CIPELANG',
                'kepala' => 'dr. Tri Betawihanta',
                'kasubbag_tu' => 'Dewi Anggraini',
                'kontak' => '0266-456789',
                'alamat' => '	Jl.KH.Ahmad Sanusi No.21 Sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS BAROS',
                'kepala' => 'dr. Zah Maulidianti',
                'kasubbag_tu' => 'Nina Fitriani',
                'kontak' => '0266-567890',
                'alamat' => 'Jl. Baros, Baros, Kota Sukabumi, Jawa Barat 43161'
            ],
            [
                'nama' => 'PUSKESMAS LEMBURSITU',
                'kepala' => 'Ari Yulianti, S.Kep',
                'kasubbag_tu' => 'Yuni Kartika',
                'kontak' => '0266-678901',
                'alamat' => 'Jl.Pelabuan II Km.6 Kelurahan Lembursitu Kecamatan Lembursitu Kota Sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS CIBEUREUM HILIR',
                'kepala' => 'dr. Siska Permatasari',
                'kasubbag_tu' => 'Kurniawan',
                'kontak' => '0266-789012',
                'alamat' => 'Jl. Ciandam , Kec. Cibeureum Kota Sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS KARANGTENGAH',
                'kepala' => 'Euis Nurhayati, S.SiT',
                'kasubbag_tu' => 'Joko Prasetyo',
                'kontak' => '0266-789012',
                'alamat' => 'Jalan Tanjung Sari No.14 Kel. Karang Tengah Kec. Gunung Puyuh Kota Sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS PABUARAN',
                'kepala' => 'Lita Herliawati, SKM',
                'kasubbag_tu' => 'Rika Amelia',
                'kontak' => '0266-789012',
                'alamat' => 'Jln. Pabuaran No. 49 Kel. Nyomplong Kec Warudoyong Sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS BENTENG',
                'kepala' => 'Dede Ruswandi, S.Kep.Ners',
                'kasubbag_tu' => 'Dina Apriyani',
                'kontak' => '0266-789012',
                'alamat' => 'Jl. Benteng Kidul No.70, Kel. Benteng, Kec. Warudoyong, Kota Sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS SUKAKARYA',
                'kepala' => 'dr. Maya Aprilia',
                'kasubbag_tu' => 'Lilis Suryani',
                'kontak' => '0266-789012',
                'alamat' => 'Jl. Sukakarya Sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS GEDONG PANJANG',
                'kepala' => 'dr. Meilidiawati',
                'kasubbag_tu' => 'Yuli Astuti',
                'kontak' => '0266-789012',
                'alamat' => 'Jl. R.H. Didi Sukardi No. 229 Kota Sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS TIPAR',
                'kepala' => 'Eri Kurniawati, S.Kep',
                'kasubbag_tu' => 'Maman Suherman',
                'kontak' => '0266-789012',
                'alamat' => 'Jl. Pelabuhan 2 Tipar, Citamiang Kota Sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS NANGGELENG',
                'kepala' => 'dr. H. Hendra Gunawan Hilman',
                'kasubbag_tu' => 'Reni Kurniasih',
                'kontak' => '0266-789012',
                'alamat' => 'JL. Pelda Suyatna, 43151, Nanggeleng, kec. citamiang kota sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS CIKUNDUL',
                'kepala' => 'Hj. Denna Yuliavina,S.Kep.Ners.,M.K.M',
                'kasubbag_tu' => 'Putri Anggraini',
                'kontak' => '0266-789012',
                'alamat' => 'Jl. Merdeka No. 291, Kec. Lembur Situ Sukabumi'
            ],
            [
                'nama' => 'PUSKESMAS LIMUSNUNGGAL',
                'kepala' => 'dr. Fenny Novita Dwi Solaiman',
                'kasubbag_tu' => 'Oki Firmansyah',
                'kontak' => '0266-789012',
                'alamat' => 'Jl. Rawa Belut No.05, Kec. Cibeureum Sukabumi'
            ],
        ]);
    }
}
