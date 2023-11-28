<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modele extends Model
{
    protected $fillable = [
        'name',
        'nbSeat',
        'logo',
    ];

    use HasFactory;
    public function car()
    {
        return $this->belongsTo(Car::class);
    }

}
