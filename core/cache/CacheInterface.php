<?php
/**
 * Cache Interface
 *
 * Defines the contract that all cache engines must implement.
 * Based on PSR-16 SimpleCache interface with additional functionality.
 */
interface CacheInterface {
    
    /**
     * Store a value in cache with optional TTL
     *
     * @param string $key Cache key
     * @param mixed $value Value to cache (will be serialized)
     * @param int $ttl Time to live in seconds (0 = no expiration)
     * @return bool True on success, false on failure
     */
    public function set(string $key, $value, int $ttl = 0): bool;
    
    /**
     * Retrieve a value from cache
     *
     * @param string $key Cache key
     * @param mixed $default Default value if key doesn't exist
     * @return mixed Cached value or default
     */
    public function get(string $key, $default = null);
    
    /**
     * Check if a key exists in cache and is not expired
     *
     * @param string $key Cache key
     * @return bool True if exists and valid, false otherwise
     */
    public function has(string $key): bool;
    
    /**
     * Delete a value from cache
     *
     * @param string $key Cache key
     * @return bool True on success, false on failure
     */
    public function delete(string $key): bool;
    
    /**
     * Clear all cache entries
     *
     * @return bool True on success, false on failure
     */
    public function clear(): bool;
    
    /**
     * Increment a numeric value in cache
     *
     * @param string $key Cache key
     * @param int $step Amount to increment by
     * @return int|false New value on success, false on failure
     */
    public function increment(string $key, int $step = 1);
    
    /**
     * Decrement a numeric value in cache
     *
     * @param string $key Cache key
     * @param int $step Amount to decrement by
     * @return int|false New value on success, false on failure
     */
    public function decrement(string $key, int $step = 1);
    
    /**
     * Get multiple values at once
     *
     * @param array $keys Array of cache keys
     * @return array Associative array of key => value pairs
     */
    public function getMultiple(array $keys): array;
    
    /**
     * Set multiple values at once
     *
     * @param array $values Associative array of key => value pairs
     * @param int $ttl Time to live in seconds
     * @return bool True if all values were stored successfully
     */
    public function setMultiple(array $values, int $ttl = 0): bool;
    
    /**
     * Delete multiple values at once
     *
     * @param array $keys Array of cache keys
     * @return bool True if all values were deleted successfully
     */
    public function deleteMultiple(array $keys): bool;
    
    /**
     * Flush all cache entries (alias for clear)
     *
     * @return bool True on success, false on failure
     */
    public function flush(): bool;
    
    /**
     * Get cache statistics
     *
     * @return array Statistics including hits, misses, operations
     */
    public function getStats(): array;
}
