<?php

class WPFTP_Exception extends Exception {}

class WPFTP_API {
    private static $instance = null;
    private $conn_id;
    private $is_connected = false;
    private $options;
    private $logger;
    
    private function __construct() {
        $this->options = WPFTP_Config::get_options();
        $this->logger = WPFTP_Logger::getInstance();
    }
    
    public static function getInstance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function connect() {
        if ($this->is_connected) {
            return true;
        }
        
        try {
            // 尝试建立 FTPS 或 FTP 连接
            if ($this->options['use_ftps']) {
                $this->conn_id = ftp_ssl_connect($this->options['ftp_server'], $this->options['ftp_port']);
            } else {
                $this->conn_id = ftp_connect($this->options['ftp_server'], $this->options['ftp_port']);
            }
            
            if (!$this->conn_id) {
                throw new WPFTP_Exception("Failed to connect to FTP server");
            }
            
            // 登录
            $login_result = ftp_login(
                $this->conn_id,
                $this->options['ftp_user_name'],
                $this->options['ftp_user_pass']
            );
            
            if (!$login_result) {
                throw new WPFTP_Exception("Failed to login to FTP server");
            }
            
            // 设置被动模式
            ftp_pasv($this->conn_id, $this->options['passive_mode']);
            
            // 切换到基础目录
            if (!@ftp_chdir($this->conn_id, $this->options['ftp_basedir'])) {
                ftp_mkdir($this->conn_id, $this->options['ftp_basedir']);
                ftp_chdir($this->conn_id, $this->options['ftp_basedir']);
            }
            
            $this->is_connected = true;
            $this->logger->info("Successfully connected to FTP server");
            return true;
            
        } catch (Exception $e) {
            $this->logger->error("FTP connection error: " . $e->getMessage());
            throw new WPFTP_Exception("FTP connection error: " . $e->getMessage());
        }
    }
    
    public function ensureConnection() {
        if (!$this->is_connected) {
            return $this->connect();
        }
        return true;
    }
    
    protected function ftp_mksubdirs($ftpath) {
        $parts = explode('/', $ftpath);
        foreach ($parts as $part) {
            if (!@ftp_chdir($this->conn_id, $part)) {
                if (!@ftp_mkdir($this->conn_id, $part)) {
                    throw new WPFTP_Exception("Failed to create directory: " . $part);
                }
                ftp_chdir($this->conn_id, $part);
            }
        }
    }
    
    public function validateFile($file) {
        // 检查文件是否存在
        if (!file_exists($file)) {
            throw new WPFTP_Exception("File does not exist: " . $file);
        }
        
        // 检查文件大小
        $filesize = filesize($file);
        if ($filesize > $this->options['max_file_size']) {
            throw new WPFTP_Exception(sprintf(
                "File exceeds maximum size limit (%s > %s bytes)",
                $filesize,
                $this->options['max_file_size']
            ));
        }
        
        // 检查文件类型
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!in_array($ext, $this->options['allowed_types'])) {
            throw new WPFTP_Exception("File type not allowed: " . $ext);
        }
        
        return true;
    }
    
    public function upload($key, $localFilePath) {
        $retries = 0;
        $max_retries = $this->options['auto_retry'] ? $this->options['max_retries'] : 0;
        
        do {
            try {
                $this->ensureConnection();
                $this->validateFile($localFilePath);
                
                // 创建必要的目录
                $dir = dirname($key);
                if ($dir !== '.') {
                    ftp_chdir($this->conn_id, $this->options['ftp_basedir']);
                    $this->ftp_mksubdirs($dir);
                }
                
                // 上传文件
                $filesize = filesize($localFilePath);
                $this->logger->info("Starting upload of file: " . $key);
                
                $ret = ftp_nb_put(
                    $this->conn_id,
                    $this->options['ftp_basedir'] . '/' . $key,
                    $localFilePath,
                    FTP_BINARY
                );
                
                while ($ret == FTP_MOREDATA) {
                    $ret = ftp_nb_continue($this->conn_id);
                }
                
                if ($ret != FTP_FINISHED) {
                    throw new WPFTP_Exception("Failed to upload file: " . $key);
                }
                
                $this->logger->info("Successfully uploaded file: " . $key);
                return true;
                
            } catch (Exception $e) {
                $this->logger->error(sprintf(
                    "Upload failed (attempt %d/%d): %s",
                    $retries + 1,
                    $max_retries + 1,
                    $e->getMessage()
                ));
                
                if ($retries >= $max_retries) {
                    throw new WPFTP_Exception("Upload failed after " . ($retries + 1) . " attempts: " . $e->getMessage());
                }
                
                sleep($this->options['retry_delay']);
                $retries++;
            }
        } while ($retries <= $max_retries);
    }
    
    public function delete($key) {
        try {
            $this->ensureConnection();
            
            if (!@ftp_delete($this->conn_id, $this->options['ftp_basedir'] . '/' . $key)) {
                throw new WPFTP_Exception("Failed to delete file: " . $key);
            }
            
            $this->logger->info("Successfully deleted file: " . $key);
            return true;
            
        } catch (Exception $e) {
            $this->logger->error("Delete failed: " . $e->getMessage());
            throw new WPFTP_Exception("Delete failed: " . $e->getMessage());
        }
    }
    
    public function hasExist($key) {
        try {
            $this->ensureConnection();
            $size = ftp_size($this->conn_id, $this->options['ftp_basedir'] . '/' . $key);
            return $size !== -1;
        } catch (Exception $e) {
            return false;
        }
    }
    
    public function testConnection() {
        try {
            $this->connect();
            return [
                'success' => true,
                'message' => 'Successfully connected to FTP server'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    
    public function __destruct() {
        if ($this->conn_id && $this->is_connected) {
            ftp_close($this->conn_id);
        }
    }
} 