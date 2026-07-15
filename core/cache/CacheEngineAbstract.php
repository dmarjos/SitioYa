<?php
/**
 * Abstract Cache Engine Base Class
 *
 * Provides common functionality for all cache engines including
 * serialization, key management, and statistics tracking.
 */
abstract class CacheEngineAbstract implements CacheInterface {
    
    /**
     * Key prefix for namespacing
     * @var string
     */
    protected $prefix = '';
    
    /**
     * Engine configuration
     * @var array
     */
    protected $config = [];
    
    /**
     * Cache statistics
     * @var array
     */
    protected $stats = [
        'hits' => 0,
        'misses' => 0,
        'sets' => 0,
        'deletes' => 0,
        'errors' => 0
    ];
    
    /**
     * Constructor
     *
     * @param array $config Engine configuration
     */
    public function __construct(array $config = []) {
        $this->config = array_merge($this->getDefaultConfig(), $config);
        $this->prefix = $this->config['prefix'] ?? '';
        $this->initialize();
    }
    
    /**
     * Get default configuration for this engine
     *
     * @return array Default configuration
     */
    abstract protected function getDefaultConfig(): array;
    
    /**
     * Initialize the engine (called after constructor)
     *
     * @return void
     */
    protected function initialize(): void {
        // Override in child classes if needed
    }
    
    /**
     * Read a value from the cache backend
     *
     * @param string $key Normalized cache key
     * @return mixed|null Cached value or null if not found
     */
    abstract protected function _read(string $key, int $lastModified = null);
    
    /**
     * Write a value to the cache backend
     *
     * @param string $key Normalized cache key
     * @param mixed $value Value to cache
     * @param int $ttl Time to live in seconds
     * @return bool True on success
     */
    abstract protected function _write(string $key, $value, int $ttl): bool;
    
    /**
     * Delete a value from the cache backend
     *
     * @param string $key Normalized cache key
     * @return bool True on success
     */
    abstract protected function _delete(string $key): bool;
    
    /**
     * Check if a key exists in the cache backend
     *
     * @param string $key Normalized cache key
     * @return bool True if exists and not expired
     */
    abstract protected function _exists(string $key): bool;
    
    /**
     * Clear all cache entries from the backend
     *
     * @return bool True on success
     */
    abstract protected function _clear(): bool;
    
    // ========== Public API Implementation ==========
    
    /**
     * {@inheritdoc}
     */
    public function set(string $key, $value, int $ttl = 0): bool {
        $normalizedKey = $this->buildKey($key);
        $success = $this->_write($normalizedKey, $value, $ttl);
        if ($success) {
            $this->stats['sets']++;
        } else {
            $this->stats['errors']++;
        }
        return $success;
    }
    
    /**
     * {@inheritdoc}
     */
    public function get(string $key, $default = null, $lastModified = null) {
        $normalizedKey = $this->buildKey($key);
        $value = $this->_read($normalizedKey, $lastModified);
        
        if ($value === null) {
            $this->stats['misses']++;
            return $default;
        }
        
        $this->stats['hits']++;
        return $value;
    }
    
    /**
     * {@inheritdoc}
     */
    public function has(string $key): bool {
        $normalizedKey = $this->buildKey($key);
        return $this->_exists($normalizedKey);
    }
    
    /**
     * {@inheritdoc}
     */
    public function delete(string $key): bool {
        $normalizedKey = $this->buildKey($key);
        $success = $this->_delete($normalizedKey);
        if ($success) {
            $this->stats['deletes']++;
        }
        return $success;
    }
    
    /**
     * {@inheritdoc}
     */
    public function clear(): bool {
        return $this->_clear();
    }
    
    /**
     * {@inheritdoc}
     */
    public function flush(): bool {
        return $this->clear();
    }
    
    /**
     * {@inheritdoc}
     */
    public function increment(string $key, int $step = 1) {
        $value = $this->get($key, 0);
        if (!is_numeric($value)) {
            return false;
        }
        $newValue = (int)$value + $step;
        $this->set($key, $newValue);
        return $newValue;
    }
    
