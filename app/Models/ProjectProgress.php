<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectProgress extends Model
{
    use HasFactory;

    protected $table = 'project_progress';

    protected $fillable = [
        'project_id',
        'phase',
        'percentage',
        'description',
        'target_date',
        'actual_date',
        'status',
        'updated_by',
    ];

    protected $casts = [
        'target_date' => 'date',
        'actual_date' => 'date',
        'percentage' => 'integer',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Status check methods
    public function isPlanning(): bool
    {
        return $this->status === 'planning';
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isOverdue(): bool
    {
        return $this->target_date && $this->target_date->isPast() && !$this->isCompleted();
    }
}
