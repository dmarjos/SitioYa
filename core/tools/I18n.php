<?php
/**
 * Internationalization (I18n) Class
 * 
 * Provides translation capabilities for UI strings, error messages,
 * and API responses throughout the Koshkil framework.
 * 
 * @package    Koshkil
 * @subpackage Tools
 * @author     Koshkil Framework
 * @copyright  Copyright (c) 2026
 */

// Define directory separator constant if not already defined
if (!defined('DS')) {
    define('DS', DIRECTORY_SEPARATOR);
}

class I18n {
    
    /**
     * Current language code (e.g., 'es', 'en', 'pt')
     * @var string
     */
    protected static $currentLanguage = 'es';
    
    /**
     * Default fallback language
     * @var string
     */
    protected static $defaultLanguage = 'es';
    
    /**
     * Available languages
     * @var array
     */
    protected static $availableLanguages = ['es', 'en', 'pt'];
    
    /**
     * Cache of loaded translation domains
     * Format: ['language' => ['domain' => ['key' => 'value']]]
     * @var array
     */
    protected static $translations = [];
    
    /**
     * Cache of loaded plugin translations
     * Format: ['plugin' => ['language' => ['domain' => ['key' => 'value']]]]
     * @var array
     */
    protected static $pluginTranslations = [];
    
    /**
     * Whether caching is enabled
     * @var bool
     */
    protected static $cacheEnabled = true;
    
    /**
     * Missing translation keys (for debugging)
     * @var array
     */
    protected static $missingKeys = [];
    
    /**
     * Path to core locale directory
     * @var string
     */
    protected static $coreLocalePath = null;
    
    /**
     * Path to plugins directory
     * @var string
     */
    protected static $pluginsPath = null;
    
    /**
     * List of auto-discovered plugins
     * @var array
     */
    protected static $discoveredPlugins = [];
    
    /**
     * Whether auto-discovery has been performed
     * @var bool
     */
    protected static $discoveryDone = false;
    
    /**
     * Initialize I18n system
     * 
     * @param array $config Configuration options
     */
    public static function initialize($config = []) {
        if (isset($config['defaultLanguage'])) {
            self::$defaultLanguage = $config['defaultLanguage'];
            self::$currentLanguage = $config['defaultLanguage'];
        }
        
        if (isset($config['availableLanguages'])) {
            self::$availableLanguages = $config['availableLanguages'];
        }
        
        if (isset($config['cache'])) {
            self::$cacheEnabled = (bool)$config['cache'];
        }
        
        // Set core locale path
        if (!self::$coreLocalePath) {
            self::$coreLocalePath = dirname(dirname(__DIR__)) . DS . 'config' . DS . 'locales';
        }
        
        // Set plugins path
        if (!self::$pluginsPath) {
            self::$pluginsPath = dirname(dirname(__DIR__)) . DS . 'plugins';
        }
        
        // Auto-discover plugins if enabled
        if ((isset($config['autoDiscoverPlugins']) && $config['autoDiscoverPlugins']) ||
            (isset($config['autoloadPlugins']) && $config['autoloadPlugins'])) {
            self::discoverPlugins();
        }
    }
    
    /**
     * Get the cache engine for I18n
     *
     * @return CacheInterface|null Cache engine instance or null if disabled
     */
    protected static function getCacheEngine() {
        if (!self::$cacheEnabled) {
            return null;
        }
        
        // Load CacheManager if not already loaded
        if (!class_exists('CacheManager')) {
            Koshkil::Uses('sys.cache.CacheManager');
        }
        
        return CacheManager::engine('i18n');
    }
    
    /**
     * Build cache key for a translation domain
     *
     * @param string $domain Domain name
     * @param string|null $plugin Plugin name
     * @param string $language Language code
     * @return string Cache key
     */
    protected static function buildCacheKey($domain, $plugin, $language) {
        if ($plugin) {
            return "{$language}:{$plugin}:{$domain}";
        }
        return "{$language}:{$domain}";
    }
    
    /**
     * Set the current language
     * 
     * @param string $language Language code
     * @return bool Success status
     */
    public static function setLanguage($language) {
        if (!in_array($language, self::$availableLanguages)) {
            return false;
        }
        
        self::$currentLanguage = $language;
        return true;
    }
    
