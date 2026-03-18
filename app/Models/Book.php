<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;
    // add fillable fields as needed
    protected $fillable = ['title', 'description', 'cover_url', 'is_active', 'original_price', 'selling_price', 'stock_quantity', 'sold_quantity', 'author_id', 'category_id'];

    public function scopeNewBooks(Builder $query)
    {
        return $query ->where('is_active', true)
        ->where('stock_quantity', '>', 0)
        ->orderBy('created_at', 'desc')
        ->limit(4)->where('is_active', true);
    }

    public function scopeFeaturedBooks(Builder $query)
    {
        return $query->where('is_active', true)->
            where('stock_quantity', '>', 0)->
            orderBy('created_at', 'desc')->
            limit(4)->where('is_active', true);
    }

    /**
     * Book belongs to a single category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Book belongs to an author.
     */
    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}