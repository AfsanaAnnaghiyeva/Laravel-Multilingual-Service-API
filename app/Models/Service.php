<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ServiceEntry;

class Service extends Model
{
    use SoftDeletes;

    protected $table = 'services';

    public function entries()
    {
        return $this->hasMany(ServiceEntry::class,'service_id','id');
    }

}
