<?php
Koshkil::Uses('sys.cache.CacheEngineAbstract');
Koshkil::Uses('sys.tools.utils.fileUtils');

/**
 * File Cache Engine
 *
 * Stores cache data in JSON or serialized PHP files on disk.
 * Supports hash-based subdirectory distribution and optional gzip compression.
 */
class FileCacheEngine extends CacheEngineAbstract {
    
    /**
     * Base cache directory path
     * @var string
     */
    private $basePath;
    
    /**
     * File format (json or php)
     * @var string
     */
    private $format;
    
    /**
     * Whether to use gzip compression
     * @var bool
     */
    private $gzip;
    
    /**
     * Number of subdirectory levels for hash distribution
     * @var int
     */
    private $subdirectories;
    
    /**
     * File permission mode
     * @var int
     */
    private $permission;
    
    /**
     * Directory permission mode
     * @var int
     */
    private $dirPermission;
    
    /**
     * {@inheritdoc}
     */
    protected function getDefaultConfig(): array {
        return [
            'path' => Koshkil::getPath('/tmp/cache'),
            'format' => 'json',
            'permission' => 0664,
            'dirPermission' => 0775,
            'prefix' => '',
            'subdirectories' => 0,
            'gzip' => false,
            'serialize' => 'auto'
        ];
    }
    
