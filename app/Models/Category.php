<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'slug',
    ];

    // region Relation
    public function children(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,
            CategorySubcategory::class,
            'category_id',
            'subcategory_id'
        );
    }

    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,
            CategorySubcategory::class,
            'subcategory_id',
            'category_id'
        );
    }

    /**
     * Eager-load descendants onto the given categories.
     *
     * One model instance is reused when a category sits under several parents,
     * so its children stay loaded. An id that was already seen is not expanded again.
     *
     * @param  Collection<int, static>  $categories
     */
    public static function loadDescendantTree(Collection $categories, int $maxDepth = 25): void
    {
        if ($categories->isEmpty()) {
            return;
        }

        /** @var array<int, static> $canonical */
        $canonical = [];

        foreach ($categories as $category) {
            $canonical[(int) $category->getKey()] = $category;
        }

        $frontierIds = array_keys($canonical);

        for ($depth = 0; $depth < $maxDepth && $frontierIds !== []; $depth++) {
            $frontier = new Collection;

            foreach ($frontierIds as $id) {
                $frontier->push($canonical[$id]);
            }

            $frontier->load([
                'children' => fn ($query) => $query->orderBy('name'),
            ]);

            $nextIds = [];

            foreach ($frontier as $category) {
                $children = new Collection;

                foreach ($category->children as $child) {
                    $childId = (int) $child->getKey();

                    if (! array_key_exists($childId, $canonical)) {
                        $canonical[$childId] = $child;
                        $nextIds[] = $childId;
                    }

                    $children->push($canonical[$childId]);
                }

                $category->setRelation('children', $children);
            }

            $frontierIds = $nextIds;
        }
    }

    public function descendantAndSelfIds(): array
    {
        static::loadDescendantTree(new Collection([$this]));
        $ids = [];
        $stack = [$this];
        while ($stack !== []) {
            $current = array_pop($stack);
            if (isset($ids[$current->id])) {
                continue;
            }
            $ids[$current->id] = $current->id;
            foreach ($current->children as $child) {
                $stack[] = $child;
            }
        }

        return array_values($ids);
    }

    public function isAncestorOf(self $category): bool
    {
        if ($this->is($category)) {
            return false;
        }

        $parentsByChildId = [];

        foreach (CategorySubcategory::query()->get(['category_id', 'subcategory_id']) as $link) {
            $parentsByChildId[(int) $link->subcategory_id][] = (int) $link->category_id;
        }

        $pending = [(int) $category->getKey()];
        $seen = [];

        while ($pending !== []) {
            $currentId = array_shift($pending);

            if (isset($seen[$currentId])) {
                continue;
            }

            $seen[$currentId] = true;

            foreach ($parentsByChildId[$currentId] ?? [] as $parentId) {
                if ($parentId === (int) $this->getKey()) {
                    return true;
                }

                $pending[] = $parentId;
            }
        }

        return false;
    }

    // endregion

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category): void {
            $category->slug = Str::slug($category->name) ?: 'category';
        });
    }
}
