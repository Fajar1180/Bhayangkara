<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active' => 'boolean',
        ];
    }

    // Relationships
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function member()
    {
        return $this->hasOne(Member::class);
    }

    public function eventsAsPembina()
    {
        return $this->hasMany(Event::class, 'pembina_id');
    }

    public function createdAttendances()
    {
        return $this->hasMany(Attendance::class, 'created_by');
    }

    public function updatedAttendances()
    {
        return $this->hasMany(Attendance::class, 'updated_by');
    }

    public function createdScores()
    {
        return $this->hasMany(Score::class, 'created_by');
    }

    public function updatedScores()
    {
        return $this->hasMany(Score::class, 'updated_by');
    }

    public function createdMaterials()
    {
        return $this->hasMany(Material::class, 'created_by');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    // Helper methods
    public function isAdmin()
    {
        return $this->role && $this->role->slug === 'admin';
    }

    public function isPembina()
    {
        return $this->role && $this->role->slug === 'pembina';
    }

    public function isAnggota()
    {
        return $this->role && $this->role->slug === 'anggota';
    }
}

