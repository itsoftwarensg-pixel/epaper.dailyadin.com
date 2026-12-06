<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Edition extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function pages(): HasMany
    {
        return $this->hasMany(Paper::class, 'edition_id', 'id');
    }

    protected function alias(): Attribute
    {
        return Attribute::make(
            set: fn(string $value) => Str::slug($value),
        );
    }
}
