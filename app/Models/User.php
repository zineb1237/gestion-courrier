<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'nom', 'prenom', 'username', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function courriers(): HasMany
    {
        return $this->hasMany(Courrier::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getDisplayNameAttribute(): string
    {
        $full = trim(($this->nom ?? '').' '.($this->prenom ?? ''));

        return $full !== '' ? $full : $this->name;
    }

    public function getInitialsAttribute(): string
    {
        $nom = trim($this->nom ?? '');
        $prenom = trim($this->prenom ?? '');

        if ($nom !== '' && $prenom !== '') {
            return mb_strtoupper(mb_substr($prenom, 0, 1).mb_substr($nom, 0, 1));
        }

        return mb_strtoupper(mb_substr($this->display_name, 0, 2));
    }
}
