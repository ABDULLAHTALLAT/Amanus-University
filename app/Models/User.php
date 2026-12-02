<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Account of a student, editor or administrator. Role and security columns are guarded from mass assignment.
 *
 * @author abdullah
 */
class User extends Authenticatable
{
    public const ADMIN = 'admin';
    public const EDITOR = 'editor';
    public const STUDENT = 'student';

    /** Role and security columns are deliberately not mass assignable. */
    // Roles are assigned with forceFill() in trusted code only, never from request data.
    protected $fillable = ['name', 'email', 'password', 'student_number', 'program_id', 'study_year', 'phone'];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
            // The shared secret and recovery hashes are encrypted at rest.
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ADMIN;
    }

    public function isStaff(): bool
    {
        return in_array($this->role, [self::ADMIN, self::EDITOR], true);
    }

    public function hasTwoFactor(): bool
    {
        return $this->two_factor_confirmed_at !== null;
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
