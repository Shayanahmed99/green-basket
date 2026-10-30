<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model{
        protected $primaryKey = 'order_id';
        protected $fillable = ['stall_id', 'user_id', 'total', 'status'];
        protected $casts = ['total' => 'decimal:2'];

        public function stall(){
            return $this->belongsTo(Stall::class, 'stall_id', 'stall_id');
        }

        public function user(){
            return $this->belongsTo(User::class, 'user_id', 'user_id'); 
        }

        public function orderItems(){
            return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
        }
}
