<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $fillable = [
        'nama_penulis',
        'email',
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
