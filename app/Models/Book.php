<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'description',
        'price',
        'stock',
        'category_id',
        'image',
        'status',
    ];

    // 🔹 Định nghĩa quan hệ 1-nhiều ngược: Book thuộc về Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
// Nhận kho liên quan đến sách
    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }
}
