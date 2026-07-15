<?php
Koshkil::Uses('sys.cache.CacheEngineAbstract');

/**
 * Null Cache Engine
 *
 * No-operation cache for testing or when caching is disabled.
 * All operations return false/empty without actually caching.
 */
class NullCacheEngine extends CacheEngineAbstract {
    
    /**
     * {@inheritdoc}
     */
    protected function getDefaultConfig(): array {
        return [
            'prefix' => '',
            'serialize' => 'none'
        ];
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _read(string $key, int $lastModified = null) {
        return null;
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _write(string $key, $value, int $ttl): bool {
        return true; // Pretend success
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _delete(string $key): bool {
        return true;
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _exists(string $key): bool {
        return false;
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _clear(): bool {
        return true;
    }
    
    /**
     * {@inheritdoc}
     */
    public function get(string $key, $default = null, $lastModified = null) {
        // Always return default
        return $default;
    }
    
    /**
     * {@inheritdoc}
     */
    public function getMultiple(array $keys): array {
        return [];
    }
    
    /**
     * {@inheritdoc}
     */
    public function increment(string $key, int $step = 1) {
        return false;
    }
    
    /**
     * {@inheritdoc}
     */
    public function decrement(string $key, int $step = 1) {
        return false;
    }
}
