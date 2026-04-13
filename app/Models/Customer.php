<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;//trait

    protected $table='customers';

    protected $fillable = [
      'first_name',
      'last_name',
      'email',
      'phone',
      'registrated_at'
    ];
    
}
