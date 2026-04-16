<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = [
        'company_id',
        'name',
        'email',
        'phone',
        'position',
        'department',
        'start_date',
        'identification_number',
        'address',
        'status',
        'created_by',
        'user_id',
    ];

    protected $casts = [
        'start_date' => 'date',
    ];

    /**
     * Get the company that employs this employee
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the user who created this employee record
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user account for this employee
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
