<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeUser extends Model
{
    protected $fillable = [
        'label',
    ];
    protected $table = "typeUsers";

    use HasFactory;
    public function user()
    {
        return $this->hasMany(User::class);
    }
}
