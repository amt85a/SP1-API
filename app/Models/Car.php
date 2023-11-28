<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'licensePlate',
        'isUsable',
    ];

    use HasFactory;
    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

    public function model()
    {
        return $this->belongsTo(Model::class);
    }
}
