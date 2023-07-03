<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'create_at', 'update_at'];

    public function getRouteKeyName()
    {
        return "slug";
    }

    public function scopePostCategory($query, $post_category_id)
    {
        if ($post_category_id) {
            return $query->where('post_category_id', $post_category_id);
        }
    }

    //Relación uno a muchos inversa

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function postCategory(){
        return $this->belongsTo(PostCategory::class);
    }

    //Relación muchos a muchos

    public function tags(){
        return $this->belongsToMany(Tag::class);
    }

    public function reviews(){
        return $this->hasMany(Review::class);
    }

    //Relación uno a uno polimorfica

    public function image(){
        return $this->morphOne(Image::class, 'imageable');
    }
}