    /**
     * Get the current language
     * 
     * @return string Current language code
     */
    public static function getLanguage() {
        return self::$currentLanguage;
    }
    
    /**
     * Get available languages
     * 
     * @return array Available language codes
     */
    public static function getAvailableLanguages() {
        return self::$availableLanguages;
    }
    
    /**
     * Translate a key
     * 
     * @param string $key Translation key (dot notation: domain.category.key)
     * @param array $params Parameters to replace in translation
     * @param string $domain Translation domain (file name without .json)
     * @param string|null $plugin Plugin name for plugin-specific translations
     * @return string Translated string
     */
    public static function translate($key, $params = [], $domain = 'common', $plugin = null) {
        // Auto-discover plugins on first translation call
        if (!self::$discoveryDone) {
            self::discoverPlugins();
        }
        
        // If plugin specified, try to load from plugin first
        if ($plugin) {
            if (!isset(self::$pluginTranslations[$plugin][self::$currentLanguage][$domain])) {
                self::loadDomain($domain, $plugin);
            }
            $translation = self::getPluginTranslationValue($key, $domain, $plugin);
            if ($translation !== null) {
                return self::replacePlaceholders($translation, $params);
            }
        }
        
        // Load domain if not loaded
        if (!isset(self::$translations[self::$currentLanguage][$domain])) {
            self::loadDomain($domain);
        }
        
        // Get translation
        $translation = self::getTranslationValue($key, $domain);
        
        // If not found, try fallback language
        if ($translation === null && self::$currentLanguage !== self::$defaultLanguage) {
            if (!isset(self::$translations[self::$defaultLanguage][$domain])) {
                self::loadDomain($domain, null, self::$defaultLanguage);
            }
            $translation = self::getTranslationValue($key, $domain, self::$defaultLanguage);
        }
        
        // If still not found, return key
        if ($translation === null) {
            self::logMissingKey($key, $domain, $plugin);
            return $key;
        }
        
        return self::replacePlaceholders($translation, $params);
    }
    
    /**
     * Alias for translate()
     * 
     * @param string $key Translation key
     * @param array $params Parameters to replace
     * @param string $domain Translation domain
     * @param string|null $plugin Plugin name
     * @return string Translated string
     */
    public static function t($key, $params = [], $domain = 'common', $plugin = null) {
        return self::translate($key, $params, $domain, $plugin);
    }
    
    /**
     * Alias for translate()
     * 
     * @param string $key Translation key
     * @param array $params Parameters to replace
     * @param string $domain Translation domain
     * @param string|null $plugin Plugin name
     * @return string Translated string
     */
    public static function __($key, $params = [], $domain = 'common', $plugin = null) {
        return self::translate($key, $params, $domain, $plugin);
    }
    
    /**
     * Get translation from specific domain
     * 
     * @param string $domain Translation domain
     * @param string $key Translation key
     * @param array $params Parameters to replace
     * @return string Translated string
     */
    public static function translateDomain($domain, $key, $params = []) {
        return self::translate($key, $params, $domain);
    }
    
    /**
     * Handle pluralization
     * 
     * @param string $singular Singular key
     * @param string $plural Plural key
     * @param int $count Count to determine singular/plural
     * @param array $params Parameters to replace
     * @param string $domain Translation domain
     * @return string Translated string
     */
    public static function plural($singular, $plural, $count, $params = [], $domain = 'common') {
        $key = ($count == 1) ? $singular : $plural;
        $params['count'] = $count;
        return self::translate($key, $params, $domain);
    }
    
