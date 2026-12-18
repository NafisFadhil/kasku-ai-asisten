<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'workspace_owner_id',
        'chat_id',
        'nama',
        'email',
        'password_hash',
        'nama_usaha',
        'nama_pemilik',
        'peran_akses',
        'modal_awal',
        'is_active',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'modal_awal' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public function hasRole(string $role): bool
    {
        return $this->peran_akses === $role;
    }

    public function getWorkspaceUserId(): int
    {
        return (int) ($this->workspace_owner_id ?? $this->id_user);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->peran_akses) {
            'pemilik_umkm' => 'Pemilik UMKM',
            'staf_keuangan' => 'Staf Keuangan',
            'konsultan_umkm' => 'Konsultan UMKM',
            default => 'Pengguna',
        };
    }

    public function workspaceOwner(): BelongsTo
    {
        return $this->belongsTo(self::class, 'workspace_owner_id', 'id_user');
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'id_user', 'id_user');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'id_user', 'id_user');
    }
}
