<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'unit_name',
        'unit_type',
        'area',
        'price',
        'status',
        'description',
    ];

    protected $casts = [
        'area' => 'float',
        'price' => 'float',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function isSold(): bool
    {
        return $this->status === 'sold';
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function isReserved(): bool
    {
        return $this->status === 'reserved';
    }

    public function isOnProgress(): bool
    {
        return $this->status === 'on_progress';
    }
}
