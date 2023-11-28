<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    protected $fillable = [
        'name',
    ];

    use HasFactory;
    public function control()
    {
        return $this->belongsTo(Control::class);
    }

    public function damage()
    {
        return $this->hasOne(Damage::class);
    }

}
