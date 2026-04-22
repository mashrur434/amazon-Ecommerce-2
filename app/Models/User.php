<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Filament\Models\Contracts\FilamentUser;


class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    // 👇 ADD THIS METHOD
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }
    public function watches()
{
    return $this->hasMany(WatchHistory::class);
}
public function v_ratings()
{
    return $this->hasMany(VRating::class);
}
}


