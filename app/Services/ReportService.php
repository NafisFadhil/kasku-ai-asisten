<?php

namespace App\Services;

use App\Domain\RingkasanKeuangan;
use App\Exports\FinancialReportExport;
use App\Models\User;
use App\Repositories\TransactionRepository;
use App\Repositories\UserRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;

class ReportService
{
    public function __construct(
        private TransactionRepository $txRepo,
        private UserRepository $userRepo
    ) {}

    public function resolvePeriod(array $input): array
    {
        $now = Carbon::now('Asia/Jakarta');
        $preset = $input['preset'] ?? 'bulan_ini';

        if (! empty($input['start']) && ! empty($input['end'])) {
            $start = Carbon::parse($input['start'], 'Asia/Jakarta')->startOfDay();
            $end = Carbon::parse($input['end'], 'Asia/Jakarta')->endOfDay();
            if ($start->gt($end)) {
                [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
            }
            $preset = 'kustom';
        } else {
            [$start, $end] = match ($preset) {
                'hari_ini' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
                'minggu_ini' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
                'bulan_lalu' => [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()],
                'enam_bulan' => [$now->copy()->subMonthsNoOverflow(5)->startOfMonth(), $now->copy()->endOfMonth()],
                'semua' => [$now->copy()->subYears(5)->startOfDay(), $now->copy()->endOfDay()],
                default => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            };
        }

        $label = $preset === 'semua'
            ? 'Semua Periode'
            : ($start->isSameDay($end)
                ? $start->locale('id')->translatedFormat('j F Y')
                : ($start->isSameMonth($end)
                    ? $start->day . '–' . $end->day . ' ' . $end->locale('id')->translatedFormat('F Y')
                    : $start->locale('id')->translatedFormat('d M Y') . ' – ' . $end->locale('id')->translatedFormat('d M Y')));

        return [
            'preset' => $preset,
            'start' => $start,
            'end' => $end,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'label' => $label,
            'month_label' => $end->locale('id')->translatedFormat('F Y'),
        ];
    }

    public function getDashboardData(User $user, array $periodFilter): RingkasanKeuangan
    {
        $workspaceId = $user->getWorkspaceUserId();
        $owner = $this->resolveWorkspaceOwner($user);

        /** @var Carbon $start */
        $start = $periodFilter['start'];
        /** @var Carbon $end */
        $end = $periodFilter['end'];

        $txList = $this->txRepo->getAllByUserAndPeriode($workspaceId, [
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
        ]);

        $ringkasan = new RingkasanKeuangan(periode: $periodFilter['label']);
        $ringkasan->hitungLabaRugi($txList);
        $ringkasan->susunNeraca((float) ($owner->modal_awal ?? 0));
        $ringkasan->trenBulanan = $this->txRepo->getMonthlyTrend($workspaceId, 6);

        // Hitung persentase perubahan dibanding bulan sebelumnya
        $prevStart = $start->copy()->subMonthNoOverflow()->startOfMonth();
        $prevEnd = $start->copy()->subMonthNoOverflow()->endOfMonth();
        $prevMasuk = $this->txRepo->sumByTipeAndPeriode($workspaceId, 'MASUK', $prevStart, $prevEnd);
        $prevKeluar = $this->txRepo->sumByTipeAndPeriode($workspaceId, 'KELUAR', $prevStart, $prevEnd);

        $ringkasan->incomeGrowthPercent = $prevMasuk > 0
            ? round((($ringkasan->totalMasuk - $prevMasuk) / $prevMasuk) * 100, 1)
            : 0.0;
        $ringkasan->expenseGrowthPercent = $prevKeluar > 0
            ? round((($ringkasan->totalKeluar - $prevKeluar) / $prevKeluar) * 100, 1)
            : 0.0;

        return $ringkasan;
    }

    public function generateLabaRugi(User $user, Carbon $tAwal, Carbon $tAkhir, string $periodeLabel = ''): RingkasanKeuangan
    {
        $workspaceId = $user->getWorkspaceUserId();
        $txList = $this->txRepo->getAllByUserAndPeriode($workspaceId, [
            'start' => $tAwal->toDateString(),
            'end' => $tAkhir->toDateString(),
        ]);

        $ringkasan = new RingkasanKeuangan(
            periode: $periodeLabel ?: ($tAwal->day . '–' . $tAkhir->day . ' ' . $tAkhir->locale('id')->translatedFormat('F Y'))
        );
        $ringkasan->hitungLabaRugi($txList);

        return $ringkasan;
    }

    public function generateNeraca(User $user, Carbon $tAwal, Carbon $tAkhir, string $periodeLabel = ''): RingkasanKeuangan
    {
        $owner = $this->resolveWorkspaceOwner($user);
        $ringkasan = $this->generateLabaRugi($user, $tAwal, $tAkhir, $periodeLabel);
        $ringkasan->susunNeraca((float) ($owner->modal_awal ?? 0));

        return $ringkasan;
    }

    public function exportFile(User $user, RingkasanKeuangan $ringkasan, iterable $transactions, string $format): string
    {
        $format = strtolower($format);
        $exportDir = storage_path('app/exports');
        if (! File::exists($exportDir)) {
            File::makeDirectory($exportDir, 0755, true);
        }

        $slug = 'kasku-laporan-' . Carbon::now('Asia/Jakarta')->format('Ymd-His');

        if ($format === 'pdf') {
            $filePath = $exportDir . '/' . $slug . '.pdf';
            $pdf = Pdf::loadView('exports.report-pdf', [
                'user' => $this->resolveWorkspaceOwner($user),
                'ringkasan' => $ringkasan,
                'transactions' => $transactions,
            ])->setPaper('a4', 'portrait');
            $pdf->save($filePath);

            return $filePath;
        }

        if ($format === 'xlsx') {
            $relativePath = 'exports/' . $slug . '.xlsx';
            Excel::store(new FinancialReportExport($this->resolveWorkspaceOwner($user), $ringkasan, $transactions), $relativePath, 'local');

            return storage_path('app/private/' . $relativePath);
        }

        // Format CSV (Bahasa Indonesia + UTF-8 BOM agar rapi di Excel)
        $filePath = $exportDir . '/' . $slug . '.csv';
        $handle = fopen($filePath, 'w');
        fwrite($handle, "\xEF\xBB\xBF");
        $exportData = (new FinancialReportExport($this->resolveWorkspaceOwner($user), $ringkasan, $transactions))->array();
        foreach ($exportData as $row) {
            fputcsv($handle, $row);
        }
        fclose($handle);

        return $filePath;
    }

    private function resolveWorkspaceOwner(User $user): User
    {
        if ($user->workspace_owner_id !== null) {
            return $this->userRepo->findById((int) $user->workspace_owner_id) ?? $user;
        }

        return $user;
    }
}
