<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceCategory extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug'];

    //Relación uno a muchos

    public function resources(){
        return $this->hasMany(Resource::class);
    }

}
