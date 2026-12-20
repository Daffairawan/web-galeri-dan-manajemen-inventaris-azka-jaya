<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
    ];

    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function activeProducts(): HasMany
    {
        return $this->hasMany(Product::class)->where('is_active', true);
    }

    public function getImageUrlAttribute(): string
    {
        if (! empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, 'images/')) {
                return asset($this->image);
            }

            return asset('storage/' . $this->image);
        }

        $defaults = [
            'keripik-pisang' => 'images/cat-keripik-pisang.jpg',
            'keripik-singkong' => 'images/cat-keripik-singkong.jpg',
            'kopi-lampung' => 'images/cat-kopi-lampung.jpg',
            'makanan-ringan' => 'images/cat-makanan-ringan.jpg',
            'sambal-produk-khas' => 'images/cat-sambal.jpg',
            'cinderamata' => 'images/cat-cinderamata.jpg',
        ];

        if (isset($defaults[$this->slug])) {
            return asset($defaults[$this->slug]);
        }

        return $this->activeProducts()->first()?->image_url ?? asset('images/cat-keripik-pisang.jpg');
    }
}
