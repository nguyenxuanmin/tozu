<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function productDetails()
    {
        return $this->hasMany(ProductDetail::class)
            ->orderBy('sort_order')
            ->orderBy('created_at');
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class)
            ->orderBy('sort_order')
            ->orderBy('created_at');
    }

    public function productDetailDrafts()
    {
        return $this->hasMany(ProductDetailDraft::class)
            ->orderBy('sort_order')
            ->orderBy('created_at');
    }

    public function productImageDrafts()
    {
        return $this->hasMany(ProductImageDraft::class)
            ->orderBy('sort_order')
            ->orderBy('created_at');
    }
}
