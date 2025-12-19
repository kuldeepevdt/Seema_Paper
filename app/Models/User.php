<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'password',
        'employee_code',
        'email',
        'phone',
        'dob',
        'anniversary_date',
        'location',
        'experience',
        'role_id',
        'designation',
        'image',
        'reporting_manager_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Role relationship
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Optional: Reporting Manager relationship
    public function reportingManager()
    {
        return $this->belongsTo(User::class, 'reporting_manager_id');
    }
}
