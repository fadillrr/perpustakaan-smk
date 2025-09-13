<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;
    protected $fillable = [
        'member_code',
        'name',
        'class_major',
        'address',
        'contact',
        'photo_path',
        'status',
    ];
    public function loans() { return $this->hasMany(Loan::class); }
    
    public function user() { return $this->belongsTo(User::class); }
}
