<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'category_id',
        'import_price',
        'quantity',
        'status',
        'note',
        'created_by',
    ];

    /* ======================
       RELATIONSHIPS
    ====================== */

    // Kho thuộc 1 thể loại
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Kho được tạo bởi admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }
    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

}
