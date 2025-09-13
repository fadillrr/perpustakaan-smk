<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // app/Models/Category.php
    protected $fillable = [
        'name', // <-- TAMBAHKAN BARIS INI
    ];
    public function books()
    {
        return $this->hasMany(Book::class);
    }
    use HasFactory;
}
