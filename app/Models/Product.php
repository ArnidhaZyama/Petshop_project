<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
    ];

    // Relasi produk dengan kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi produk dengan batch
    public function batches()
    {
        return $this->hasMany(ProductBatch::class);
    }
    // Relasi produk dengan ulasan
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Rata-rata rating dengan 1 desimal (0 jika belum ada ulasan)
    public function averageRating(): float
    {
        $rata = $this->reviews_avg_rating ?? $this->reviews()->avg('rating');

        return round((float) $rata, 1);
    }

    // Jumlah ulasan
    public function reviewsCount(): int
    {
        return (int) ($this->reviews_count ?? $this->reviews()->count());
    }
}