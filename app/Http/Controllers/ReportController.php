<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SharesWorkspaceData;
use App\Repositories\CategoryRepository;
use App\Repositories\TransactionRepository;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    use SharesWorkspaceData;

    public function __construct(
        private ReportService $reportService,
        private CategoryRepository $categoryRepo,
        private TransactionRepository $txRepo,
    ) {}

    public function dashboard(Request $request): View
    {
        $shared = $this->workspacePayload($request, $this->reportService, $this->categoryRepo);
        $workspaceId = $request->user()->getWorkspaceUserId();

        $recentTransactions = $this->txRepo->getByUserAndPeriode($workspaceId, [
            'start' => $shared['period']['start_date'],
            'end' => $shared['period']['end_date'],
        ], 4);

        return view('dashboard.index', array_merge($shared, [
            'recentTransactions' => $recentTransactions,
            'pageTitle' => 'Dashboard',
        ]));
    }

    public function profitLoss(Request $request): View
    {
        $shared = $this->workspacePayload($request, $this->reportService, $this->categoryRepo);

        return view('reports.profit-loss', array_merge($shared, [
            'pageTitle' => 'Profit/Loss',
        ]));
    }

    public function balanceSheet(Request $request): View
    {
        $shared = $this->workspacePayload($request, $this->reportService, $this->categoryRepo);

        return view('reports.balance-sheet', array_merge($shared, [
            'pageTitle' => 'Balance Sheet',
        ]));
    }

    public function previewPdf(Request $request): JsonResponse
    {
        $user = $request->user();
        $period = $this->reportService->resolvePeriod($request->only(['preset', 'start', 'end']));
        $ringkasan = $this->reportService->getDashboardData($user, $period);

        return response()->json([
            'ok' => true,
            'nama_usaha' => $user->nama_usaha,
            'periode' => $period['label'],
            'month_label' => $period['month_label'],
            'summary' => $ringkasan->toArray(),
        ]);
    }

    public function export(Request $request, string $format): BinaryFileResponse
    {
        $format = strtolower($format);
        abort_unless(in_array($format, ['pdf', 'xlsx', 'csv'], true), 400, 'Format ekspor tidak didukung.');

        $user = $request->user();
        $workspaceId = $user->getWorkspaceUserId();
        $period = $this->reportService->resolvePeriod($request->only(['preset', 'start', 'end']));
        $ringkasan = $this->reportService->getDashboardData($user, $period);

        $transactions = $this->txRepo->getAllByUserAndPeriode($workspaceId, [
            'start' => $period['start_date'],
            'end' => $period['end_date'],
        ]);

        $filePath = $this->reportService->exportFile($user, $ringkasan, $transactions, $format);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}
