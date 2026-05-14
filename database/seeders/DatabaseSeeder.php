<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create default Golongan
        $golongan = \App\Models\Golongan::create([
            'nama_Gol' => 'TI-A'
        ]);

        // 2. Create Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 3. Create Dosen
        $userDosen = User::create([
            'name' => 'Budi Dosen',
            'email' => 'dosen@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'dosen',
        ]);

        \App\Models\Dosen::create([
            'NIP' => '198701012020011001',
            'Nama' => 'Budi Dosen, S.Kom, M.Kom',
            'Alamat' => 'Jl. Pendidikan No. 123',
            'Nohp' => '081234567890',
            'user_id' => $userDosen->id,
        ]);

        // 4. Create Mahasiswa
        $userMhs = User::create([
            'name' => 'Andi Mahasiswa',
            'email' => 'mhs@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);

        \App\Models\Mahasiswa::create([
            'NIM' => '2021001001',
            'Nama' => 'Andi Mahasiswa',
            'Alamat' => 'Jl. Mahasiswa No. 1',
            'Nohp' => '089876543210',
            'Semester' => 4,
            'id_Gol' => $golongan->id_Gol,
            'user_id' => $userMhs->id,
        ]);
    }
}