    /**
     * Load a translation domain
     * 
     * @param string $domain Domain name (file name without .json)
     * @param string|null $plugin Plugin name if loading plugin translations
     * @param string|null $language Language to load (defaults to current)
     * @return bool Success status
     */
    public static function loadDomain($domain, $plugin = null, $language = null) {
        $language = $language ?: self::$currentLanguage;
        
        // Check if already loaded in memory
        if ($plugin) {
            if (isset(self::$pluginTranslations[$plugin][$language][$domain])) {
                return true;
            }
        } else {
            if (isset(self::$translations[$language][$domain])) {
                return true;
            }
        }
        
        // Load from file
        if ($plugin) {
            $basePath = dirname(dirname(__DIR__)) . DS . 'plugins' . DS . $plugin . DS . 'config' . DS . 'locales';
        } else {
            $basePath = self::$coreLocalePath;
        }
        
        $filePath = $basePath . DS . $language . DS . $domain . '.json';
        $lastModified = null;
        if (file_exists($filePath)) {
            $lastModified = filemtime($filePath);
        }
        // Try cache first
        $cache = self::getCacheEngine();
        if ($cache) {
            $cacheKey = self::buildCacheKey($domain, $plugin, $language);
            $cached = $cache->get($cacheKey, null, $lastModified);
            
            if ($cached !== null) {
                // Store in memory cache
                if ($plugin) {
                    if (!isset(self::$pluginTranslations[$plugin])) {
                        self::$pluginTranslations[$plugin] = [];
                    }
                    if (!isset(self::$pluginTranslations[$plugin][$language])) {
                        self::$pluginTranslations[$plugin][$language] = [];
                    }
                    self::$pluginTranslations[$plugin][$language][$domain] = $cached;
                } else {
                    if (!isset(self::$translations[$language])) {
                        self::$translations[$language] = [];
                    }
                    self::$translations[$language][$domain] = $cached;
                }
                return true;
            }
        }
        
        
        // Check if file exists
        if (!file_exists($filePath)) {
            // Try fallback language
            if ($language !== self::$defaultLanguage) {
                $filePath = $basePath . DS . self::$defaultLanguage . DS . $domain . '.json';
                if (!file_exists($filePath)) {
                    return false;
                }
            } else {
                return false;
            }
        }
        
        // Load and parse JSON
        $json = file_get_contents($filePath);
        $translations = json_decode($json, true);
        
        if ($translations === null) {
            // JSON parse error
            return false;
        }
        
        // Store in memory cache
        if ($plugin) {
            if (!isset(self::$pluginTranslations[$plugin])) {
                self::$pluginTranslations[$plugin] = [];
            }
            if (!isset(self::$pluginTranslations[$plugin][$language])) {
                self::$pluginTranslations[$plugin][$language] = [];
            }
            self::$pluginTranslations[$plugin][$language][$domain] = $translations;
        } else {
            if (!isset(self::$translations[$language])) {
                self::$translations[$language] = [];
            }
            self::$translations[$language][$domain] = $translations;
        }
        
        // Store in persistent cache
        if ($cache) {
            $cacheKey = self::buildCacheKey($domain, $plugin, $language);
            $ttl = Configure::read('Cache.domains.i18n.ttl') ?: 3600;
            $cache->set($cacheKey, $translations, $ttl);
        }
        
        return true;
    }
    
    /**
     * Get translation value from loaded translations using dot notation
     * 
     * @param string $key Translation key (supports dot notation)
     * @param string $domain Translation domain
     * @param string|null $language Language (defaults to current)
     * @return string|null Translation or null if not found
     */
    protected static function getTranslationValue($key, $domain, $language = null) {
        $language = $language ?: self::$currentLanguage;
        
        // Check core translations
        if (!isset(self::$translations[$language][$domain])) {
            return null;
        }
        
        $data = self::$translations[$language][$domain];
        
        // Handle dot notation
        $keys = explode('.', $key);
        foreach ($keys as $segment) {
            if (!is_array($data) || !isset($data[$segment])) {
                // Not found in core, check plugin translations
                return self::searchPluginTranslations($key, $domain, $language);
            }
            $data = $data[$segment];
        }
        
        return is_string($data) ? $data : null;
    }
    
    /**
     * Search for translation in plugin translations
     * 
     * @param string $key Translation key
     * @param string $domain Translation domain
     * @param string $language Language code
     * @return string|null Translation or null if not found
     */
    protected static function searchPluginTranslations($key, $domain, $language) {
        foreach (self::$pluginTranslations as $plugin => $languages) {
            if (!isset($languages[$language][$domain])) {
                continue;
            }
            
            $data = $languages[$language][$domain];
            $keys = explode('.', $key);
            
            foreach ($keys as $segment) {
                if (!is_array($data) || !isset($data[$segment])) {
                    continue 2; // Skip to next plugin
                }
                $data = $data[$segment];
            }
            
            if (is_string($data)) {
                return $data;
            }
        }
        
        return null;
    }
    
