<?php
Koshkil::Uses('sys.cache.CacheManager');
Koshkil::Uses('sys.tools.koshkil_log');

/**
 * Legacy cache class - now a facade for CacheManager
 * 
 * @deprecated Use CacheManager::engine() directly for new code
 */
class Cache {

    /**
     * Cache storage.
     *
     * @var array $storage Associative array to hold cached data.
     */
    private array $storage = [];

    private static function getMaxTTL() {
        $maxTTL = 0;
        $lifeTime = Configure::read('System.Cache.Lifetime');
        if ($lifeTime) {
            $maxTTL += ($lifeTime['Days'] ?? 0) * 60 * 60 * 24;
            $maxTTL += ($lifeTime['Hours'] ?? 0) * 60 * 60;
            $maxTTL += ($lifeTime['Minutes'] ?? 0) * 60;
            $maxTTL += ($lifeTime['Seconds'] ?? 0);
        }
        return $maxTTL;
    }

    /**
     * Get the file path for the CRM cache storage.
     * 
     * @param string $file The cache file name.
     * @return string The full path to the cache file.
     */
    private static function getCacheStoragePath($file) {
        $cacheStorageFolder = Configure::read('System.Cache.Path');
        if (!$cacheStorageFolder) {
            $cacheStorageFolder = '/tmp/cache';
        }
        $cachePath = Koshkil::getPath($cacheStorageFolder . '/' . $file);
        return $_SERVER['DOCUMENT_ROOT'] . $cachePath;
    }
    
    /**
     * Convert legacy file path to cache domain and key
     * 
     * Examples:
     *   models/tbl_usuarios.cache -> [domain: models, key: model:tbl_usuarios]
     *   plugins/deportes.cache -> [domain: plugins, key: plugin:deportes:config]
     * 
     * @param string $file Legacy cache file path
     * @return array ['domain' => string, 'key' => string]
     */
    private static function legacyFileToKey($file) {
        // Remove .cache extension
        $file = preg_replace('/\.cache$/', '', $file);
        
        // Split path
        $parts = explode('/', $file);
        
        if (count($parts) >= 2) {
            $domain = $parts[0]; // models, plugins, etc.
            $name = $parts[1];
            
            // Map domain to key prefix
            $prefix = $domain === 'models' ? 'model' : 
                     ($domain === 'plugins' ? 'plugin' : $domain);
            
            $key = "{$prefix}:{$name}";
            if ($domain === 'plugins' && count($parts) === 2) {
                $key .= ':config';
            }
            
            return ['domain' => $domain, 'key' => $key];
        }
        
        // Default: use 'default' domain and file as key
        return ['domain' => 'default', 'key' => $file];
    }
    
    /**
     * Log deprecation warning if debug level is high enough
     * 
     * @param string $method Method name being called
     */
    private static function logDeprecation($method) {
        if (Configure::read('Debug.Level', 0) >= 5) {
            KoshkilLog::addLog([
                'type' => 'deprecation',
                'message' => "Cache::{$method}() is deprecated. Use CacheManager::engine() instead.",
                'file' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['file'] ?? 'unknown',
                'line' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['line'] ?? 0
            ]);
        }
    }

    /**
     * Clear the CRM cache file.
     * 
     * @deprecated Use CacheManager::engine($domain)->delete($key) instead
     * @param string $file The cache file name.
     * @return bool True on success, false if cache file does not exist.
     */
    public static function clearCache($file) {
        self::logDeprecation('clearCache');
        
        $mapping = self::legacyFileToKey($file);
        $cache = CacheManager::engine($mapping['domain']);
        
        if ($cache) {
            return $cache->delete($mapping['key']);
        }
        
        // Fallback to legacy file deletion
		$cachePath = self::getCacheStoragePath($file);
		if (!file_exists($cachePath)) {
			return false;
		}
		return unlink($cachePath);
    }

    /**
     * Check if a cache entry exists and is valid.
     * 
     * @deprecated Use CacheManager::engine($domain)->has($key) instead
     * @param string $file The cache file to check.
     * @param int|null $maxMTime Maximum time modified.
     * @return string|bool The cache file path if valid, false otherwise.
     */
    public static function doesCacheExist($file, $maxMTime = null) {
        self::logDeprecation('doesCacheExist');
        
        $mapping = self::legacyFileToKey($file);
        $cache = CacheManager::engine($mapping['domain']);
        
        if ($cache) {
            $exists = $cache->has($mapping['key']);
            
            // If maxMTime is provided, we need to validate modification time
            // This is tricky with the new cache - we store mtime in the value for models
            if ($exists && $maxMTime !== null) {
                $data = $cache->get($mapping['key']);
                // For models, check mtime in cached data
                if (is_array($data) && isset($data['mtime'])) {
                    if ($data['mtime'] < $maxMTime) {
                        return false;
                    }
                }
            }
            
            // Return cache path for backward compatibility (some code checks truthy value)
            return $exists ? $mapping['key'] : false;
        }
        
        // Fallback to legacy file check
		$cachePath = self::getCacheStoragePath($file);
		if (!file_exists($cachePath)) {
			return false;
		}

        $fileModTime = filemtime($cachePath);
        if ($maxMTime !== null) {
            if ($fileModTime < $maxMTime) {
                return false;
            }
        }

        $maxTTL = self::getMaxTTL();
        if ($maxTTL > 0) {
            $elapsed = time() - $fileModTime;
            if ($elapsed > $maxTTL) {
                return false;
            }
        }

        return $cachePath;
	}

    /**
     * Save data to the CRM cache file.
     * 
     * @deprecated Use CacheManager::engine($domain)->set($key, $value) instead
     * @param string $file The cache file name.
     * @param mixed $data The data to cache.
     * @return void
     */
    public static function saveCache($file, $data) {
        self::logDeprecation('saveCache');
        
        $mapping = self::legacyFileToKey($file);
        $cache = CacheManager::engine($mapping['domain']);
        
        if ($cache) {
            $cache->set($mapping['key'], $data);
            return;
        }
        
        // Fallback to legacy file save
        $cachePath = self::getCacheStoragePath($file);
        if (!is_dir(dirname($cachePath))) {
            mkdir(dirname($cachePath), 0777, true);
        }
        file_put_contents($cachePath, json_encode($data));
    }

    /**
     * Retrieve data from the CRM cache file.
     * 
     * @deprecated Use CacheManager::engine($domain)->get($key) instead
     * @param string $file The cache file name.
     * @return mixed The cached data, or false if cache file does not exist.
     */
    public static function getCache($file) {
        self::logDeprecation('getCache');
        
        $mapping = self::legacyFileToKey($file);
        $cache = CacheManager::engine($mapping['domain']);
        
        if ($cache) {
            return $cache->get($mapping['key'], false);
        }
        
        // Fallback to legacy file read
        $cachePath = self::getCacheStoragePath($file);
        if (!file_exists($cachePath)) {
            return false;
        }
        $data = file_get_contents($cachePath);
        return json_decode($data, true);
    }
}