<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $fillable = [
        'name',
    ];
    protected $table = 'status';

    use HasFactory;
    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

}
