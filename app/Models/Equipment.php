<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipment extends Model
{
    protected $table = 'equipments';
    use HasFactory;

    protected $fillable = ['category_id', 'code', 'name', 'brand', 'condition'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}

