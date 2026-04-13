<?php

namespace App\Traits;

trait CustomerRequestAttributes
{
    public function attributes()
    {
        return[
            'first_name'=>'Ad',
            'last_name'=>'Soyad',
            'email'=>'E-poçt ünvanı',
            'phone'=>'Mobil nömrə',
            'registrated_at'=>'Qeydiyyat tarixi'
        ];
    }
}