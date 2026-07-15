<?php
Koshkil::Uses('sys.cache.CacheEngineAbstract');

/**
 * Redis Cache Engine
 *
 * Stores cache data in Redis server with automatic connection management,
 * pipelining for bulk operations, and fallback handling.
 */
class RedisCacheEngine extends CacheEngineAbstract {
    
    /**
     * Redis connection instance
     * @var Redis|null
     */
    private $connection = null;
    
    /**
     * Whether using persistent connection
     * @var bool
     */
    private $persistent;
    
    /**
     * Redis host
     * @var string
     */
    private $host;
    
    /**
     * Redis port
     * @var int
     */
    private $port;
    
    /**
     * Redis password
     * @var string|null
     */
    private $password;
    
    /**
     * Redis database index
     * @var int
     */
    private $database;
    
    /**
     * Connection timeout
     * @var float
     */
    private $timeout;
    
    /**
     * {@inheritdoc}
     */
    protected function getDefaultConfig(): array {
        return [
            'host' => '127.0.0.1',
            'port' => 6379,
            'password' => null,
            'database' => 0,
            'timeout' => 2.5,
            'persistent' => true,
            'prefix' => 'koshkil_',
            'serialize' => 'php'
        ];
    }
    
    /**
     * {@inheritdoc}
     */
    protected function initialize(): void {
        $this->host = $this->config['host'];
        $this->port = $this->config['port'];
        $this->password = $this->config['password'];
        $this->database = $this->config['database'];
        $this->timeout = $this->config['timeout'];
        $this->persistent = $this->config['persistent'];
        
        // Try to connect
        $this->connect();
    }
    
    /**
     * Connect to Redis server
     *
     * @return bool True if connected
     */
    private function connect(): bool {
        if ($this->connection !== null && $this->isConnected()) {
            return true;
        }
        
        try {
            if (!extension_loaded('redis')) {
                throw new Exception('Redis extension not loaded');
            }
            
            $this->connection = new Redis();
            
            // Connect
            if ($this->persistent) {
                $result = $this->connection->pconnect($this->host, $this->port, $this->timeout);
            } else {
                $result = $this->connection->connect($this->host, $this->port, $this->timeout);
            }
            
            if (!$result) {
                throw new Exception('Connection failed');
            }
            
            // Authenticate if password provided
            if ($this->password) {
                if (!$this->connection->auth($this->password)) {
                    throw new Exception('Authentication failed');
                }
            }
            
            // Select database
            if ($this->database > 0) {
                $this->connection->select($this->database);
            }
            
            // Set serialization mode
            $this->setSerializationMode();
            
            return true;
            
        } catch (Exception $e) {
            $this->logError("Redis connection failed: " . $e->getMessage());
            $this->connection = null;
            return false;
        }
    }
    
