<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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

    public function store(Request $request): RedirectResponse
    {
        $name = $this->validatedName($request);

        Tag::query()->create([
            'name' => [
                'en' => $name,
                'tr' => $name,
            ],
        ]);

        return redirect()
            ->route('profile.tags.index')
            ->with('status', trans('The tag has been added successfully.'));
    }

    public function edit(Tag $tag): View
    {
        return view('modules.tags.form', [
            'tag' => $tag,
        ]);
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $name = $this->validatedName($request, $tag);

        $tag->name = [
            'en' => $name,
            'tr' => $name,
        ];
        $tag->save();

        return redirect()
            ->route('profile.tags.index')
            ->with('status', trans('The label has been successfully updated.'));
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return redirect()
            ->route('profile.tags.index')
            ->with('status', trans('The tag was successfully deleted.'));
    }

    private function validatedName(Request $request, ?Tag $tag = null): string
    {
        $nameRules = [
            'required',
            'string',
            'max:100',
            'regex:/[\pL\pN]/u',
        ];

        foreach (['en', 'tr'] as $locale) {
            $uniqueRule = Rule::unique('tags', 'name->'.$locale);

            if ($tag !== null) {
                $uniqueRule->ignore($tag->getKey());
            }

            $nameRules[] = $uniqueRule;
        }

        $validated = $request->validate([
            'name' => $nameRules,
        ], [
            'name.regex' => trans('The label name must contain at least one letter or number.'),
            'name.unique' => trans('This tag name is already in use.'),
        ]);

        return $validated['name'];
    }
}
