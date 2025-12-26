<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exhibit extends Model
{
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function comments(){
        return $this->hasMany(Comment::class);
    }

    public function tags(){
        return $this->hasMany(Tag::class);
    }

    public function reports(){
        return $this->hasMany(Report::class);
    }

    public function like(){
        return $this->hasMany(Like::class);
    }

    public function images(){
        return $this->hasMany(Image::class);
    }
}
