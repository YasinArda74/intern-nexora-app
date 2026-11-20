<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CategorySubcategory extends Pivot
{
    protected $table = 'category_subcategories';

    public $timestamps = false;

    protected $fillable = [
        'category_id',
        'subcategory_id',
    ];
}
