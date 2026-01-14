<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = [
            [
                "id" => 1,
                "nama" => "Bagas Tresna Nanda",
                "email" => "bagashtml369@gmail.com",
                "no_telp" => "081321720348",
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'id' => 2,
                'nama' => "Agus",
                'email' => "agus123@gmail.com",
                'no_telp' => "081384321313",   
                'created_at' => now(),
                'updated_at'=> now()
            ]
        ];
        DB::table('table_pendaftaran')->insert($siswa);
    }
}
