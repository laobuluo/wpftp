<?php
/**
* Plugin Name: WPFTP（自建FTP空间对象存储）
* Plugin URI: https://www.laojiang.me/5997.html
* Description: WordPress同步附件内容远程至自建FTP空间存储中，实现网站数据与静态资源分离，提高网站加载速度。公众号：老蒋朋友圈。
* Version: 5.2
* Requires at least: 5.0
* Requires PHP: 7.4
* Author: 老蒋和他的伙伴们
* Author URI: https://www.laojiang.me
* License: GPL v2 or later
* License URI: http://www.gnu.org/licenses/gpl-2.0.html
* Text Domain: WPFTP
*/


define('WPFTP_VERSION', '5.1');
define('WPFTP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WPFTP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WPFTP_BASENAME', plugin_basename(__FILE__));
define('WPFTP_BASEFOLDER', dirname(WPFTP_BASENAME));

// 加载必要的类文件
require_once WPFTP_PLUGIN_DIR . 'includes/class-wpftp-config.php';
require_once WPFTP_PLUGIN_DIR . 'includes/class-wpftp-logger.php';
require_once WPFTP_PLUGIN_DIR . 'includes/class-wpftp-api.php';

// 插件激活时的处理
register_activation_hook(__FILE__, 'wpftp_activate');
register_deactivation_hook(__FILE__, 'wpftp_deactivate');

function wpftp_activate() {
    $options = WPFTP_Config::get_options();
    if (isset($options['ftp_url_path']) && $options['ftp_url_path'] != '') {
        update_option('upload_url_path', $options['ftp_url_path']);
    }
    
    // 创建日志目录
    $upload_dir = wp_upload_dir();
    $log_dir = $upload_dir['basedir'] . '/wpftp-logs';
    if (!file_exists($log_dir)) {
        wp_mkdir_p($log_dir);
    }
}

function wpftp_deactivate() {
    $options = WPFTP_Config::get_options();
    $options['ftp_url_path'] = get_option('upload_url_path');
    WPFTP_Config::update_options($options);
    update_option('upload_url_path', '');
}

// 避免上传插件/主题被同步到FTP
if (substr_count($_SERVER['REQUEST_URI'], '/update.php') <= 0) {
    add_filter('wp_handle_upload', 'wpftp_upload_attachments');
}

// 附件更新后触发
add_filter('wp_update_attachment_metadata', 'wpftp_upload_and_thumbs');

// 检测不重复的文件名
add_filter('wp_unique_filename', 'wpftp_unique_filename');

// 删除文件时触发删除远端文件
add_action('delete_attachment', 'wpftp_delete_remote_attachment');

// 添加插件设置菜单
add_action('admin_menu', 'wpftp_add_setting_page');
add_filter('plugin_action_links', 'wpftp_plugin_action_links', 10, 2);

// 添加自定义样式和脚本
function wpftp_enqueue_admin_scripts() {
    wp_enqueue_style('wpftp-admin', WPFTP_PLUGIN_URL . 'css/admin.css');
}
add_action('admin_enqueue_scripts', 'wpftp_enqueue_admin_scripts');

// 文件上传处理
function wpftp_upload_attachments($upload) {
    try {
        $ftp = WPFTP_API::getInstance();
        $key = str_replace(wp_upload_dir()['basedir'] . '/', '', $upload['file']);
        $ftp->upload($key, $upload['file']);
        
        // 如果设置了不保留本地文件，则删除
        if (WPFTP_Config::get_option('no_local_file')) {
            @unlink($upload['file']);
        }
    } catch (Exception $e) {
        WPFTP_Logger::getInstance()->error("Upload attachment failed: " . $e->getMessage());
    }
    return $upload;
}

// 上传缩略图
function wpftp_upload_and_thumbs($metadata) {
    try {
        $ftp = WPFTP_API::getInstance();
        $upload_dir = wp_upload_dir();
        
        // 上传原图
        if (isset($metadata['file'])) {
            $file_path = $upload_dir['basedir'] . '/' . $metadata['file'];
            $ftp->upload($metadata['file'], $file_path);
        }
        
        // 上传缩略图
        if (isset($metadata['sizes'])) {
            $path = dirname($metadata['file']);
            foreach ($metadata['sizes'] as $size) {
                $file_path = $upload_dir['basedir'] . '/' . $path . '/' . $size['file'];
                $key = $path . '/' . $size['file'];
                $ftp->upload($key, $file_path);
            }
        }
        
        // 如果设置了不保留本地文件，则删除
        if (WPFTP_Config::get_option('no_local_file')) {
            if (isset($metadata['file'])) {
                @unlink($upload_dir['basedir'] . '/' . $metadata['file']);
            }
            if (isset($metadata['sizes'])) {
                foreach ($metadata['sizes'] as $size) {
                    @unlink($upload_dir['basedir'] . '/' . $path . '/' . $size['file']);
                }
            }
        }
    } catch (Exception $e) {
        WPFTP_Logger::getInstance()->error("Upload thumbnails failed: " . $e->getMessage());
    }
    return $metadata;
}

// 检查文件名是否存在
function wpftp_unique_filename($filename) {
    try {
        $ftp = WPFTP_API::getInstance();
        $upload_dir = wp_upload_dir();
        $key = $upload_dir['subdir'] . '/' . $filename;
        
        if ($ftp->hasExist($key)) {
            $info = pathinfo($filename);
            $ext = empty($info['extension']) ? '' : '.' . $info['extension'];
            $name = basename($filename, $ext);
            
            $number = 1;
            do {
                $new_filename = $name . '-' . $number . $ext;
                $key = $upload_dir['subdir'] . '/' . $new_filename;
                $number++;
            } while ($ftp->hasExist($key));
            
            return $new_filename;
        }
    } catch (Exception $e) {
        WPFTP_Logger::getInstance()->error("Check unique filename failed: " . $e->getMessage());
    }
    return $filename;
}

// 删除远程文件
function wpftp_delete_remote_attachment($post_id) {
    try {
        $ftp = WPFTP_API::getInstance();
        $meta = wp_get_attachment_metadata($post_id);
        
        // 删除原图
        if (isset($meta['file'])) {
            $ftp->delete($meta['file']);
        }
        
        // 删除缩略图
        if (isset($meta['sizes'])) {
            $path = dirname($meta['file']);
            foreach ($meta['sizes'] as $size) {
                $key = $path . '/' . $size['file'];
                $ftp->delete($key);
            }
        }
    } catch (Exception $e) {
        WPFTP_Logger::getInstance()->error("Delete remote attachment failed: " . $e->getMessage());
    }
}

// 加载设置页面
function wpftp_add_setting_page() {
    add_menu_page(
        'WPFTP设置',
        'WPFTP设置',
        'manage_options',
        'wpftp-settings',
        'wpftp_setting_page',
        'dashicons-upload'
    );
}

// 添加设置链接
function wpftp_plugin_action_links($links, $file) {
    if ($file == plugin_basename(__FILE__)) {
        $settings_link = '<a href="admin.php?page=wpftp-settings">设置</a>';
        array_unshift($links, $settings_link);
    }
    return $links;
}

// 加载设置页面文件
require_once WPFTP_PLUGIN_DIR . 'setting_page.php';