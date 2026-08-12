<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class ProductCacheService
{
    public const TAG = 'products';

    public function remember(string $key, callable $callback)
    {
        if ($this->supportsTags()) {
            return Cache::tags([self::TAG])->remember($key, $this->ttl(), $callback);
        }

        return Cache::remember($key, $this->ttl(), $callback);
    }

    public function flush(): void
    {
        if ($this->supportsTags()) {
            Cache::tags([self::TAG])->flush();

            return;
        }

        Cache::flush();
    }

    public function listCacheKey(int $page, ?string $search, $status, int $perPage): string
    {
        return sprintf(
            'products.list.p%d.s%s.st%s.pp%d',
            $page,
            $search ?? '',
            $status ?? '',
            $perPage
        );
    }

    private function supportsTags(): bool
    {
        return in_array(config('cache.default'), ['redis', 'memcached'], true);
    }

    private function ttl(): int
    {
        return (int) config('products.cache_ttl', 300);
    }
}