    /**
     * Log missing translation key
     * 
     * @param string $key Missing key
     * @param string $domain Domain
     * @param string|null $plugin Plugin name
     */
    protected static function logMissingKey($key, $domain, $plugin = null) {
        $logKey = self::$currentLanguage . '.' . ($plugin ? $plugin . '.' : '') . $domain . '.' . $key;
        if (!in_array($logKey, self::$missingKeys)) {
            self::$missingKeys[] = $logKey;
            
            // Log to file if KoshkilLog is available
            if (class_exists('KoshkilLog')) {
                KoshkilLog::addLog('i18n', "Missing translation: {$logKey}");
            }
        }
    }
    
    /**
     * Get missing translation keys
     * 
     * @return array Missing keys
     */
    public static function getMissingKeys() {
        return self::$missingKeys;
    }
    
    /**
     * Clear translation cache
     * 
     * @param string|null $language Clear specific language or all if null
     * @return bool Success status
     */
    public static function clearCache($language = null) {
        // Clear in-memory cache
        if ($language) {
            unset(self::$translations[$language]);
            foreach (self::$pluginTranslations as $plugin => $languages) {
                unset(self::$pluginTranslations[$plugin][$language]);
            }
        } else {
            self::$translations = [];
            self::$pluginTranslations = [];
        }
        
        // Clear persistent cache
        $cache = self::getCacheEngine();
        if ($cache) {
            return $cache->flush();
        }
        
        return true;
    }
    
    /**
     * Load plugin translations for current language
     * 
     * @param string $plugin Plugin name
     * @param array $domains Domains to load (empty = all)
     * @return bool Success status
     */
    public static function loadPlugin($plugin, $domains = []) {
        $pluginLocalePath = dirname(dirname(__DIR__)) . DS . 'plugins' . DS . $plugin . DS . 'config' . DS . 'locales';
        
        if (!is_dir($pluginLocalePath)) {
            return false;
        }
        
        $languagePath = $pluginLocalePath . DS . self::$currentLanguage;
        if (!is_dir($languagePath)) {
            $languagePath = $pluginLocalePath . DS . self::$defaultLanguage;
            if (!is_dir($languagePath)) {
                return false;
            }
        }
        
        // Load all JSON files in the language directory
        if (empty($domains)) {
            $files = glob($languagePath . DS . '*.json');
            foreach ($files as $file) {
                $domain = basename($file, '.json');
                self::loadDomain($domain, $plugin);
            }
        } else {
            foreach ($domains as $domain) {
                self::loadDomain($domain, $plugin);
            }
        }
        
        return true;
    }
    
    /**
     * Get all translations for a domain (useful for frontend)
     * 
     * @param string $domain Domain name
     * @param string|null $language Language (defaults to current)
     * @return array Translations
     */
    public static function getDomainTranslations($domain, $language = null) {
        $language = $language ?: self::$currentLanguage;
        
        if (!isset(self::$translations[$language][$domain])) {
            self::loadDomain($domain, null, $language);
        }
        
        return self::$translations[$language][$domain] ?? [];
    }
    
    /**
     * Discover available plugins with locale directories
     * 
     * @return array List of discovered plugins
     */
    public static function discoverPlugins() {
        if (self::$discoveryDone) {
            return self::$discoveredPlugins;
        }
        
        if (!is_dir(self::$pluginsPath)) {
            self::$discoveryDone = true;
            return [];
        }
        
        $plugins = [];
        $iterator = new DirectoryIterator(self::$pluginsPath);
        
        foreach ($iterator as $item) {
            if ($item->isDot() || !$item->isDir()) {
                continue;
            }
            
            $pluginName = $item->getFilename();
            $localePath = $item->getPathname() . DS . 'config' . DS . 'locales';
            
            if (is_dir($localePath)) {
                $plugins[] = $pluginName;
            }
        }
        
        self::$discoveredPlugins = $plugins;
        self::$discoveryDone = true;
        
        return $plugins;
    }
    
