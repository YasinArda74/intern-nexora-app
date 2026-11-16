<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable =[
        'name',
        'slug',
        'parent_id'
    ];

    public static function boot(): void
    {
        parent::boot();
        static::saving(function(Category $model){
            $model->slug = Str::slug($model->name);
        });
    }
}