    /**
     * {@inheritdoc}
     */
    protected function initialize(): void {
        $this->basePath = rtrim($this->config['path'], '/');
        $this->format = $this->config['format'];
        $this->gzip = $this->config['gzip'];
        $this->subdirectories = $this->config['subdirectories'];
        $this->permission = $this->config['permission'];
        $this->dirPermission = $this->config['dirPermission'];
        
        // Ensure base directory exists
        $this->ensureDirectory($this->basePath);
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _read(string $key, $lastModified = null) {
        $filePath = $this->getFilePath($key);
        
        if (!file_exists($filePath)) {
            return null;
        }
        
        // Check if expired
        if ($this->isFileExpired($filePath, $lastModified)) {
            $this->_delete($key);
            return null;
        }
        
        try {
            $contents = $this->readFile($filePath);
            $data = $this->decodeData($contents);
            
            // Check expiration in data
            if (isset($data['expires']) && $this->isExpired($data['expires'])) {
                $this->_delete($key);
                return null;
            }
            
            return $data['value'] ?? null;
            
        } catch (Exception $e) {
            $this->logError("Failed to read cache key '{$key}': " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _write(string $key, $value, int $ttl): bool {
        $filePath = $this->getFilePath($key);
        
        // Ensure directory exists
        $directory = dirname($filePath);
        if (!$this->ensureDirectory($directory)) {
            return false;
        }
        
        // Prepare cache data
        $expires = $this->calculateExpiration($ttl);
        $data = [
            'key' => $key,
            'value' => $value,
            'ttl' => $ttl,
            'created' => time(),
            'expires' => $expires
        ];
        
        try {
            $contents = $this->encodeData($data);
            
            // Write atomically using temp file + rename
            return $this->writeFileAtomic($filePath, $contents);
            
        } catch (Exception $e) {
            $this->logError("Failed to write cache key '{$key}': " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _delete(string $key): bool {
        $filePath = $this->getFilePath($key);
        
        if (!file_exists($filePath)) {
            return true;
        }
        
        return @unlink($filePath);
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _exists(string $key): bool {
        $filePath = $this->getFilePath($key);
        
        if (!file_exists($filePath)) {
            return false;
        }
        
        return !$this->isFileExpired($filePath);
    }
    
    /**
     * {@inheritdoc}
     */
    protected function _clear(): bool {
        return $this->clearDirectory($this->basePath);
    }
    
    // ========== File System Operations ==========
    
    /**
     * Get the file path for a cache key
     *
     * @param string $key Cache key
     * @return string Full file path
     */
    private function getFilePath(string $key): string {
        $filename = $this->sanitizeFilename($key);
        
        if ($this->subdirectories > 0) {
            $hash = md5($key);
            $subPath = '';
            for ($i = 0; $i < $this->subdirectories; $i++) {
                $subPath .= '/' . $hash[$i];
            }
            return "{$this->basePath}{$subPath}/{$filename}";
        }
        
        return "{$this->basePath}/{$filename}";
    }
    
    /**
     * Sanitize a key to be a valid filename
     *
     * @param string $key Cache key
     * @return string Safe filename
     */
    private function sanitizeFilename(string $key): string {
        $safe = preg_replace('/[^a-zA-Z0-9_\-.]/', '_', $key);
        $extension = $this->gzip ? '.cache.gz' : '.cache';
        return $safe . $extension;
    }
    
    /**
     * Ensure a directory exists and is writable
     *
     * @param string $path Directory path
     * @return bool True if directory exists and is writable
     */
    private function ensureDirectory(string $path): bool {
        if (is_dir($path) && is_writable($path)) {
            return true;
        }
        
        if (!is_dir($path)) {
            if (@mkdir($path, $this->dirPermission, true)) {
                @chmod($path, $this->dirPermission);
                return true;
            }
            $this->logError("Failed to create cache directory: {$path}");
            return false;
        }
        
        if (!is_writable($path)) {
            $this->logError("Cache directory is not writable: {$path}");
            return false;
        }
        
        return true;
    }
    
    /**
     * Read file contents with optional gzip decompression
     *
     * @param string $filePath File path
     * @return string File contents
     */
    private function readFile(string $filePath): string {
        if ($this->gzip) {
            return gzuncompress(file_get_contents($filePath));
        }
        return file_get_contents($filePath);
    }
    
    /**
     * Write file atomically with optional gzip compression
     *
     * @param string $filePath File path
     * @param string $contents Contents to write
     * @return bool True on success
     */
    private function writeFileAtomic(string $filePath, string $contents): bool {
        $tempFile = $filePath . '.' . uniqid('tmp', true);
        
        // Compress if enabled
        if ($this->gzip) {
            $contents = gzcompress($contents);
        }
        
        // Write to temp file
        if (file_put_contents($tempFile, $contents, LOCK_EX) === false) {
            return false;
        }
        
        // Set permissions
        @chmod($tempFile, $this->permission);
        
        // Atomic rename
        if (!@rename($tempFile, $filePath)) {
            @unlink($tempFile);
            return false;
        }
        
        return true;
    }
    
    /**
     * Encode data for storage
     *
     * @param array $data Data to encode
     * @return string Encoded data
     */
    private function encodeData(array $data): string {
        if ($this->format === 'json') {
            return json_encode($data, JSON_PRETTY_PRINT);
        }
        return serialize($data);
    }
    
    /**
     * Decode data from storage
     *
     * @param string $contents Encoded data
     * @return array Decoded data
     */
    private function decodeData(string $contents): array {
        if ($this->format === 'json') {
            $decoded = json_decode($contents, true);
            return is_array($decoded) ? $decoded : [];
        }
        return unserialize($contents);
    }
    
    /**
     * Check if a cache file is expired based on modification time
     *
     * @param string $filePath File path
     * @return bool True if expired
     */
    private function isFileExpired(string $filePath, int $lastModified = null): bool {
        // Quick check using file modification time
        // Read the actual data for precise expiration checking
        try {
            $contents = $this->readFile($filePath);
            $data = $this->decodeData($contents);
            
            if ($lastModified !== null) {
                if (filemtime($filePath) < $lastModified) {
                    return true;
                }
            }

            if (isset($data['expires'])) {
                return $this->isExpired($data['expires']);
            }
            
            // No expiration set, check TTL
            if (isset($data['created'], $data['ttl']) && $data['ttl'] > 0) {
                return time() > ($data['created'] + $data['ttl']);
            }
            
            // No expiration, file is valid
            return false;
            
        } catch (Exception $e) {
            // If we can't read it, consider it expired
            return true;
        }
    }
    
    /**
     * Recursively clear a directory
     *
     * @param string $directory Directory path
     * @return bool True on success
     */
    private function clearDirectory(string $directory): bool {
        if (!is_dir($directory)) {
            return true;
        }
        
        $items = scandir($directory);
        $success = true;
        
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            
            $path = $directory . '/' . $item;
            
            if (is_dir($path)) {
                // Recursively clear subdirectory
                if (!$this->clearDirectory($path)) {
                    $success = false;
                }
                // Try to remove empty directory
                @rmdir($path);
            } else if (is_file($path)) {
                // Delete cache files only
                if (strpos($item, '.cache') !== false) {
                    if (!@unlink($path)) {
                        $success = false;
                    }
                }
            }
        }
        
        return $success;
    }
    
    /**
     * Run garbage collection to remove expired files
     *
     * @param int $maxAge Maximum age in seconds (0 = clean all expired)
     * @return int Number of files deleted
     */
    public function gc(int $maxAge = 0): int {
        return $this->gcDirectory($this->basePath, $maxAge);
    }
    
    /**
     * Recursively garbage collect a directory
     *
     * @param string $directory Directory path
     * @param int $maxAge Maximum age in seconds
     * @return int Number of files deleted
     */
    private function gcDirectory(string $directory, int $maxAge): int {
        if (!is_dir($directory)) {
            return 0;
        }
        
        $items = scandir($directory);
        $deleted = 0;
        
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            
            $path = $directory . '/' . $item;
            
            if (is_dir($path)) {
                $deleted += $this->gcDirectory($path, $maxAge);
            } else if (is_file($path) && strpos($item, '.cache') !== false) {
                // Check if file should be deleted
                if ($maxAge > 0) {
                    // Delete if older than maxAge
                    if (time() - filemtime($path) > $maxAge) {
                        if (@unlink($path)) {
                            $deleted++;
                        }
                    }
                } else {
                    // Delete if expired
                    if ($this->isFileExpired($path)) {
                        if (@unlink($path)) {
                            $deleted++;
                        }
                    }
                }
            }
        }
        
        return $deleted;
    }
}
