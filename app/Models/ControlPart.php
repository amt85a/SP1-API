<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ControlPart extends Model
{
    use HasFactory;

    public function control() {
        return $this->hasOne(Control::class);
    }

    public function part() {
        return $this->hasOne(Part::class);
    }
}