    /**
     * {@inheritdoc}
     */
    public function decrement(string $key, int $step = 1) {
        return $this->increment($key, -$step);
    }
    
    /**
     * {@inheritdoc}
     */
    public function getMultiple(array $keys): array {
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $this->get($key);
        }
        return $result;
    }
    
    /**
     * {@inheritdoc}
     */
    public function setMultiple(array $values, int $ttl = 0): bool {
        $success = true;
        foreach ($values as $key => $value) {
            if (!$this->set($key, $value, $ttl)) {
                $success = false;
            }
        }
        return $success;
    }
    
    /**
     * {@inheritdoc}
     */
    public function deleteMultiple(array $keys): bool {
        $success = true;
        foreach ($keys as $key) {
            if (!$this->delete($key)) {
                $success = false;
            }
        }
        return $success;
    }
    
    /**
     * {@inheritdoc}
     */
    public function getStats(): array {
        $stats = $this->stats;
        $total = $stats['hits'] + $stats['misses'];
        $stats['hit_rate'] = $total > 0 ? round(($stats['hits'] / $total) * 100, 2) : 0;
        return $stats;
    }
    
    // ========== Helper Methods ==========
    
    /**
     * Build the final cache key with prefix
     *
     * @param string $key Original cache key
     * @return string Prefixed and normalized key
     */
    protected function buildKey(string $key): string {
        $key = $this->normalizeKey($key);
        return $this->prefix ? $this->prefix . ':' . $key : $key;
    }
    
    /**
     * Normalize a cache key (remove invalid characters)
     *
     * @param string $key Original key
     * @return string Normalized key
     */
    protected function normalizeKey(string $key): string {
        // Remove or replace invalid characters
        $key = preg_replace('/[^a-zA-Z0-9_\-:.]/', '_', $key);
        // Limit length (most systems have 250 char limit)
        if (strlen($key) > 250) {
            $key = md5($key);
        }
        return $key;
    }
    
    /**
     * Serialize a value for storage
     *
     * @param mixed $value Value to serialize
     * @return string Serialized value
     */
    protected function serialize($value): string {
        $method = $this->config['serialize'] ?? 'php';
        
        switch ($method) {
            case 'json':
                return json_encode($value);
            case 'none':
                return (string)$value;
            case 'php':
            default:
                return serialize($value);
        }
    }
    
    /**
     * Unserialize a value from storage
     *
     * @param string $value Serialized value
     * @return mixed Unserialized value
     */
    protected function unserialize(string $value) {
        $method = $this->config['serialize'] ?? 'php';
        
        switch ($method) {
            case 'json':
                return json_decode($value, true);
            case 'none':
                return $value;
            case 'php':
            default:
                return unserialize($value);
        }
    }
    
    /**
     * Calculate expiration timestamp from TTL
     *
     * @param int $ttl Time to live in seconds (0 = no expiration)
     * @return int|null Expiration timestamp or null for no expiration
     */
    protected function calculateExpiration(int $ttl): ?int {
        if ($ttl <= 0) {
            return null;
        }
        return time() + $ttl;
    }
    
    /**
     * Check if a timestamp has expired
     *
     * @param int|null $expires Expiration timestamp
     * @return bool True if expired
     */
    protected function isExpired(?int $expires): bool {
        if ($expires === null) {
            return false;
        }
        return time() > $expires;
    }
    
    /**
     * Log an error message
     *
     * @param string $message Error message
     * @param array $context Additional context
     * @return void
     */
    protected function logError(string $message, array $context = []): void {
        $this->stats['errors']++;
        if (class_exists('KoshkilLog')) {
            KoshkilLog::error("Cache Error [{$this->getEngineName()}]: {$message}", $context);
        }
    }
    
    /**
     * Get the engine name for logging
     *
     * @return string Engine name
     */
    protected function getEngineName(): string {
        return str_replace('CacheEngine', '', get_class($this));
    }
}
