<?php
Koshkil::uses('com.AdminJavascriptController');
Koshkil::uses('sys.tools.I18n');
Koshkil::uses('sys.http.Route');

/**
 * I18nController
 * 
 * Exposes translation files to JavaScript for frontend internationalization.
 * Only exposes core translation files and current plugin translations.
 */
class I18nController extends AdminJavascriptController {

    /**
     * Generate JavaScript with translation data
     * 
     * @return void
     */
    public function javascript() {
        // Get current language from session
        $language = $this->Session->read("Language.abbreviature");
        if (!$language) {
            $language = Configure::read('I18n.defaultLanguage') ?: 'es';
        }
        
        // Set language in I18n
        I18n::setLanguage($language);
        
        // Core translation domains to expose
        $coreDomains = ['common', 'menu', 'errors', 'validation', 'admin', 'messages'];
        
        // Load core translations
        $translations = [
            'language' => $language,
            'core' => []
        ];
        
        foreach ($coreDomains as $domain) {
            $translations['core'][$domain] = $this->loadDomainData($domain, $language);
        }
        
        // Get current plugin from route
        $route = Route::get();
        $currentPlugin = isset($route['plugin']) ? $route['plugin'] : null;
        
        // If no plugin in current route, try to extract it from the referrer
        if (!$currentPlugin && isset($_SERVER['HTTP_REFERER'])) {
            $currentPlugin = $this->extractPluginFromUrl($_SERVER['HTTP_REFERER']);
        }
        
        // Load plugin translations if plugin is detected
        if ($currentPlugin) {
            $translations['plugin'] = [
                'name' => $currentPlugin,
                'translations' => []
            ];
            
            $pluginLocalePath = Configure::read("System.PhysicalPath") . DS . 'plugins' . DS . $currentPlugin . DS . 'config' . DS . 'locales';
            
            if (is_dir($pluginLocalePath)) {
                $languagePath = $pluginLocalePath . DS . $language;
                
                // Check if language directory exists, fallback to default
                if (!is_dir($languagePath)) {
                    $languagePath = $pluginLocalePath . DS . (Configure::read('I18n.defaultLanguage') ?: 'es');
                }
                
                if (is_dir($languagePath)) {
                    $files = glob($languagePath . DS . '*.json');
                    
                    foreach ($files as $file) {
                        $domain = basename($file, '.json');
                        $translations['plugin']['translations'][$domain] = $this->loadJsonFile($file);
                    }
                }
            }
        }
        
        // Generate JavaScript code to extend $.koshkilJS.i18n
        // The translation helper functions are defined in webroot/js/plugins/koshkil/modules/translations.js
        $js = '$.extend(true, $.koshkilJS, {' . "\n";
        $js .= "\t" . 'i18n: ' . json_encode($translations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
        $js .= '});' . "\n";
        
        $this->Response->setBody($js);
    }
    
    /**
     * Load translation domain data
     * 
     * @param string $domain Domain name
     * @param string $language Language code
     * @return array Translation data or empty array if not found
     */
    private function loadDomainData($domain, $language) {
        $basePath = Configure::read("System.PhysicalPath") . DS . 'config' . DS . 'locales';
        $filePath = $basePath . DS . $language . DS . $domain . '.json';
        
        // Try fallback language if file doesn't exist
        if (!file_exists($filePath)) {
            $defaultLang = Configure::read('I18n.defaultLanguage') ?: 'es';
            if ($language !== $defaultLang) {
                $filePath = $basePath . DS . $defaultLang . DS . $domain . '.json';
            }
        }
        
        return $this->loadJsonFile($filePath);
    }
    
    /**
     * Load and parse JSON file
     * 
     * @param string $filePath Full path to JSON file
     * @return array Parsed JSON data or empty array if file doesn't exist or is invalid
     */
    private function loadJsonFile($filePath) {
        if (!file_exists($filePath)) {
            return [];
        }
        
        $json = file_get_contents($filePath);
        $data = json_decode($json, true);
        
        if ($data === null) {
            return [];
        }
        
        return $data;
    }
    
    /**
     * Extract plugin name from a URL
     * 
     * Parses a referrer URL and attempts to extract the plugin name
     * by checking the path segments against enabled plugins.
     * 
     * @param string $url Full URL (typically from HTTP_REFERER)
     * @return string|null Plugin name if found, null otherwise
     */
    private function extractPluginFromUrl($url) {
        Koshkil::uses('sys.web.Plugins.PluginsManager');
        
        // Parse the URL to get the path
        $urlParts = parse_url($url);
        if (!isset($urlParts['path'])) {
            return null;
        }
        
        $path = $urlParts['path'];
        
        // Remove leading slash and base folder if present
        $path = ltrim($path, '/');
        if (substr($path, 0, strlen(Configure::read("System.BaseFolder") ?? '')) == Configure::read("System.BaseFolder") ?? '') {
            $path = substr($path, strlen(Configure::read("System.BaseFolder") ?? ''));
        }
        
        // Split path into segments
        $pathParts = explode('/', $path);
        
        // Get list of enabled plugins
        $enabledPlugins = PluginsManager::getInstalledPlugins();
        
        // Check if first segment after 'admin' is a plugin
        $offset = 0;
        if (isset($pathParts[0]) && $pathParts[0] === 'admin') {
            $offset = 1;
        }
        
        if (isset($pathParts[$offset]) && in_array($pathParts[$offset], $enabledPlugins ?? [])) {
            return $pathParts[$offset];
        }
        
        return null;
    }

}
