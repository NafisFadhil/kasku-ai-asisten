<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'categories';

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'id_user',
        'nama_kategori',
        'jenis',
    ];

    public function isPemasukan(): bool
    {
        return strtoupper($this->jenis) === 'MASUK';
    }

    public function belongsToUser(int $userId): bool
    {
        return (int) $this->id_user === $userId;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'id_kategori', 'id_kategori');
    }
}
