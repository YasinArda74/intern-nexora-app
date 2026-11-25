<?php

namespace App\Http\Controllers;

use App\Exports\BrandImportTemplateExport;
use App\Http\Requests\BrandRequest;
use App\Http\Requests\ImportBrandsRequest;
use App\Imports\BrandsImport;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException as ExcelValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BrandController extends Controller
{
    public function index()
    {
        return view('modules.brands.index', [
            'brands' => Brand::query()->orderByDesc('id')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('modules.brands.form', [
            'brand' => new Brand,
        ]);
    }

    public function store(BrandRequest $request)
    {
        Brand::query()->create($request->validated());

        return redirect()
            ->route('management.brands.index')
            ->with('status', trans('Brand has been created!'));
    }

    public function edit(Brand $brand)
    {
        return view('modules.brands.form', [
            'brand' => $brand,
        ]);
    }

    public function update(BrandRequest $request, Brand $brand)
    {
        $brand->update($request->validated());

        return redirect()
            ->route('management.brands.index')
            ->with('status', trans('Brand has been updated!'));
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();

        return redirect()
            ->route('management.brands.index')
            ->with('status', trans('Brand has been deleted!'));
    }

    public function import(ImportBrandsRequest $request): RedirectResponse
    {
        try {
            Excel::import(new BrandsImport, $request->file('file'));
        } catch (ExcelValidationException $exception) {
            $messages = collect($exception->failures())
                ->flatMap(fn ($failure): array => $failure->toArray())
                ->all();

            return back()->withErrors(['file' => $messages]);
        }

        return redirect()
            ->route('management.brands.index')
            ->with('status', trans('Brands have been successfully imported.'));
    }

    public function downloadImportTemplate(): BinaryFileResponse
    {
        return Excel::download(new BrandImportTemplateExport, 'brand-import-template.xlsx');
    }
}
