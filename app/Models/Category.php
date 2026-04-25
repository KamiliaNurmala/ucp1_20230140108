<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Kolom yang boleh diisi secara mass assignment
    protected $fillable = ['name'];

    /**
     * Relasi: Satu category memiliki banyak products
     * Tipe relasi: One-to-Many (hasMany)
     * 
     * @return HasMany
     */
    public function products(): HasMany
    {
        // Category memiliki banyak Product melalui kolom 'category_id' di tabel products
        return $this->hasMany(Product::class);
    }

    /**
     * Accessor: Menghitung total product dalam category ini
     * Diakses dengan: $category->products_count
     * 
     * @return int
     */
    public function getProductsCountAttribute(): int
    {
        // Mengembalikan jumlah product yang terkait dengan category ini
        return $this->products()->count();
    }
}