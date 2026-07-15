<?php
/**
 * Internationalization (I18n) Configuration
 * 
 * Configuration settings for the I18n system including default language,
 * available languages, caching options, and behavior settings.
 * 
 * @package    Koshkil
 * @subpackage Config
 */

$CONFIG = [
    'I18n' => [
        /**
         * Default Language
         * 
         * The default language to use when no language preference is set.
         * This is also used as the fallback language when a translation
         * is not found in the current language.
         */
        'defaultLanguage' => 'es',
        
        /**
         * Fallback Language
         * 
         * Language to use when a translation is not found in the current language.
         * Typically this should be the same as defaultLanguage.
         */
        'fallbackLanguage' => 'es',
        
        /**
         * Available Languages
         * 
         * List of language codes that are supported by the application.
         * Only languages in this list can be set as active.
         * 
         * Language codes should follow ISO 639-1 standard:
         * - es: Spanish
         * - en: English
         * - pt: Portuguese
         */
        'availableLanguages' => ['es', 'en', 'pt'],
        
        /**
         * Auto-load I18n
         * 
         * Whether to automatically initialize the I18n system on bootstrap.
         * Set to false if you want to manually initialize I18n.
         */
        'autoload' => true,
        
        /**
         * Enable Caching
         * 
         * Whether to cache loaded translation files in memory.
         * Caching significantly improves performance by avoiding repeated
         * file reads and JSON parsing.
         * 
         * In production, this should always be true.
         * In development, you may set to false to see translation changes
         * without restarting the application.
         */
        'cache' => true,
        
        /**
         * Cache Expiry
         * 
         * Time in seconds before cached translations expire.
         * Set to 0 for no expiry (cache indefinitely until cleared).
         * 
         * Note: This is for future file-based caching implementation.
         * Current memory caching does not use this setting.
         */
        'cacheExpiry' => 3600, // 1 hour
        
        /**
         * Log Missing Keys
         * 
         * Whether to log translation keys that are requested but not found.
         * Useful for identifying missing translations during development.
         * 
         * Missing keys are written to tmp/logs/i18n.log
         */
        'logMissingKeys' => true,
        
        /**
         * Return Key on Missing
         * 
         * Whether to return the translation key itself when a translation
         * is not found. If false, returns an empty string.
         * 
         * Setting this to true makes it easier to identify missing translations
         * in the UI during development.
         */
        'returnKeyOnMissing' => true,
        
        /**
         * Language Detection Priority
         * 
         * The order in which to detect the user's preferred language:
         * 1. api_parameter: Check API request parameter
         * 2. session: Check session variable
         * 3. user_preference: Check user's database preference
         * 4. domain: Check domain-specific configuration
         * 5. browser: Check Accept-Language header
         * 6. default: Use default language
         */
        'detectionOrder' => [
            'api_parameter',
            'session',
            'user_preference',
            'domain',
            'browser',
            'default'
        ],
        
        /**
         * API Language Parameter
         * 
         * The name of the query/post parameter used to specify language
         * in API requests (e.g., ?language=en)
         */
        'apiParameterName' => 'language',
        
        /**
         * Session Language Key
         * 
         * The session key where the current language is stored.
         * Default: "Language.abbreviature" to match existing session structure.
         */
        'sessionKey' => 'Language.abbreviature',
        
        /**
         * Auto-load Domains
         * 
         * Translation domains (files) to automatically load on initialization.
         * Common domains that are used on most pages should be listed here.
         * 
         * Domain-specific translations can be lazy-loaded as needed.
         */
        'autoloadDomains' => [
            'common',
            'errors'
        ],
        
        /**
         * Plugin Translation Auto-discovery
         * 
         * Whether to automatically discover and load translations from
         * active plugins. When true, checks each plugin's config/locales
         * directory for translation files.
         */
        'autoloadPlugins' => true,
        
        /**
         * Locale Path
         * 
         * Base path to core translation files.
         * Default: config/locales/
         * 
         * Individual language paths are constructed as:
         * {localePath}/{language}/{domain}.json
         */
        'localePath' => null, // null = auto-detect (config/locales/)
        
        /**
         * Compile Translations
         * 
         * Whether to compile JSON translations to PHP arrays for better
         * performance in production. Compiled files are stored in tmp/cache/i18n/
         * 
         * Note: This is for future optimization implementation.
         */
        'compile' => false,
        
        /**
         * Pluralization Rules
         * 
         * Language-specific pluralization rules.
         * Defines how to determine plural forms based on count.
         * 
         * Most Romance languages (es, pt, fr, it) use the same rule:
         * - 0, 1 = singular
         * - 2+ = plural
         * 
         * Some languages have more complex rules (e.g., Polish, Russian).
         */
        'pluralRules' => [
            'es' => function($count) {
                return ($count == 1) ? 'singular' : 'plural';
            },
            'en' => function($count) {
                return ($count == 1) ? 'singular' : 'plural';
            },
            'pt' => function($count) {
                return ($count == 1) ? 'singular' : 'plural';
            }
        ]
    ]
];

return $CONFIG;
