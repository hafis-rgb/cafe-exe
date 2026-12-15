<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'cashier_id',
        'table_number',
        'note',
        'total_amount',
        'status',
        'payment_method',
        'payment_status',
        'is_archived',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'table_number' => 'integer',
            'total_amount' => 'integer',
            'status' => 'integer',
            'payment_status' => 'integer',
            'is_archived' => 'boolean',
            'archived_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}