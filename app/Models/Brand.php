<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Brand extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'country',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Brand $brand) {
            if (empty($brand->slug) || $brand->isDirty('name')) {
                $base = Str::slug($brand->name);
                $slug = $base;
                $counter = 1;
                while (
                    static::where('slug', $slug)
                        ->when($brand->exists, fn ($q) => $q->where('id', '!=', $brand->id))
                        ->exists()
                ) {
                    $slug = $base . '-' . $counter++;
                }
                $brand->slug = $slug;
            }
        });
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
