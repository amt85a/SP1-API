<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    protected $fillable = [
        'name',
        'location',
        'postalCode',
    ];

    use HasFactory;
    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }

}
