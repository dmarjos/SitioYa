<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses('sys.cache.CacheManager');

/**
 * Cache Management Controller
 * 
 * Provides admin interface for viewing cache statistics,
 * clearing caches, and managing cache engines.
 */
class CacheController extends AdminSuperController {

    protected $roles = ['Superusuario', 'Administrador'];
    protected $rules = ['cache'];

    /**
     * Cache management dashboard
     * 
     * Shows statistics for all cache domains and engines
     */
    public function index() {
        $this->breadcrumb = [
            ["texto" => __d('breadcrumbs', 'home'), "link" => Koshkil::getLink("/admin")],
            ["texto" => "Sistema", "link" => ""],
            ["texto" => __d('admin', 'cache.title'), "active" => true],
        ];

        WebElements::addScript('/js/admin/sistema/cache.js');
        WebElements::addStyle('/css/admin/sistema/cache.css');

        // Get cache configuration
        $cacheConfig = Configure::read('Cache');
        $enabled = $cacheConfig['enabled'] ?? false;
        
        if (!$enabled) {
            $this->set([
                'enabled' => false,
                'message' => __d('admin', 'cache.disabled')
            ]);
            return;
        }

        // Collect statistics from all domains
        $domains = ['i18n', 'models', 'plugins', 'query', 'session', 'api', 'default'];
        $statistics = [];
        
        foreach ($domains as $domain) {
            try {
                $engine = CacheManager::engine($domain);
                if ($engine) {
                    $stats = $engine->getStats();
                    $domainConfig = $cacheConfig['domains'][$domain] ?? [];
                    
                    $statistics[$domain] = [
                        'engine' => $domainConfig['engine'] ?? $cacheConfig['default'],
                        'enabled' => $domainConfig['enabled'] ?? true,
                        'ttl' => $domainConfig['ttl'] ?? $cacheConfig['globalTTL'],
                        'stats' => $stats
                    ];
                }
            } catch (Exception $e) {
                $statistics[$domain] = [
                    'error' => $e->getMessage()
                ];
            }
        }

        // Get Redis connection info if enabled
        $redisInfo = null;
        if (isset($cacheConfig['engines']['redis']['enabled']) && 
            $cacheConfig['engines']['redis']['enabled']) {
            try {
                // Create a Redis engine instance specifically
                $redisConfig = $cacheConfig['engines']['redis'];
                if (!isset($redisConfig['prefix'])) {
                    $redisConfig['prefix'] = $cacheConfig['engines']['redis']['prefix'] ?? 'koshkil_';
                }
                $redisEngine = CacheManager::create('redis', $redisConfig);
                if (method_exists($redisEngine, 'getConnectionInfo')) {
                    $redisInfo = $redisEngine->getConnectionInfo();
                }
            } catch (Exception $e) {
                $redisInfo = ['error' => $e->getMessage()];
            }
        }

        $this->set([
            'enabled' => true,
            'statistics' => $statistics,
            'redisInfo' => $redisInfo,
            'config' => $cacheConfig
        ]);
    }

    /**
     * Clear cache for specific domain or all
     * 
     * @param string|null $domain Domain to clear (null = all)
     */
    public function clear($domain = null) {
        if (!$this->Request->isPost()) {
            $this->Response->redirect('/admin/sistema/cache');
            return;
        }

        $success = true;
        $message = '';

        try {
            if ($domain && $domain !== 'all') {
                // Clear specific domain
                $cache = CacheManager::engine($domain);
                if ($cache) {
                    $cache->flush();
                    $message = sprintf(__d('admin', 'cache.cleared_domain'), $domain);
                } else {
                    $success = false;
                    $message = sprintf(__d('admin', 'cache.domain_not_found'), $domain);
                }
            } else {
                // Clear all caches
                CacheManager::clearAllEngines();
                $message = __d('admin', 'cache.cleared_all');
            }
        } catch (Exception $e) {
            $success = false;
            $message = sprintf(__d('admin', 'cache.clear_error'), $e->getMessage());
        }

        // Return JSON for AJAX requests
        if ($this->Request->ajax) {
            $this->Response->setContentType('application/json');
            echo json_encode([
                'success' => $success,
                'message' => $message
            ]);
            exit;
        }

        // Redirect with flash message for regular requests
        $this->Session->write('Flash.message', $message);
        $this->Session->write('Flash.type', $success ? 'success' : 'error');
        $this->Response->redirect('/admin/sistema/cache');
    }

    /**
     * Get cache statistics via AJAX
     * 
     * Returns JSON with current cache statistics
     */
    public function stats() {
        if (!$this->Request->ajax) {
            $this->Response->redirect('/admin/sistema/cache');
            return;
        }

        $domain = $this->Request->domain ?? null;
        
        if ($domain) {
            // Get stats for specific domain
            try {
                $engine = CacheManager::engine($domain);
                $stats = $engine ? $engine->getStats() : null;
                
                $this->Response->setContentType('application/json');
                echo json_encode([
                    'success' => true,
                    'domain' => $domain,
                    'stats' => $stats
                ]);
            } catch (Exception $e) {
                $this->Response->setContentType('application/json');
                echo json_encode([
                    'success' => false,
                    'error' => $e->getMessage()
                ]);
            }
        } else {
            // Get stats for all domains
            $domains = ['i18n', 'models', 'plugins', 'query', 'session', 'api', 'default'];
            $allStats = [];
            
            foreach ($domains as $d) {
                try {
                    $engine = CacheManager::engine($d);
                    if ($engine) {
                        $allStats[$d] = $engine->getStats();
                    }
                } catch (Exception $e) {
                    $allStats[$d] = ['error' => $e->getMessage()];
                }
            }
            
            $this->Response->setContentType('application/json');
            echo json_encode([
                'success' => true,
                'stats' => $allStats
            ]);
        }
        exit;
    }

    /**
     * Warm cache
     * 
     * Triggers cache warming for specified domain or all
     */
    public function warm() {
        if (!$this->Request->isPost()) {
            $this->Response->redirect('/admin/sistema/cache');
            return;
        }
        $domain = $this->Request->domain ?? null;
        $success = true;
        $message = '';

        try {
            // Execute warm-cache script
            $scriptPath = Configure::read('System.PhysicalPath') . '/app/bin/warm-cache.php';
            $cmd = "php {$scriptPath}";
            
            if ($domain && $domain !== 'all') {
                $cmd .= " --domain={$domain}";
            }
            
            $cmd .= " 2>&1";
            $returnCode = 0;
            exec($cmd, $output, $returnCode);
            
            if ($returnCode === 0) {
                $message = __d('admin', 'cache.warmed_success');
            } else {
                $success = false;
                $message = __d('admin', 'cache.warm_error') . ': ' . implode("\n", $output);
            }
        } catch (Exception $e) {
            $success = false;
            $message = sprintf(__d('admin', 'cache.warm_error'), $e->getMessage());
        }

        // Return JSON for AJAX requests
        if ($this->Request->ajax) {
            $this->Response->setContentType('application/json');
            echo json_encode([
                'success' => $success,
                'message' => $message,
                'output' => $output ?? []
            ]);
            exit;
        }

        // Redirect with flash message
        $this->Session->write('Flash.message', $message);
        $this->Session->write('Flash.type', $success ? 'success' : 'error');
        $this->Response->redirect('/admin/sistema/cache');
    }
}
