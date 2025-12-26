<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    public function exhibit(){
        return $this->belongsTo(Exhibit::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
