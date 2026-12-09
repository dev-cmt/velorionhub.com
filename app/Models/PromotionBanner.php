<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromotionBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_ids',
        'image',
        'title',
        'price',
        'details',
        'button_text',
        'url',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'store_ids' => 'array',
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeForStore($query, ?int $storeId)
    {
        if (!$storeId) {
            return $query;
        }

        return $query->where(function ($q) use ($storeId) {
            $q->whereJsonContains('store_ids', $storeId)
                ->orWhereJsonContains('store_ids', (string) $storeId)
                ->orWhereNull('store_ids');
        });
    }
}
