<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
//^> hec neye bagli deyil/singleton  patternde isleyir/modelden asli olmayan sorgular yazacagimiz hallarda istifade etme ehtimalimiz var.
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name'=>'Afsana',
            'email'=>'afsana@mail.com',
            'password'=>bcrypt('admin123')
        ]);
    }
}
