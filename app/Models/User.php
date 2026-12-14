<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'full_name', 'login', 'phone', 'role', 'is_active', 'email', 'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isMaster(): bool { return $this->role === 'master'; }
    public function isClient(): bool { return $this->role === 'client'; }

    public function cars() { return $this->hasMany(Car::class); }
    public function applications() { return $this->hasMany(Application::class); }
    public function masterApplications() { return $this->hasMany(Application::class, 'master_id'); }
    public function services() { return $this->belongsToMany(Service::class, 'master_service')->withTimestamps(); }
    
    // Алиас для админки
    public function specializations() { return $this->belongsToMany(Service::class, 'master_service')->withTimestamps(); }
    
    public function reviews() { return $this->hasMany(Review::class); }
}