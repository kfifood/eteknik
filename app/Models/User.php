<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

class User extends Authenticatable
{
   use Notifiable;

    protected $fillable = [
        'username',
        'password',
        'full_name',
        'role',
        'phone',
        'department',
        'is_active',
        'login_at',
        'last_login_at',
        'rfid_code'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'login_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    // Method untuk mencari user berdasarkan RFID
    public static function findByRfid($rfidCode)
    {
        return static::where('rfid_code', $rfidCode)
                    ->where('is_active', true)
                    ->first();
    }


    // Method untuk cek role
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public function isSuperadmin()
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isManager()
    {
        return $this->role === 'manager';
    }

    public function isSupervisor()
    {
        return $this->role === 'supervisor';
    }

    public function isTechnician()
    {
        return $this->role === 'technician';
    }

    public function isActive()
    {
        return $this->is_active;
    }
}