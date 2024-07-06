<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug', 'html_code', 'js_code', 'body', 'resource_category_id'];

    public function getRouteKeyName()
    {
        return "slug";
    }

    public function resourceCategory(){
        return $this->belongsTo(ResourceCategory::class);
    }

     //Relación uno a uno polimorfica

    public function image(){
        return $this->morphOne(Image::class, 'imageable');
    }
}
