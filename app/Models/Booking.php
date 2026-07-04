<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'beginDate',
        'endingDate',
        'user_id',
        'car_id',
        'status_id',
        'path_id',
        'beginAgency_id',
        'endAgency_id',
    ];

    use HasFactory;
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
    public function beginAgency()
    {
        return $this->belongsTo(Agency::class, 'beginAgency_id');
    }

    public function endAgency() {
        return $this->belongsTo(Agency::class, 'endAgency_id');
    }
}
