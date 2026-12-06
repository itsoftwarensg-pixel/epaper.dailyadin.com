<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class PageMap extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    public function page(): HasOne
    {
        return $this->hasOne(Page::class, 'id', 'page_id');
    }

    public function next(): BelongsTo
    {
        return $this->belongsTo(PageMap::class, 'related_id');
    }

    public function previous(): HasOne
    {
        return $this->hasOne(PageMap::class, 'related_id', 'id');
    }
}
