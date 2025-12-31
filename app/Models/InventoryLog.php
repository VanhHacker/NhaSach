<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class InventoryLog extends Model
{
protected $fillable = [
'inventory_id',
'action',
'quantity_before',
'quantity_after',
'note',
'user_id'
];

public function inventory()
{
return $this->belongsTo(Inventory::class);
}

public function user()
{
return $this->belongsTo(User::class);
}
    public function logs()
    {
        return $this->hasMany(InventoryLog::class);
    }
    public function create()
    {
        $categories = Category::all();
        return view('admin.inventories.create', compact('categories'));
    }
}
