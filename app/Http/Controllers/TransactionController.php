<?php

namespace App\Http\Controllers;

use App\Domain\PesanChat;
use App\Http\Controllers\Concerns\SharesWorkspaceData;
use App\Repositories\CategoryRepository;
use App\Repositories\TransactionRepository;
use App\Services\ReportService;
use App\Services\TelegramBotService;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class TransactionController extends Controller
{
    use SharesWorkspaceData;

    public function __construct(
        private TransactionService $txService,
        private ReportService $reportService,
        private CategoryRepository $categoryRepo,
        private TransactionRepository $txRepo,
        private TelegramBotService $telegramBotService,
    ) {}

    public function indexHistory(Request $request): View
    {
        $shared = $this->workspacePayload($request, $this->reportService, $this->categoryRepo);
        $workspaceId = $request->user()->getWorkspaceUserId();

        $filter = [
            'start' => $shared['period']['start_date'],
            'end' => $shared['period']['end_date'],
            'jenis' => $request->query('jenis'),
            'id_kategori' => $request->query('id_kategori'),
            'search' => $request->query('search'),
        ];

        $transactions = $this->txService->getTransactionHistory($workspaceId, $filter, 8);

        return view('transactions.index', array_merge($shared, [
            'transactions' => $transactions,
            'filter' => $filter,
            'pageTitle' => 'Transactions',
        ]));
    }

    public function show(Request $request, int $id): View
    {
        $shared = $this->workspacePayload($request, $this->reportService, $this->categoryRepo);
        $workspaceId = $request->user()->getWorkspaceUserId();
        $transaction = $this->txRepo->findByIdAndUser($id, $workspaceId);

        abort_if($transaction === null, 404, 'Transaksi tidak ditemukan.');

        return view('transactions.show', array_merge($shared, [
            'transaction' => $transaction,
            'pageTitle' => 'Detail transaksi',
        ]));
    }

    public function storeWebTransaction(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis' => ['required', 'in:MASUK,KELUAR'],
            'nominal' => ['required', 'numeric', 'min:1'],
            'id_kategori' => ['required', 'integer'],
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->txService->recordFromWeb($request->user()->getWorkspaceUserId(), $data);
            return redirect()->back()->with('success', 'Transaksi berhasil dicatat.');
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cancelLast(Request $request): RedirectResponse
    {
        $deleted = $this->txService->cancelLastTransaction($request->user()->getWorkspaceUserId());
        if ($deleted === null) {
            return redirect()->back()->with('error', 'Tidak ada transaksi yang dapat dibatalkan.');
        }

        return redirect()->back()->with(
            'success',
            'Transaksi terakhir ("' . $deleted->deskripsi . '" Rp' . number_format($deleted->nominal, 0, ',', '.') . ') berhasil dibatalkan.'
        );
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        try {
            $this->txService->deleteTransactionById($id, $request->user()->getWorkspaceUserId());
            return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function assistantPage(Request $request): View
    {
        $shared = $this->workspacePayload($request, $this->reportService, $this->categoryRepo);

        return view('assistant.index', array_merge($shared, [
            'pageTitle' => 'Asisten Kasku',
        ]));
    }

    public function previewFromChat(Request $request): JsonResponse
    {
        $request->validate(['message' => ['required', 'string', 'max:300']]);
        $user = $request->user();
        $pesan = new PesanChat((string) ($user->chat_id ?? 'web_' . $user->id_user), $request->input('message'));
        $pesan->parseTeks();

        try {
            $preview = $this->txService->previewFromChat($user->getWorkspaceUserId(), $pesan);
            return response()->json(['ok' => true, 'preview' => $preview]);
        } catch (InvalidArgumentException $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function handleWebChatMessage(Request $request): JsonResponse
    {
        $request->validate(['message' => ['required', 'string', 'max:300']]);
        $user = $request->user();
        $chatId = (string) ($user->chat_id ?? 'web_' . $user->id_user);

        $result = $this->telegramBotService->processMessage(
            $chatId,
            $request->input('message'),
            'web_chat',
            $user
        );

        $period = $this->reportService->resolvePeriod($request->only(['preset', 'start', 'end']));
        $ringkasan = $this->reportService->getDashboardData($user, $period);

        return response()->json([
            'ok' => $result['ok'] ?? false,
            'reply' => $result['reply'] ?? '',
            'meta' => $result['meta'] ?? null,
            'summary' => $ringkasan->toArray(),
        ]);
    }
}
