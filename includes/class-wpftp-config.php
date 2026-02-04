<?php

class WPFTP_Config {
    private static $instance = null;
    
    private static $default_options = [
        'version' => WPFTP_VERSION,
        'ftp_server' => '',
        'ftp_port' => 21,
        'ftp_user_name' => '',
        'ftp_user_pass' => '',
        'ftp_basedir' => '/',
        'no_local_file' => false,
        'ftp_url_path' => '',
        'use_ftps' => false,
        'passive_mode' => true,
        'max_file_size' => 10485760, // 10MB
        'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx'],
        'backup_enabled' => true,
        'auto_retry' => true,
        'max_retries' => 3,
        'retry_delay' => 5, // seconds
        'enable_logging' => true,
    ];
    
    private function __construct() {}
    
    public static function getInstance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public static function get_options() {
        $options = get_option('wpftp_options', []);
        return wp_parse_args($options, self::$default_options);
    }
    
    public static function update_options($new_options) {
        $options = self::get_options();
        $options = wp_parse_args($new_options, $options);
        update_option('wpftp_options', $options);
    }
    
    public static function get_option($key) {
        $options = self::get_options();
        return isset($options[$key]) ? $options[$key] : null;
    }
    
    public static function encrypt_password($password) {
        if (empty($password)) {
            return '';
        }
        return wp_hash_password($password);
    }
    
    public static function verify_password($password, $hash) {
        return wp_check_password($password, $hash);
    }
} 