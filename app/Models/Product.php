<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable=[
        'name',
        'description',
        'title',
        'slug',
        'description',
        'features',
        'price',
        'discount',
        'category_id',
        'tag_id',
        'brand_id',
        'sub_category_id',
        'dealer_id',
        'stock_count',

    ];


    public function category(){
        return $this->belongsTo(Category::class);
    }

}

