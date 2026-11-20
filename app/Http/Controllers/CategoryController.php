<?php

namespace App\Http\Controllers;

use App\Exports\CategoryImportTemplateExport;
use App\Http\Requests\CreateCategoryRequest;
use App\Http\Requests\ImportCategoriesRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Imports\CategoriesImport;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException as ExcelValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('category-management', [
            'categories' => $categories,
        ]);
    }

    public function addCategory(CreateCategoryRequest $request): RedirectResponse
    {
        Category::query()->create($request->safe()->except(['parent_slug']));

        return redirect()
            ->route('profileCategories')
            ->with('status', 'Kategori başarıyla eklendi.');
    }

    public function importCategories(ImportCategoriesRequest $request): RedirectResponse
    {
        try {
            Excel::import(new CategoriesImport(), $request->file('file'));
        } catch (ExcelValidationException $exception) {
            $messages = collect($exception->failures())
                ->flatMap(fn ($failure): array => $failure->toArray())
                ->all();

            return back()->withErrors(['file' => $messages]);
        }

        return redirect()
            ->route('profileCategories')
            ->with('status', 'Kategoriler başarıyla içe aktarıldı.');
    }

    public function downloadCategoryImportTemplate(): BinaryFileResponse
    {
        return Excel::download(new CategoryImportTemplateExport(), 'category-import-template.xlsx');
    }

    public function editCategory(Category $category): View
    {
        $parentCategories = Category::query()
            ->orderBy('name')
            ->get()
            ->reject(fn (Category $parentCategory) => $parentCategory->is($category));

        return view('category-edit', [
            'category' => $category,
            'parentCategories' => $parentCategories,
        ]);
    }

    public function updateCategory(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->safe()->except(['parent_slug']));

        return redirect()
            ->route('profileCategories')
            ->with('status', 'Kategori başarıyla güncellendi.');
    }

    public function deleteCategory(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return redirect()
                ->route('profileCategories')
                ->with('error', 'Alt kategorileri olan kategori silinemez.');
        }

        $category->delete();

        return redirect()
            ->route('profileCategories')
            ->with('status', 'Kategori başarıyla silindi.');
    }
}
