<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Control extends Model
{
    protected $fillable = [
        'date',
        'mileage',
    ];

    use HasFactory;
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function part()
    {
        return $this->belongsTo(Part::class);
    }

}
