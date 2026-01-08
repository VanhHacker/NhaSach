<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
protected $fillable = [
'customer_name', 'customer_phone', 'customer_address',
'total_amount', 'status'
];

public function items()
{
return $this->hasMany(OrderItem::class);
}
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

}
