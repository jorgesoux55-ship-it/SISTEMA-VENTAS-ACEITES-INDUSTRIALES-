<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    public const TYPES = [
        'aceite' => 'Aceites y Lubricantes',
        'filtro' => 'Filtros',
        'componente' => 'Componentes de Auto',
        'aditivo' => 'Aditivos y Refrigerantes',
        'otro' => 'Grasas y Varios',
    ];

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
    ];

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (empty($category->slug) || $category->isDirty('name')) {
                $base = Str::slug($category->name);
                $slug = $base;
                $counter = 1;
                while (
                    static::where('slug', $slug)
                        ->when($category->exists, fn ($q) => $q->where('id', '!=', $category->id))
                        ->exists()
                ) {
                    $slug = $base . '-' . $counter++;
                }
                $category->slug = $slug;
            }
        });
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }
}
