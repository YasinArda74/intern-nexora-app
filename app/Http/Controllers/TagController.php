<?php

namespace App\Http\Controllers;

use App\Exports\TagImportTemplateExport;
use App\Http\Requests\ImportTagsRequest;
use App\Http\Requests\TagRequest;
use App\Imports\TagsImport;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException as ExcelValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TagController extends Controller
{
    public function index(): View
    {
        return view('modules.tags.index', [
            'tags' => Tag::query()->orderByDesc('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('modules.tags.form', [
            'tag' => new Tag,
        ]);
    }

    public function store(TagRequest $request): RedirectResponse
    {
        $name = (string) $request->validated('name');

        Tag::query()->create([
            'name' => [
                'en' => $name,
                'tr' => $name,
            ],
        ]);

        return redirect()
            ->route('management.tags.index')
            ->with('status', trans('The tag has been added successfully.'));
    }

    public function edit(Tag $tag): View
    {
        return view('modules.tags.form', [
            'tag' => $tag,
        ]);
    }

    public function update(TagRequest $request, Tag $tag): RedirectResponse
    {
        $name = (string) $request->validated('name');

        $tag->update([
            'name' => [
                'en' => $name,
                'tr' => $name,
            ],
        ]);

        return redirect()
            ->route('management.tags.index')
            ->with('status', trans('The label has been successfully updated.'));
    }

    public function import(ImportTagsRequest $request): RedirectResponse
    {
        try {
            Excel::import(new TagsImport, $request->file('file'));
        } catch (ExcelValidationException $exception) {
            $messages = collect($exception->failures())
                ->flatMap(fn ($failure): array => $failure->toArray())
                ->all();

            return back()->withErrors(['file' => $messages]);
        }

        return redirect()
            ->route('management.tags.index')
            ->with('status', trans('Tags have been successfully imported.'));
    }

    public function downloadImportTemplate(): BinaryFileResponse
    {
        return Excel::download(new TagImportTemplateExport, 'tag-import-template.xlsx');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return redirect()
            ->route('management.tags.index')
            ->with('status', trans('The tag was successfully deleted.'));
    }
}
