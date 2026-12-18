<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SharesWorkspaceData;
use App\Repositories\CategoryRepository;
use App\Services\CategoryService;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class CategoryController extends Controller
{
    use SharesWorkspaceData;

    public function __construct(
        private CategoryService $categoryService,
        private ReportService $reportService,
        private CategoryRepository $categoryRepo,
    ) {}

    public function index(Request $request): View
    {
        $shared = $this->workspacePayload($request, $this->reportService, $this->categoryRepo);
        $jenisFilter = $request->query('jenis');
        $workspaceId = $request->user()->getWorkspaceUserId();

        $categoryList = $this->categoryService->getCategoriesByUser($workspaceId, $jenisFilter)
            ->loadCount('transactions');

        return view('categories.index', array_merge($shared, [
            'categoryList' => $categoryList,
            'jenisFilter' => $jenisFilter,
            'pageTitle' => 'Kategori',
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'in:MASUK,KELUAR'],
        ]);

        try {
            $this->categoryService->createCategory($request->user()->getWorkspaceUserId(), $data);
            return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
        } catch (InvalidArgumentException $e) {
            return redirect()->route('categories.index')->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'in:MASUK,KELUAR'],
        ]);

        try {
            $this->categoryService->updateCategory($id, $request->user()->getWorkspaceUserId(), $data);
            return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
        } catch (InvalidArgumentException $e) {
            return redirect()->route('categories.index')->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        try {
            $this->categoryService->deleteCategory($id, $request->user()->getWorkspaceUserId());
            return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
        } catch (InvalidArgumentException $e) {
            return redirect()->route('categories.index')->with('error', $e->getMessage());
        }
    }
}
