<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Path extends Model
{
    protected $fillable = [
        'type',
    ];

    use HasFactory;
    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

}
