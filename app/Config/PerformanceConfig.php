<?php

namespace App\Config;

/**
 * Performance configuration constants for the application
 */
class PerformanceConfig
{
    /**
     * Cache TTL (Time To Live) in seconds
     */
    const CACHE_TTL_SHORT = 300;      // 5 minutes
    const CACHE_TTL_MEDIUM = 3600;    // 1 hour
    const CACHE_TTL_LONG = 86400;     // 24 hours

    /**
     * Query batch size for bulk operations
     */
    const QUERY_BATCH_SIZE = 1000;

    /**
     * Pagination limits
     */
    const PAGINATION_DEFAULT = 15;
    const PAGINATION_MAX = 100;

    /**
     * Rate limiting
     */
    const RATE_LIMIT_API = '60,1';    // 60 requests per 1 minute
    const RATE_LIMIT_LOGIN = '5,1';   // 5 attempts per 1 minute

    /**
     * Get cache key for users
     */
    public static function getUsersCacheKey(): string
    {
        return 'users:all';
    }

    /**
     * Get cache key for user profile
     */
    public static function getUserProfileCacheKey(int $userId): string
    {
        return "user:profile:{$userId}";
    }

    /**
     * Get cache key for blog posts
     */
    public static function getBlogPostsCacheKey(): string
    {
        return 'blog:posts:all';
    }

    /**
     * Get cache key for page content
     */
    public static function getPageContentCacheKey(string $pageKey): string
    {
        return "page:content:{$pageKey}";
    }
}
