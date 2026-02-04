<?php

class WPFTP_Logger {
    private static $instance = null;
    private $log_enabled;
    private $log_file;
    
    private function __construct() {
        $this->log_enabled = WPFTP_Config::get_option('enable_logging');
        $upload_dir = wp_upload_dir();
        $this->log_file = $upload_dir['basedir'] . '/wpftp-logs/wpftp.log';
        
        // 确保日志目录存在
        if ($this->log_enabled) {
            $log_dir = dirname($this->log_file);
            if (!file_exists($log_dir)) {
                wp_mkdir_p($log_dir);
            }
        }
    }
    
    public static function getInstance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function log($message, $level = 'info') {
        if (!$this->log_enabled) {
            return;
        }
        
        $timestamp = current_time('mysql');
        $log_entry = sprintf(
            "[%s] [%s] %s\n",
            $timestamp,
            strtoupper($level),
            $message
        );
        
        error_log($log_entry, 3, $this->log_file);
    }
    
    public function error($message) {
        $this->log($message, 'error');
    }
    
    public function info($message) {
        $this->log($message, 'info');
    }
    
    public function debug($message) {
        $this->log($message, 'debug');
    }
    
    public function get_logs($lines = 100) {
        if (!file_exists($this->log_file)) {
            return [];
        }
        
        $logs = file($this->log_file);
        if (!$logs) {
            return [];
        }
        
        return array_slice($logs, -$lines);
    }
    
    public function clear_logs() {
        if (file_exists($this->log_file)) {
            unlink($this->log_file);
        }
    }
} 