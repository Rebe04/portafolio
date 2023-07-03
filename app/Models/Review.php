<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'email', 'comment', 'post_id'];

    //Relación uno a muchos inversa

    public function post(){
        return $this->belongsTo(Post::class);
    }
}
