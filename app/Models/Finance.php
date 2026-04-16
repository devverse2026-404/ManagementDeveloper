<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finance extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'type',
        'invoice_code',
        'category',
        'description',
        'amount',
        'transaction_date',
        'payment_method',
        'notes',
        'receipt_image',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'float',
        'transaction_date' => 'date',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeCashIn($query)
    {
        return $query->where('type', 'cash_in');
    }

    public function scopeCashOut($query)
    {
        return $query->where('type', 'cash_out');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    public function isCashIn(): bool
    {
        return $this->type === 'cash_in';
    }

    public function isCashOut(): bool
    {
        return $this->type === 'cash_out';
    }
}
