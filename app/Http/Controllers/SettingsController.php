<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SharesWorkspaceData;
use App\Models\ChatMessage;
use App\Repositories\CategoryRepository;
use App\Services\ReportService;
use App\Services\TelegramBotService;
use Database\Seeders\DemoKaskuSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettingsController extends Controller
{
    use SharesWorkspaceData;

    public function __construct(
        private ReportService $reportService,
        private CategoryRepository $categoryRepo,
        private TelegramBotService $telegramBotService,
    ) {}

    public function index(Request $request): View
    {
        $shared = $this->workspacePayload($request, $this->reportService, $this->categoryRepo);

        return view('settings.index', array_merge($shared, [
            'telegramConfigured' => $this->telegramBotService->isConfigured(),
            'botUsername' => config('telegram.bot_username', 'kasku_umkm_bot'),
            'pageTitle' => 'Pengaturan',
        ]));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:150'],
            'nama_pemilik' => ['required', 'string', 'max:100'],
            'modal_awal' => ['required', 'numeric', 'min:0'],
        ]);

        $user = $request->user();
        $user->update($data);

        return redirect()->route('settings.index')->with('success', 'Profil usaha dan modal awal berhasil diperbarui.');
    }

    public function updateTelegramLink(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'chat_id' => ['nullable', 'string', 'max:100'],
        ]);

        $user = $request->user();
        $user->chat_id = $data['chat_id'] ? trim($data['chat_id']) : null;
        $user->save();

        return redirect()->route('settings.index')->with('success', 'Telegram Chat ID berhasil disimpan.');
    }

    public function resetDemoData(Request $request): RedirectResponse
    {
        DB::transaction(function () {
            ChatMessage::query()->delete();
            DB::table('transactions')->delete();
            DB::table('categories')->delete();
            DB::table('users')->delete();
        });

        app(DemoKaskuSeeder::class)->run();

        $owner = \App\Models\User::where('email', 'pemilik@tokosejahtera.id')->first();
        if ($owner) {
            Auth::login($owner);
        }

        return redirect()->route('dashboard')->with('success', 'Data contoh Toko Sejahtera berhasil direset ke kondisi awal.');
    }

    public function help(Request $request): View
    {
        $shared = $this->workspacePayload($request, $this->reportService, $this->categoryRepo);

        return view('help.index', array_merge($shared, [
            'pageTitle' => 'Pusat bantuan',
        ]));
    }
}
