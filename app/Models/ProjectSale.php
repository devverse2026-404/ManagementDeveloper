<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'period',
        'plan_amount',
        'actual_amount',
        'created_by',
    ];

    protected $casts = [
        'period' => 'date',
        'plan_amount' => 'float',
        'actual_amount' => 'float',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
