<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Language;

class ServiceEntry extends Model
{
    use SoftDeletes;

    protected $table ='service_entries';

    protected $fillable = 
    [
        'service_id',
        'language_id',
        'title_id'
    ];

    public function language()
    {
        return $this->hasOne(Language::class,'id','language_id');
    }
}
