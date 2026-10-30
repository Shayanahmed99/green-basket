<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;

class Stall extends Model
{
    protected $primaryKey = 'stall_id';

    protected $fillable = [
        'seller_id',
        'stall_name',
        'owner_name',
        'description',
        'image_path',
        'location',
        'status'
    ];

    public function seller(){
        return $this->belongsTo(User::class, 'seller_id', 'user_id');
    }

    public function products(){
        return $this->hasMany(Product::class, 'stall_id', 'stall_id');
    }
    
    public function orders(){
        return $this->hasMany(Order::class, 'stall_id', 'stall_id');
    }

}
