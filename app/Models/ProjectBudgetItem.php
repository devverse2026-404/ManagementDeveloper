<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectBudgetItem extends Model
{
    use HasFactory;

    protected $table = 'project_budget_items';

    protected $fillable = [
        'project_id',
        'category',
        'sub_category',
        'item_name',
        'plan_qty',
        'plan_unit',
        'plan_unit_price',
        'plan_total',
        'actual_qty',
        'actual_unit',
        'actual_unit_price',
        'actual_total',
        'notes',
    ];

    protected $casts = [
        'plan_qty' => 'decimal:2',
        'plan_unit_price' => 'decimal:2',
        'plan_total' => 'decimal:2',
        'actual_qty' => 'decimal:2',
        'actual_unit_price' => 'decimal:2',
        'actual_total' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Get progress percentage
    public function getProgressPercentage()
    {
        if ($this->plan_total == 0) {
            return 0;
        }
        return round(($this->actual_total / $this->plan_total) * 100, 2);
    }

    // Get deviation
    public function getDeviation()
    {
        return $this->actual_total - $this->plan_total;
    }

    // Check if the item is a sub-header (no input allowed)
    public function isSubHeader()
    {
        // Items starting with "1. ", "2. ", etc or exactly "Overhead" are sub-headers
        return preg_match('/^\d+\.\s/', $this->item_name) || $this->item_name === 'Overhead';
    }
}
