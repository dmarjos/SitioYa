<?php
Koshkil::Uses('sys.KoshkilApplication');
Koshkil::Uses('sys.cache.CacheManager');

class Application extends KoshkilApplication {

    /**
     * Initialize application and cache system
     * 
     * @return void
     */
    public function startup() {
        parent::startup();
        
        // Initialize cache system early
        $cacheConfig = Configure::read('Cache');
        if ($cacheConfig && isset($cacheConfig['enabled']) && $cacheConfig['enabled']) {
            CacheManager::initialize($cacheConfig);
        }
    }
}