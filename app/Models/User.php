<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;



#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'tanggal_lahir',
    'nomor_telepon',
    'alamat',
    'jenis_kelamin',
    'bio',
    'foto_profil'
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     * 
     * 
     */

    public function pesanans()
    {
        return $this->hasMany(\App\Models\Pesanan::class);
    }
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function keranjangs()
    {
        return $this->hasMany(Keranjang::class);
    }
}
