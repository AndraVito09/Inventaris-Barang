<?php

namespace App\Models;

use App\Notifications\ResetPasswordAdmin;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable implements CanResetPasswordContract
{
    use CanResetPassword, Notifiable;

    protected $table = 'admin';
    protected $primaryKey = 'id_admin';

    public $timestamps = true;

    protected $fillable = [
        'nama_admin',
        'username',
        'email',
        'password',
        'foto',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function routeNotificationForMail(): ?string
    {
        return $this->email;
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordAdmin($token));
    }
}
