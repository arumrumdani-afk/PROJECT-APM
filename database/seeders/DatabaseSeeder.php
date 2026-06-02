<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        //User::factory(10)->create();
        $dataNewAdmin = [
            'nik' => '1234567890',
            'nama' => 'Rumdani',
            'jenis_kelamin' => 'Perempuan',
            'alamat' => 'Jl.Raya No.304 Langensari',
            'no_telepon' => '1212212121232',
            'role' => 'admin',
            'email' => 'rumdani1@gmail.com',
            'password' => bcrypt('12345')
        ];
        User::create($dataNewAdmin);
    }
}