<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeSlide extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_ids',
        'desktop_image',
        'mobile_image',
        'offer_text',
        'title',
        'details',
        'button_text',
        'button_url',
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
