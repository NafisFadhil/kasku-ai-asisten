<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $table = 'transactions';

    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'id_user',
        'id_kategori',
        'tanggal',
        'jenis',
        'nominal',
        'deskripsi',
        'sumber',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'float',
        ];
    }

    public function isValidNominal(): bool
    {
        return (float) $this->nominal > 0;
    }

    public function belongsToUser(int $userId): bool
    {
        return (int) $this->id_user === $userId;
    }

    public function getSignedAmount(): float
    {
        return strtoupper($this->jenis) === 'MASUK'
            ? (float) $this->nominal
            : -1 * (float) $this->nominal;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_kategori', 'id_kategori');
    }
}
