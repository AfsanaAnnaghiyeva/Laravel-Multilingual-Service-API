<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $serviceId = DB::table('services')->insertGetId([
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('service_entries')->insert([
        ['service_id' => $serviceId, 'language_id' => 1, 'title' => 'Veb Proqramlaşdırma Kursu'], 
        ['service_id' => $serviceId, 'language_id' => 2, 'title' => 'Web Development Course'],    
        ['service_id' => $serviceId, 'language_id' => 3, 'title' => 'Курс веб-программирования'],  
    ]);
}
}
