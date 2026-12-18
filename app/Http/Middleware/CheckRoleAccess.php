<?php

namespace App\Http\Middleware;

use App\Services\AuthService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleAccess
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function handle(Request $request, Closure $next, string ...$features): Response
    {
        $user = $request->user();

        if (! $user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Silakan login terlebih dahulu.'], 401)
                : redirect()->route('login');
        }

        $authorized = empty($features);
        foreach ($features as $feature) {
            if ($this->authService->checkRoleAccess($user, $feature)) {
                $authorized = true;
                break;
            }
        }

        if (! $authorized) {
            $msg = 'Akses ditolak: peran ' . $user->role_label . ' tidak memiliki izin untuk tindakan ini.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $msg], 403);
            }

            return redirect()->back()->with('error', $msg);
        }

        return $next($request);
    }
}
