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
        'email',
        'password',
        'role',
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
        ];
    }

    const ROLE_ADMIN = 'admin';
    const ROLE_MANAGER = 'manager';
    const ROLE_RECEPTIONNISTE = 'receptionniste';

    
     // Relation: Un utilisateur peut enregistrer plusieurs visites
     
    public function visites()
    {
        return $this->hasMany(Visite::class);
    }

   
     // Vérifier si l'utilisateur est admin
     
    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    
     // Vérifier si l'utilisateur est manager
     
    public function isManager()
    {
        return $this->role === self::ROLE_MANAGER;
    }

    // Vérifier si l'utilisateur est réceptionniste
     

    public function isReceptionniste()
    {
        return $this->role === self::ROLE_RECEPTIONNISTE;
    }

  // Vérifier si l'utilisateur a un rôle spécifique
     
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    // Vérifier si l'utilisateur a au moins un des rôles spécifiés
     
    public function hasAnyRole(array $roles)
    {
        return in_array($this->role, $roles);
    }

     //Scope pour filtrer par rôle
     
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

   // Obtenir le nom du rôle formaté
    
    public function getRoleNameAttribute()
    {
        return match($this->role) {
            self::ROLE_ADMIN => 'Administrateur',
            self::ROLE_MANAGER => 'Manager',
            self::ROLE_RECEPTIONNISTE => 'Réceptionniste',
            default => 'Utilisateur',
        };
    }
}