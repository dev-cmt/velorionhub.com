<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Store extends Model
{
    protected $fillable = [
        'name',
        'code',
        'prefix',
        'store_type',
        'phone',
        'email',
        'address',
        'logo',
        'base_url',
        'owner_name',
        'status',
        'is_main',
        'theme_id',
        'sync_token',
        'synced_theme_version',
        'last_synced_at',
        'last_sync_status',
        'last_sync_message',

        'fb_pixels',
        'google_trackings',
    ];

    protected $casts = [
        'fb_pixels' => 'array',
        'google_trackings' => 'array',
        'last_synced_at' => 'datetime',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function couriers()
    {
        return $this->hasMany(Courier::class);
    }

    /**
     * Get all selectable themes from config/theme.php.
     */
    public static function availableThemes(): array
    {
        return collect(config('theme', []))
            ->except(['getTheme', 'frontend', 'sync_token'])
            ->filter(fn ($theme) => is_array($theme) && isset($theme['id']))
            ->all();
    }

    /**
     * Find a theme by its ID, falling back to primary.
     */
    public static function findThemeById($themeId): array
    {
        $themes = static::availableThemes();

        foreach ($themes as $key => $theme) {
            if ((int) $theme['id'] === (int) $themeId) {
                return array_merge($theme, ['key' => $key, 'slug' => $theme['slug'] ?? $key]);
            }
        }

        if (isset($themes['primary'])) {
            return array_merge($themes['primary'], ['key' => 'primary', 'slug' => 'primary']);
        }

        return config('theme.getTheme');
    }

    /**
     * Get the resolved theme configuration for this store.
     */
    public function themeConfig(): array
    {
        return static::findThemeById($this->theme_id);
    }

    /**
     * Generate a simple sync token for this store if missing (or regenerate).
     */
    public function ensureSyncToken(bool $regenerate = false): string
    {
        if ($regenerate || blank($this->sync_token)) {
            $this->sync_token = 'vsync_' . Str::random(32);
            if ($this->exists) {
                $this->save();
            }
        }

        return $this->sync_token;
    }

    /**
     * Resolve the active store for the current request.
     */
    public static function resolveCurrentStore(): ?self
    {
        $stores = static::where('status', 1)->get();

        if (!app()->runningInConsole() && app()->bound('request')) {
            $requestHost = static::normalizeHost(request()->getHost());

            if ($requestHost !== '') {
                $matched = $stores->first(function (self $store) use ($requestHost) {
                    return filled($store->base_url) && static::normalizeHost($store->base_url) === $requestHost;
                });

                if ($matched) {
                    return $matched;
                }
            }
        }

        return $stores->firstWhere('is_main', 1)
            ?? $stores->first()
            ?? static::first();
    }

    protected static function normalizeHost(?string $urlOrHost): string
    {
        if (blank($urlOrHost)) {
            return '';
        }

        $trimmed = trim($urlOrHost);
        $host = parse_url(str_contains($trimmed, '://') ? $trimmed : 'http://' . $trimmed, PHP_URL_HOST) ?: '';

        return strtolower((string) preg_replace('/^www\./i', '', $host));
    }
}
