<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'unit_id',
        'buyer_name',
        'buyer_phone',
        'buyer_email',
        'sale_date',
        'sale_price',
        'down_payment',
        'payment_status',
        'notes',
    ];

    protected $casts = [
        'sale_date' => 'date',
        'sale_price' => 'float',
        'down_payment' => 'float',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function getRemainingPayment(): float
    {
        return $this->sale_price - ($this->down_payment ?? 0);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isPartialPaid(): bool
    {
        return $this->payment_status === 'partial';
    }

    public function isNotPaid(): bool
    {
        return $this->payment_status === 'not_paid';
    }
}
