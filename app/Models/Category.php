<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'plans'; // Keep existing table name

    protected $fillable = [
        'name',
        'price',
        'duration_days',
        'features',
        'description',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'plan_id');
    }
}



