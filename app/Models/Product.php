<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    // Kolom yang boleh diisi secara mass assignment
    // Tambahkan 'category_id' ke array ini
    protected $fillable = ['user_id', 'category_id', 'name', 'quantity', 'price'];

    /**
     * Relasi: Product dimiliki oleh satu User
     * Tipe relasi: Many-to-One (belongsTo)
     * 
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        // Setiap product milik satu user (berdasarkan user_id)
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Product dimiliki oleh satu Category
     * Tipe relasi: Many-to-One (belongsTo)
     * 
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        // Setiap product milik satu category (berdasarkan category_id)
        return $this->belongsTo(Category::class);
    }
}