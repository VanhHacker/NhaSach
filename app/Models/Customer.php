<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ thêm dòng này
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory; // ✅ dùng trait đúng

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];
}


