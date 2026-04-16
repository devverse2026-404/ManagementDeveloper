<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectFinanceItem extends Model
{
    protected $fillable = ['project_id', 'category_id', 'nama_item', 'plan_amount', 'actual_amount', 'progress_percent'];

    protected static function booted()
    {
        static::saving(function ($item) {
            $item->deviation = $item->plan_amount - $item->actual_amount;
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
