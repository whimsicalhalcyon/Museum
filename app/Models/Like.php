<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function exhibit(){
        return $this->belongsTo(Exhibit::class);
    }
}
