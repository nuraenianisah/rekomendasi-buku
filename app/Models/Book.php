<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'author',
        'publisher',
        'year',
        'topics',
        'description',
        'link',
        'image',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reads()
    {
        return $this->hasMany(BookRead::class);
    }
}