<?php
Koshkil::Uses('sys.cache.CacheInterface');
Koshkil::Uses('sys.cache.CacheEngineAbstract');

/**
 * Cache Manager
 *
 * Factory and configuration manager for cache engines.
 * Manages engine instances, routing, and domain-specific configurations.
 */
class CacheManager {
    
    /**
     * Cache engine instances
     * @var array<string, CacheInterface>
     */
    private static $engines = [];
    
    /**
     * Cache configuration
     * @var array
     */
    private static $config = [];
    
    /**
     * Default engine name
     * @var string
     */
    private static $defaultEngine = 'file';
    
    /**
     * Whether the manager has been initialized
     * @var bool
     */
    private static $initialized = false;
    
    /**
     * Initialize the cache manager with configuration
     *
     * @param array $config Cache configuration from config/cache.php
     * @return void
     */
    public static function initialize(array $config): void {
        self::$config = $config;
        self::$defaultEngine = $config['default'] ?? 'file';
        self::$initialized = true;
        
        // Auto-load engine classes
        self::loadEngineClasses();
    }
    
    /**
     * Get a cache engine instance for a specific domain
     *
     * @param string $domain Cache domain (i18n, models, plugins, etc.)
     * @return CacheInterface Cache engine instance
     */
    public static function engine(string $domain = 'default'): CacheInterface {
        if (!self::$initialized) {
            self::initializeDefault();
        }
        
        // Determine which engine to use for this domain
        $engineType = self::getEngineTypeForDomain($domain);
        $engineKey = "{$engineType}:{$domain}";
        
        // Return existing instance if available
        if (isset(self::$engines[$engineKey])) {
            return self::$engines[$engineKey];
        }
        
        // Create new engine instance
        $config = self::getEngineConfig($engineType, $domain);
        $engine = self::create($engineType, $config);
        
        // Store for reuse
        self::$engines[$engineKey] = $engine;
        
        return $engine;
    }
    
    /**
     * Create a new cache engine instance
     *
     * @param string $engineType Engine type (file, redis, null)
     * @param array $config Engine configuration
     * @return CacheInterface Engine instance
     * @throws Exception If engine type is invalid
     */
    public static function create(string $engineType, array $config): CacheInterface {
        $className = self::getEngineClassName($engineType);
        
        if (!class_exists($className)) {
            throw new Exception("Cache engine class not found: {$className}");
        }
        
        return new $className($config);
    }
    
    /**
     * Get the engine class name for a type
     *
     * @param string $engineType Engine type
     * @return string Fully qualified class name
     */
    private static function getEngineClassName(string $engineType): string {
        $typeMap = [
            'file' => 'FileCacheEngine',
            'redis' => 'RedisCacheEngine',
            'null' => 'NullCacheEngine'
        ];
        
        return $typeMap[$engineType] ?? ucfirst($engineType) . 'CacheEngine';
    }
    
    /**
     * Determine which engine type to use for a domain
     *
     * @param string $domain Cache domain
     * @return string Engine type
     */
    private static function getEngineTypeForDomain(string $domain): string {
        // Check if caching is globally disabled
        if (!self::$config['enabled']) {
            return 'null';
        }
        
        // Check domain-specific configuration
        if (isset(self::$config['domains'][$domain]['engine'])) {
            $engine = self::$config['domains'][$domain]['engine'];
            return $engine === 'default' ? self::$defaultEngine : $engine;
        }
        
        // Use default engine
        return self::$defaultEngine;
    }
    
    /**
     * Get configuration for a specific engine and domain
     *
     * @param string $engineType Engine type
     * @param string $domain Cache domain
     * @return array Configuration array
     */
    private static function getEngineConfig(string $engineType, string $domain): array {
        $config = self::$config['engines'][$engineType] ?? [];
        
        // Merge domain-specific settings
        if (isset(self::$config['domains'][$domain])) {
            $domainConfig = self::$config['domains'][$domain];
            unset($domainConfig['engine']); // Remove engine selection
            $config = array_merge($config, $domainConfig);
        }
        
        // Add prefix for domain namespacing
        if (!isset($config['prefix'])) {
            $config['prefix'] = $domain;
        } else if ($config['prefix'] && $domain !== 'default') {
            $config['prefix'] .= ':' . $domain;
        }
        
        return $config;
    }
    
    /**
     * Get domain-specific configuration
     *
     * @param string $domain Cache domain
     * @return array Domain configuration
     */
    public static function getDomainConfig(string $domain): array {
        return self::$config['domains'][$domain] ?? [];
    }
    
    /**
     * Clear all engine instances (flush all caches)
     *
     * @return bool True if all clears succeeded
     */
    public static function clearAllEngines(): bool {
        $success = true;
        foreach (self::$engines as $engine) {
            if (!$engine->flush()) {
                $success = false;
            }
        }
        return $success;
    }
    
    /**
     * Get statistics from all engine instances
     *
     * @return array Statistics by engine key
     */
    public static function getEngineStats(): array {
        $stats = [];
        foreach (self::$engines as $key => $engine) {
            $stats[$key] = $engine->getStats();
        }
        return $stats;
    }
    
    /**
     * Load all engine class files
     *
     * @return void
     */
    private static function loadEngineClasses(): void {
        Koshkil::Uses('sys.cache.engines.FileCacheEngine');
        Koshkil::Uses('sys.cache.engines.RedisCacheEngine');
        Koshkil::Uses('sys.cache.engines.NullCacheEngine');
    }
    
    /**
     * Initialize with default configuration (fallback)
     *
     * @return void
     */
    private static function initializeDefault(): void {
        $defaultConfig = [
            'enabled' => true,
            'default' => 'file',
            'engines' => [
                'file' => [
                    'enabled' => true,
                    'path' => Koshkil::getPath('/tmp/cache', true),
                    'format' => 'json',
                    'prefix' => ''
                ]
            ],
            'domains' => [],
            'globalTTL' => 3600
        ];
        $defaultConfig = array_merge($defaultConfig, Configure::read('Cache', []));
        self::initialize($defaultConfig);
    }
    
    /**
     * Check if the cache manager is initialized
     *
     * @return bool True if initialized
     */
    public static function isInitialized(): bool {
        return self::$initialized;
    }
    
    /**
     * Reset the cache manager (for testing)
     *
     * @return void
     */
    public static function reset(): void {
        self::$engines = [];
        self::$config = [];
        self::$initialized = false;
        self::$defaultEngine = 'file';
    }
}