    /**
     * Set Redis serialization mode based on config
     *
     * @return void
     */
    private function setSerializationMode(): void {
        if (!$this->connection) {
            return;
        }
        
        $serializer = $this->config['serialize'] ?? 'php';
        
        switch ($serializer) {
            case 'php':
                $this->connection->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_PHP);
                break;
            case 'igbinary':
                if (defined('Redis::SERIALIZER_IGBINARY')) {
                    $this->connection->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_IGBINARY);
                }
                break;
            case 'json':
                $this->connection->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_NONE);
                break;
            default:
                $this->connection->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_NONE);
        }
    }
    
    /**
     * Check if connected to Redis
     *
     * @return bool True if connected
     */
    private function isConnected(): bool {
        if ($this->connection === null) {
            return false;
        }
        
        try {
            return $this->connection->ping() !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Ensure connection is established
     *
     * @return bool True if connected
     */
    private function ensureConnection(): bool {
        if ($this->isConnected()) {
            return true;
        }
        
        return $this->connect();
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _read(string $key, int $lastModified = null) {
        if (!$this->ensureConnection()) {
            return null;
        }
        
        try {
            $value = $this->connection->get($key);
            
            if ($value === false) {
                return null;
            }
            
            // If using JSON serialization, decode manually
            if ($this->config['serialize'] === 'json') {
                return json_decode($value, true);
            }
            
            return $value;
            
        } catch (Exception $e) {
            $this->handleError($e, "Failed to read key '{$key}'");
            return null;
        }
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _write(string $key, $value, int $ttl): bool {
        if (!$this->ensureConnection()) {
            return false;
        }
        
        try {
            // If using JSON serialization, encode manually
            if ($this->config['serialize'] === 'json') {
                $value = json_encode($value);
            }
            
            if ($ttl > 0) {
                return $this->connection->setex($key, $ttl, $value);
            } else {
                return $this->connection->set($key, $value);
            }
            
        } catch (Exception $e) {
            $this->handleError($e, "Failed to write key '{$key}'");
            return false;
        }
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _delete(string $key): bool {
        if (!$this->ensureConnection()) {
            return false;
        }
        
        try {
            return $this->connection->del($key) > 0;
        } catch (Exception $e) {
            $this->handleError($e, "Failed to delete key '{$key}'");
            return false;
        }
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _exists(string $key): bool {
        if (!$this->ensureConnection()) {
            return false;
        }
        
        try {
            return $this->connection->exists($key) > 0;
        } catch (Exception $e) {
            $this->handleError($e, "Failed to check existence of key '{$key}'");
            return false;
        }
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _clear(): bool {
        if (!$this->ensureConnection()) {
            return false;
        }
        
        try {
            // Use pattern matching to delete only keys with our prefix
            if ($this->prefix) {
                $keys = $this->connection->keys($this->prefix . '*');
                if (!empty($keys)) {
                    $this->connection->del($keys);
                }
            } else {
                // No prefix, flush entire database
                $this->connection->flushDB();
            }
            return true;
        } catch (Exception $e) {
            $this->handleError($e, "Failed to clear cache");
            return false;
        }
    }
    
    /**
     * {@inheritdoc}
     */
    public function increment(string $key, int $step = 1) {
        if (!$this->ensureConnection()) {
            return false;
        }
        
        $normalizedKey = $this->buildKey($key);
        
        try {
            return $this->connection->incrBy($normalizedKey, $step);
        } catch (Exception $e) {
            $this->handleError($e, "Failed to increment key '{$key}'");
            return false;
        }
    }
    
    /**
     * {@inheritdoc}
     */
    public function decrement(string $key, int $step = 1) {
        if (!$this->ensureConnection()) {
            return false;
        }
        
        $normalizedKey = $this->buildKey($key);
        
        try {
            return $this->connection->decrBy($normalizedKey, $step);
        } catch (Exception $e) {
            $this->handleError($e, "Failed to decrement key '{$key}'");
            return false;
        }
    }
    
    /**
     * {@inheritdoc}
     * Optimized using Redis pipeline
     */
    public function getMultiple(array $keys): array {
        if (!$this->ensureConnection()) {
            return [];
        }
        
        $normalizedKeys = array_map([$this, 'buildKey'], $keys);
        
        try {
            $values = $this->connection->mGet($normalizedKeys);
            
            $result = [];
            foreach ($keys as $index => $originalKey) {
                $value = $values[$index];
                if ($value !== false) {
                    // Decode JSON if needed
                    if ($this->config['serialize'] === 'json') {
                        $value = json_decode($value, true);
                    }
                    $result[$originalKey] = $value;
                }
            }
            
            return $result;
            
        } catch (Exception $e) {
            $this->handleError($e, "Failed to get multiple keys");
            return [];
        }
    }
    
    /**
     * {@inheritdoc}
     * Optimized using Redis pipeline
     */
    public function setMultiple(array $values, int $ttl = 0): bool {
        if (!$this->ensureConnection()) {
            return false;
        }
        
        try {
            $pipeline = $this->connection->multi(Redis::PIPELINE);
            
            foreach ($values as $key => $value) {
                $normalizedKey = $this->buildKey($key);
                
                // Encode JSON if needed
                if ($this->config['serialize'] === 'json') {
                    $value = json_encode($value);
                }
                
                if ($ttl > 0) {
                    $pipeline->setex($normalizedKey, $ttl, $value);
                } else {
                    $pipeline->set($normalizedKey, $value);
                }
            }
            
            $results = $pipeline->exec();
            
            // Check if all succeeded
            foreach ($results as $result) {
                if ($result === false) {
                    return false;
                }
            }
            
            return true;
            
        } catch (Exception $e) {
            $this->handleError($e, "Failed to set multiple keys");
            return false;
        }
    }
    
    /**
     * {@inheritdoc}
     * Optimized using Redis pipeline
     */
    public function deleteMultiple(array $keys): bool {
        if (!$this->ensureConnection()) {
            return false;
        }
        
        $normalizedKeys = array_map([$this, 'buildKey'], $keys);
        
        try {
            $this->connection->del($normalizedKeys);
            return true;
        } catch (Exception $e) {
            $this->handleError($e, "Failed to delete multiple keys");
            return false;
        }
    }
    
    /**
     * Handle Redis errors
     *
     * @param Exception $exception The exception
     * @param string $message Error message
     * @return void
     */
    private function handleError(Exception $exception, string $message): void {
        $this->logError("{$message}: " . $exception->getMessage());
        
        // Disconnect on error
        $this->disconnect();
    }
    
    /**
     * Disconnect from Redis
     *
     * @return void
     */
    private function disconnect(): void {
        if ($this->connection !== null && !$this->persistent) {
            try {
                $this->connection->close();
            } catch (Exception $e) {
                // Ignore close errors
            }
        }
        $this->connection = null;
    }
    
    /**
     * Get Redis connection info
     *
     * @return array Connection information
     */
    public function getConnectionInfo(): array {
        if (!$this->connection) {
            return ['connected' => false];
        }
        
        try {
            $info = $this->connection->info();
            return [
                'connected' => $this->isConnected(),
                'host' => $this->host,
                'port' => $this->port,
                'database' => $this->database,
                'persistent' => $this->persistent,
                'used_memory' => $info['used_memory_human'] ?? 'unknown',
                'connected_clients' => $info['connected_clients'] ?? 'unknown'
            ];
        } catch (Exception $e) {
            return ['connected' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * Destructor - ensure clean disconnection
     */
    public function __destruct() {
        if (!$this->persistent) {
            $this->disconnect();
        }
    }
}
