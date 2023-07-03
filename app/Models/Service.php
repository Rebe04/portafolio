<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'icon', 'content', 'service_category_id'];

    //Relación uno a muchos inversa

    public function serviceCategory(){
        return $this->belongsTo(ServiceCategory::class);
    }
}