    /**
     * Get list of discovered plugins
     * 
     * @return array Plugin names
     */
    public static function getDiscoveredPlugins() {
        if (!self::$discoveryDone) {
            self::discoverPlugins();
        }
        
        return self::$discoveredPlugins;
    }
    
    /**
     * Get translation value from plugin translations
     * 
     * @param string $key Translation key
     * @param string $domain Translation domain
     * @param string $plugin Plugin name
     * @param string|null $language Language (defaults to current)
     * @return string|null Translation or null if not found
     */
    protected static function getPluginTranslationValue($key, $domain, $plugin, $language = null) {
        $language = $language ?: self::$currentLanguage;
        
        if (!isset(self::$pluginTranslations[$plugin][$language][$domain])) {
            return null;
        }
        
        $data = self::$pluginTranslations[$plugin][$language][$domain];
        
        // Handle dot notation
        $keys = explode('.', $key);
        foreach ($keys as $segment) {
            if (!is_array($data) || !isset($data[$segment])) {
                return null;
            }
            $data = $data[$segment];
        }
        
        return is_string($data) ? $data : null;
    }
    
    /**
     * Replace placeholders in translation string
     * 
     * @param string $translation Translation string
     * @param array $params Parameters to replace
     * @return string Translated string with replaced placeholders
     */
    protected static function replacePlaceholders($translation, $params) {
        if (empty($params)) {
            return $translation;
        }
        
        foreach ($params as $param => $value) {
            $translation = str_replace('{' . $param . '}', $value, $translation);
        }
        
        return $translation;
    }
    
    /**
     * Load all available domains for a plugin
     * 
     * @param string $plugin Plugin name
     * @param string|null $language Language (defaults to current)
     * @return int Number of domains loaded
     */
    public static function loadAllPluginDomains($plugin, $language = null) {
        $language = $language ?: self::$currentLanguage;
        $pluginLocalePath = self::$pluginsPath . DS . $plugin . DS . 'config' . DS . 'locales';
        
        if (!is_dir($pluginLocalePath)) {
            return 0;
        }
        
        $languagePath = $pluginLocalePath . DS . $language;
        if (!is_dir($languagePath)) {
            $languagePath = $pluginLocalePath . DS . self::$defaultLanguage;
            if (!is_dir($languagePath)) {
                return 0;
            }
        }
        
        $count = 0;
        $files = glob($languagePath . DS . '*.json');
        
        foreach ($files as $file) {
            $domain = basename($file, '.json');
            if (self::loadDomain($domain, $plugin, $language)) {
                $count++;
            }
        }
        
        return $count;
    }
    
    /**
     * Get plugin translation statistics
     * 
     * @param string $plugin Plugin name
     * @return array Statistics with keys: domains, languages, totalKeys
     */
    public static function getPluginStats($plugin) {
        $pluginLocalePath = self::$pluginsPath . DS . $plugin . DS . 'config' . DS . 'locales';
        
        if (!is_dir($pluginLocalePath)) {
            return [
                'domains' => 0,
                'languages' => [],
                'totalKeys' => 0
            ];
        }
        
        $languages = [];
        $domains = [];
        $totalKeys = 0;
        
        $iterator = new DirectoryIterator($pluginLocalePath);
        foreach ($iterator as $item) {
            if ($item->isDot() || !$item->isDir()) {
                continue;
            }
            
            $lang = $item->getFilename();
            $languages[] = $lang;
            
            $files = glob($item->getPathname() . DS . '*.json');
            foreach ($files as $file) {
                $domain = basename($file, '.json');
                if (!in_array($domain, $domains)) {
                    $domains[] = $domain;
                }
                
                $json = file_get_contents($file);
                $data = json_decode($json, true);
                if ($data) {
                    $totalKeys += self::countKeys($data);
                }
            }
        }
        
        return [
            'domains' => count($domains),
            'languages' => $languages,
            'totalKeys' => $totalKeys
        ];
    }
    
    /**
     * Count keys recursively in translation array
     * 
     * @param array $data Translation data
     * @return int Number of keys
     */
    protected static function countKeys($data) {
        $count = 0;
        foreach ($data as $value) {
            if (is_array($value)) {
                $count += self::countKeys($value);
            } else {
                $count++;
            }
        }
        return $count;
    }
}
