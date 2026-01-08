<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author_id',
        'price',
        'stock',
        'category_id',
        'image',
    ];

    // 📚 Danh mục
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // ✍️ Tác giả
    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}
