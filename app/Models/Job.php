<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;
    protected $guarded = ['id', 'create_at', 'update_at'];

    public function getRouteKeyName()
    {
        return "slug";
    }

    //Relación uno a muchos inversa

    public function serviceCategory(){
        return $this->belongsTo(ServiceCategory::class);
    }

    //Relación uno a muchos polimorfica

    public function images(){
        return $this->morphMany(Image::class, 'imageable');
    }

}
