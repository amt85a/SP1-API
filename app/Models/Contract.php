<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $fillable = [

    ];

    use HasFactory;
    public function agency()
    {
        return $this->hasOne(Agency::class);
    }

    public function model()
    {
        return $this->hasOne(CarModel::class);
    }

}
