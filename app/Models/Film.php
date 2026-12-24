<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'deskripsi', 'studio_id', 'thumbnail'])]
class Film extends Model
{
    use HasFactory;

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
