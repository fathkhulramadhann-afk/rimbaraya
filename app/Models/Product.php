<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    /**
     * Menggunakan slug sebagai kunci route model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
    /**
     * Relasi produk ke kategori induknya.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    /**
     * Mengambil URL foto produk dari storage publik atau gambar placeholder bawaan.
     */
    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : 'https://placehold.co/600x600/f1f5f9/166534?text=' . urlencode($this->name);
    }
    /**
     * Memformat harga produk ke format Rupiah.
     */
    public function getPriceFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
