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
    public function getIndex(): View
    {
        $categories = Category::query()
            ->whereDoesntHave('parents')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        Category::loadDescendantTree($categories->getCollection());

        return view('modules.categories.index', [
            'categories' => $categories,
            'categoryCount' => Category::query()->count(),
        ]);
    }

    public function getCreate(): View
    {
        return view('modules.categories.store', [
            'category' => new Category,
            'parentCategories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function postCreate(CreateCategoryRequest $request): RedirectResponse
    {
        $category = Category::query()->create($request->safe()->only(['name', 'slug', 'description']));

        $this->syncParents($category, $request->validated('parent_ids'));

        return redirect()
            ->route('management.categories.index')
            ->with('status', trans('Category added successfully.'));
    }

    public function importCategories(ImportCategoriesRequest $request): RedirectResponse
    {
        try {
            Excel::import(new CategoriesImport, $request->file('file'));
        } catch (ExcelValidationException $exception) {
            $messages = collect($exception->failures())
                ->flatMap(fn ($failure): array => $failure->toArray())
                ->all();

            return back()->withErrors(['file' => $messages]);
        }

        return redirect()
            ->route('management.categories.index')
            ->with('status', trans('Categories have been successfully imported.'));
    }

    public function downloadCategoryImportTemplate(): BinaryFileResponse
    {
        return Excel::download(new CategoryImportTemplateExport, 'category-import-template.xlsx');
    }

    public function getDetail(Category $category): View
    {
        $category->load('parents');

        $parentCategories = Category::query()
            ->orderBy('name')
            ->get()
            ->reject(fn (Category $parentCategory): bool => $parentCategory->is($category));

        return view('modules.categories.store', [
            'category' => $category,
            'parentCategories' => $parentCategories,
        ]);
    }

    public function putUpdate(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->safe()->only(['name', 'slug', 'description']));

        $this->syncParents($category, $request->validated('parent_ids'));

        return redirect()
            ->route('management.categories.index')
            ->with('status', trans('The category has been successfully updated.'));
    }

    public function getDelete(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return redirect()
                ->route('management.categories.index')
                ->with('error', trans('A category that has subcategories cannot be deleted.'));
        }

        $category->delete();

        return redirect()
            ->route('management.categories.index')
            ->with('status', trans('Category successfully deleted.'));
    }

    /**
     * @param  array<int, mixed>|null  $parentIds
     */
    private function syncParents(Category $category, ?array $parentIds): void
    {
        $ids = [];

        foreach ($parentIds ?? [] as $parentId) {
            if (! is_numeric($parentId)) {
                continue;
            }

            $id = (int) $parentId;

            if ($id === (int) $category->getKey()) {
                continue;
            }

            $ids[$id] = $id;
        }

        $category->parents()->sync(array_values($ids));
    }
}
