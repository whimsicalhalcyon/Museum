<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    public function exhibit(){
        return $this->belongsTo(Exhibit::class);
    }

    public function users(){
        return $this->belongsToMany(User::class);
    }
}
