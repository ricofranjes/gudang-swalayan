<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Izinkan field ini untuk mass assignment (supaya User::create() tidak error)
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'is_active',
    ];

    // Relasi ke Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Cek apakah user punya role tertentu
    public function hasRole($roleName)
    {
        return $this->role && $this->role->name === $roleName;
    }

    public function isKepalaGudang()
    {
        return $this->hasRole('kepala_gudang');
    }

    public function isStafGudang()
    {
        return $this->hasRole('staf_gudang');
    }

    public function isPegawai()
    {
        return $this->hasRole('pegawai');
    }

    public function requests()
    {
        return $this->hasMany(Request::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function unreadNotifications()
    {
        return $this->notifications()->where('is_read', false);
    }

    public function unreadNotificationsCount()
    {
        return $this->unreadNotifications()->count();
    }

    public function unreadNotificationsCountByType($type)
    {
        return $this->unreadNotifications()->where('type', $type)->count();
    }

    // (opsional) hidden dan casts bawaan Laravel bisa tetap kamu biarkan
    // protected $hidden = [...];
    // protected $casts = [...];
}
