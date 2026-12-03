<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name'])]
class Studio extends Model
{
    public function films()
    {
        return $this->hasMany(Film::class);
    }
}
