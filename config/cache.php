<?php
/**
 * Cache Configuration
 *
 * Configures the engine-based caching system for the Koshkil framework.
 * Supports multiple backends (File, Redis) with domain-specific routing.
 */

$CONFIG = [
    'Cache' => [
        // Default cache engine to use
        'default' => 'file',  // Options: 'file', 'redis', 'null'
        
        // Master enable/disable switch
        'enabled' => true,
        
        // Global default TTL (seconds) if not specified
        'globalTTL' => 3600,  // 1 hour
        
        // Engine-specific configurations
        'engines' => [
            // File-based cache engine
            'file' => [
                'enabled' => true,
                'path' => Koshkil::getPath('/tmp/cache', true), 
                'format' => 'json',               // 'json' or 'php' (serialized)
                'permission' => 0664,
                'dirPermission' => 0775,
                'prefix' => '',                   // Global key prefix
                'subdirectories' => 2,            // Hash-based subdirs (0-3 recommended)
                'gzip' => false,                  // Compress cache files
                'serialize' => 'auto'             // 'auto', 'json', 'php', 'none'
            ],
            
            // Redis cache engine
            'redis' => [
                'enabled' => false,               // Enable when Redis is available
                'host' => '127.0.0.1',
                'port' => 6379,
                'password' => null,               // Redis AUTH password
                'database' => 0,                  // Redis database index (0-15)
                'timeout' => 2.5,                 // Connection timeout (seconds)
                'persistent' => true,             // Use persistent connection
                'prefix' => 'koshkil_',           // Key prefix
                'serialize' => 'php'              // 'php', 'json', 'igbinary'
            ],
            
            // Null cache engine (no-op, for testing)
            'null' => [
                'enabled' => true
            ]
        ],
        
        // Domain-specific cache configurations
        // Each domain can override the engine and TTL
        'domains' => [
            // I18n translations cache
            'i18n' => [
                'engine' => 'file',               // Force file cache for translations
                'ttl' => 3600,                    // 1 hour TTL
                'path' => Koshkil::getPath('/tmp/cache/i18n', true),
                'format' => 'json'
            ],
            
            // Model schema cache
            'models' => [
                'engine' => 'default',            // Use default engine
                'path' => Koshkil::getPath('/tmp/cache/models', true),
                'ttl' => 86400                    // 24 hours
            ],
            
            // Plugin configuration cache
            'plugins' => [
                'engine' => 'default',
                'path' => Koshkil::getPath('/tmp/cache/plugins', true),
                'ttl' => 3600                     // 1 hour
            ],
            
            // Query result cache (opt-in)
            'query' => [
                'engine' => 'default',            // Redis recommended for queries
                'path' => Koshkil::getPath('/tmp/cache/query', true),
                'ttl' => 300,                     // 5 minutes
                'enabled' => false                // Disabled by default, opt-in per query
            ],
            
            // Session data cache
            'session' => [
                'engine' => 'default',
                'ttl' => 7200                     // 2 hours
            ],
            
            // API response cache
            'api' => [
                'engine' => 'default',
                'ttl' => 600,                     // 10 minutes
                'enabled' => false
            ],
            
            // Default/general cache
            'default' => [
                'engine' => 'default',
                'ttl' => 3600
            ]
        ]
    ]
];
