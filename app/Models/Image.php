<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        'exhibit_id',
        'url',
    ];

    public function exhibit(){
        return $this->belongsTo(\App\Models\Exhibit::class);
    }
}
