<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name',
        'company_code',
        'description',
        'address',
        'city',
        'province',
        'phone',
        'email',
        'website',
        'pic_name',
        'pic_phone',
        'pic_email',
        'created_by',
        'logo',
        'header_title',
        'header_subtitle',
    ];

    /**
     * Get all users associated with this company
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all employees of this company
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    /**
     * Get the user who created this company
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all projects assigned to this company
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
