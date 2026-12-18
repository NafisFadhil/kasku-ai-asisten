<?php

namespace App\Http\Controllers\Concerns;

use App\Models\ChatMessage;
use App\Repositories\CategoryRepository;
use App\Services\ReportService;
use Illuminate\Http\Request;

trait SharesWorkspaceData
{
    protected function workspacePayload(
        Request $request,
        ReportService $reportService,
        CategoryRepository $categoryRepo
    ): array {
        $user = $request->user();
        $workspaceId = $user->getWorkspaceUserId();
        $period = $reportService->resolvePeriod($request->only(['preset', 'start', 'end']));
        $ringkasan = $reportService->getDashboardData($user, $period);

        $chatMessages = ChatMessage::where('id_user', $workspaceId)
            ->orderBy('created_at')
            ->orderBy('id')
            ->take(40)
            ->get();

        $categories = $categoryRepo->findByUserId($workspaceId);

        return [
            'authUser' => $user,
            'period' => $period,
            'ringkasan' => $ringkasan,
            'chatMessages' => $chatMessages,
            'categories' => $categories,
        ];
    }
}
