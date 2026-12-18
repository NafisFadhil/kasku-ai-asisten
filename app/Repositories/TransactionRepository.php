<?php

namespace App\Repositories;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class TransactionRepository
{
    public function insert(Transaction $tx): int
    {
        $tx->save();
        return (int) $tx->id_transaksi;
    }

    public function getByUserAndPeriode(int $userId, array $filter = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->buildFilterQuery($userId, $filter)
            ->with('category')
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->orderByDesc('id_transaksi')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getAllByUserAndPeriode(int $userId, array $filter = []): Collection
    {
        return $this->buildFilterQuery($userId, $filter)
            ->with('category')
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->orderByDesc('id_transaksi')
            ->get();
    }

    public function findByIdAndUser(int $id, int $userId): ?Transaction
    {
        return Transaction::with('category')
            ->where('id_transaksi', $id)
            ->where('id_user', $userId)
            ->first();
    }

    public function findLastByUser(int $userId): ?Transaction
    {
        return Transaction::with('category')
            ->where('id_user', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id_transaksi')
            ->first();
    }

    public function deleteById(int $id): bool
    {
        return Transaction::where('id_transaksi', $id)->delete() > 0;
    }

    public function sumByTipe(int $userId, string $jenis): float
    {
        return (float) Transaction::where('id_user', $userId)
            ->where('jenis', strtoupper($jenis))
            ->sum('nominal');
    }

    public function sumByTipeAndPeriode(int $userId, string $jenis, Carbon $tAwal, Carbon $tAkhir): float
    {
        return (float) Transaction::where('id_user', $userId)
            ->where('jenis', strtoupper($jenis))
            ->whereBetween('tanggal', [$tAwal->toDateString(), $tAkhir->toDateString()])
            ->sum('nominal');
    }

    public function countByUserAndPeriode(int $userId, ?Carbon $tAwal = null, ?Carbon $tAkhir = null): int
    {
        $query = Transaction::where('id_user', $userId);
        if ($tAwal !== null && $tAkhir !== null) {
            $query->whereBetween('tanggal', [$tAwal->toDateString(), $tAkhir->toDateString()]);
        }

        return $query->count();
    }

    public function getMonthlyTrend(int $userId, int $months = 6, ?Carbon $endMonth = null): array
    {
        $end = ($endMonth ? $endMonth->copy() : Carbon::now('Asia/Jakarta'))->endOfMonth();
        $start = $end->copy()->subMonthsNoOverflow($months - 1)->startOfMonth();

        $txs = Transaction::where('id_user', $userId)
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->get(['tanggal', 'jenis', 'nominal']);

        $buckets = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $m = $end->copy()->subMonthsNoOverflow($i);
            $key = $m->format('Y-m');
            $buckets[$key] = [
                'key' => $key,
                'label' => $m->locale('id')->translatedFormat('M'),
                'full_label' => $m->locale('id')->translatedFormat('F Y'),
                'masuk' => 0.0,
                'keluar' => 0.0,
                'is_current' => $i === 0,
            ];
        }

        foreach ($txs as $tx) {
            $key = Carbon::parse($tx->tanggal)->format('Y-m');
            if (! isset($buckets[$key])) {
                continue;
            }
            if (strtoupper($tx->jenis) === 'MASUK') {
                $buckets[$key]['masuk'] += (float) $tx->nominal;
            } else {
                $buckets[$key]['keluar'] += (float) $tx->nominal;
            }
        }

        return array_values($buckets);
    }

    private function buildFilterQuery(int $userId, array $filter): Builder
    {
        $query = Transaction::where('id_user', $userId);

        if (! empty($filter['start']) && ! empty($filter['end'])) {
            $query->whereBetween('tanggal', [$filter['start'], $filter['end']]);
        }

        if (! empty($filter['jenis']) && in_array(strtoupper($filter['jenis']), ['MASUK', 'KELUAR'], true)) {
            $query->where('jenis', strtoupper($filter['jenis']));
        }

        if (! empty($filter['id_kategori'])) {
            $query->where('id_kategori', (int) $filter['id_kategori']);
        }

        if (! empty($filter['search'])) {
            $search = '%' . strtolower(trim($filter['search'])) . '%';
            $query->whereRaw('LOWER(deskripsi) LIKE ?', [$search]);
        }

        return $query;
    }
}
