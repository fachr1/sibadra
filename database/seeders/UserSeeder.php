<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'dr. Andi Setiawan, M.Kes',
                'email' => 'andi.setiawan@dinkes.go.id',
                'nip' => '197805102005011001',
                'role' => 'KPA',
                'upt' => 'Puskesmas Selabatu',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Ns. Rina Marlina, S.Kep',
                'email' => 'rina.marlina@dinkes.go.id',
                'nip' => '198304152010012002',
                'role' => 'Pejabat Keuangan',
                'upt' => 'Puskesmas Baros',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Ahmad Fauzi, A.Md.Kep',
                'email' => 'ahmad.fauzi@dinkes.go.id',
                'nip' => '199001202015031003',
                'role' => 'BPP',
                'upt' => 'Puskesmas Lembursitu',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Siti Nurhayati, S.KM',
                'email' => 'siti.nurhayati@dinkes.go.id',
                'nip' => '198912182014062004',
                'role' => 'Bendahara Penerimaan',
                'upt' => 'Puskesmas Cikole',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'drg. Dedi Pratama',
                'email' => 'dedi.pratama@dinkes.go.id',
                'nip' => '198706302009041005',
                'role' => 'Bendahara Pengeluaran',
                'upt' => 'Puskesmas Nanggeleng',
                'password' => Hash::make('password'),
            ],
        ]);
    }
}
