<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    use HasFactory;
    protected $fillable = [
        'title',
        'author',
        'publisher',
        'published_year',
        'isbn',
        'category_id',
        'stock',
        'cover_path',
    ];
    public function loans() { return $this->hasMany(Loan::class); }
}
