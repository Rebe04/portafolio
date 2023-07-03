<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    //Relación uno a muchos

    public function services(){
        return $this->hasMany(Service::class);
    }

    public function jobs(){
        return $this->hasMany(Job::class);
    }
}
