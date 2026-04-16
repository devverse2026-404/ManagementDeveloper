<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\EmailVerificationCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'project_id',
        'company_id',
        'email_verification_code',
        'email_verification_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_verification_code',
        'email_verification_expires_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_verification_expires_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function employeeRecords()
    {
        return $this->hasMany(Employee::class, 'created_by');
    }

    public function employeeDetail()
    {
        return $this->hasOne(Employee::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdminOperator(): bool
    {
        return $this->role === 'admin_operator';
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function isPegawai(): bool
    {
        return $this->role === 'pegawai';
    }

    public function isAdmin(): bool
    {
        // For backwards compatibility
        return $this->role === 'admin_operator';
    }

    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    public function generateEmailVerificationCode(): void
    {
        $this->email_verification_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->email_verification_expires_at = now()->addMinutes(30);
        $this->save();
    }

    public function sendEmailVerificationCode(): void
    {
        $this->notify(new EmailVerificationCode($this->email_verification_code, $this->email_verification_expires_at));
    }
}
