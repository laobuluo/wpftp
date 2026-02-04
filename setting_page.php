<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 *  插件设置页面
 */
function wpftp_setting_page()
{
    // 检查用户权限
    if (!current_user_can('manage_options')) {
        wp_die('Insufficient privileges!');
    }

    // 设置默认值
    $default_options = array(
        'no_local_file' => false,
        'ftp_server' => '',
        'ftp_user_name' => '',
        'ftp_user_pass' => '',
        'ftp_basedir' => '/',
    );

    // 获取选项并合并默认值
    $wpftp_options = wp_parse_args(get_option('wpftp_options', array()), $default_options);
    $success_message = '';
    $error_message = '';

    // 处理表单提交
    if (isset($_POST['submit']) && isset($_POST['_wpnonce'])) {
        if (wp_verify_nonce($_POST['_wpnonce'], 'wpftp_settings')) {
            // 更新设置
            $wpftp_options['no_local_file'] = isset($_POST['no_local_file']);
            $wpftp_options['ftp_server'] = sanitize_text_field(trim($_POST['ftp_server']));
            $wpftp_options['ftp_user_name'] = sanitize_text_field(trim($_POST['ftp_user_name']));
            
            // 只有当密码字段不为空时才更新密码
            if (!empty($_POST['ftp_user_pass'])) {
                $wpftp_options['ftp_user_pass'] = sanitize_text_field(trim($_POST['ftp_user_pass']));
            }
            
            $wpftp_options['ftp_basedir'] = sanitize_text_field(trim($_POST['ftp_basedir']));
            if (empty($wpftp_options['ftp_basedir'])) {
                $wpftp_options['ftp_basedir'] = '/';
            }

            // 更新选项
            update_option('wpftp_options', $wpftp_options);
            
            // 更新上传URL
            if (isset($_POST['upload_url_path'])) {
                update_option('upload_url_path', esc_url_raw(trim($_POST['upload_url_path'])));
            }

            $success_message = '设置已保存。';
        } else {
            $error_message = '安全验证失败，请重试。';
        }
    }

    // 处理FTP测试
    if (isset($_POST['test_connection']) && isset($_POST['_wpnonce'])) {
        if (wp_verify_nonce($_POST['_wpnonce'], 'wpftp_test_connection')) {
            try {
                $ftp = WPFTP_API::getInstance();
                $result = $ftp->testConnection();
                
                if ($result['success']) {
                    $success_message = 'FTP连接测试成功！';
                } else {
                    $error_message = 'FTP连接测试失败：' . $result['message'];
                }
            } catch (Exception $e) {
                $error_message = 'FTP连接测试失败：' . $e->getMessage();
            }
        }
    }

    // 显示成功消息
    if (!empty($success_message)) {
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($success_message) . '</p></div>';
    }

    // 显示错误消息
    if (!empty($error_message)) {
        echo '<div class="notice notice-error is-dismissible"><p>' . esc_html($error_message) . '</p></div>';
    }

    ?>
    <style>
    .form-table th {
        width: 200px;
    }
    .card {
        background: #fff;
        border: 1px solid #ccd0d4;
        padding: 15px;
        margin-top: 20px;
    }
    .card h2 {
        margin-top: 0;
    }
    .card ul {
        margin-left: 20px;
    }
    .password-field {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .toggle-password {
        padding: 0 8px;
        height: 30px;
    }
    .toggle-password .dashicons {
        margin-top: 3px;
    }
    </style>
    <div class="wrap">
        <h1>WPFTP设置</h1>
        <p>设置自定义FTP空间的信息。<a href="https://www.lezaiyun.com/799.html" target="_blank">插件介绍</a>（关注公众号：<span style="color: red;">老蒋朋友圈</span>）</p>
        <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=wpftp-settings')); ?>">
            <?php wp_nonce_field('wpftp_settings'); ?>
            <table class="form-table">
                <tr>
                    <th scope="row">FTP服务器地址</th>
                    <td>
                        <input type="text" name="ftp_server" value="<?php echo esc_attr(isset($wpftp_options['ftp_server']) ? $wpftp_options['ftp_server'] : ''); ?>" class="regular-text" required />
                        <p class="description">填写服务器/虚拟主机IP地址。示例：123.123.123.123</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">FTP用户名</th>
                    <td>
                        <input type="text" name="ftp_user_name" value="<?php echo esc_attr(isset($wpftp_options['ftp_user_name']) ? $wpftp_options['ftp_user_name'] : ''); ?>" class="regular-text" required />
                    </td>
                </tr>
                <tr>
                    <th scope="row">FTP密码</th>
                    <td>
                        <div class="password-field">
                            <input type="password" name="ftp_user_pass" value="<?php echo !empty($wpftp_options['ftp_user_pass']) ? str_repeat('*', 8) : ''; ?>" class="regular-text" />
                            <button type="button" class="button button-secondary toggle-password">
                                <span class="dashicons dashicons-visibility"></span>
                            </button>
                        </div>
                        <p class="description">如果不修改密码请留空</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">FTP空间绑定域名</th>
                    <td>
                        <input type="text" name="upload_url_path" value="<?php echo esc_url(get_option('upload_url_path')); ?>" class="regular-text" />
                        <p class="description">示例：http://ftp.lezaiyun.com</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">FTP存储目录</th>
                    <td>
                        <input type="text" name="ftp_basedir" value="<?php echo esc_attr(isset($wpftp_options['ftp_basedir']) ? $wpftp_options['ftp_basedir'] : '/'); ?>" class="regular-text" />
                        <p class="description">FTP存储子目录(非必填,默认为/)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">本地文件处理</th>
                    <td>
                        <label>
                            <input type="checkbox" name="no_local_file" value="1" <?php checked(isset($wpftp_options['no_local_file']) ? $wpftp_options['no_local_file'] : false); ?> />
                            上传后删除本地文件
                        </label>
                        <p class="description">如果不想在服务器中保留文件副本，请勾选此项</p>
                    </td>
                </tr>
            </table>
            
            <p class="submit">
                <input type="submit" name="submit" class="button button-primary" value="保存设置" />
            </p>
        </form>

        <h2>FTP连接测试</h2>
        <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=wpftp-settings')); ?>">
            <?php wp_nonce_field('wpftp_test_connection'); ?>
            <p>
                <input type="submit" name="test_connection" class="button" value="测试FTP连接" />
            </p>
        </form>
        <p><img width="150" height="150" src="<?php echo plugins_url('/images/wechat.png', __FILE__); ?>" alt="扫码关注公众号" /></p>
        <div class="card">
            <h2>使用说明</h2>
            <p>1. 如果您有多个网站需要使用WPFTP插件，需要给每一个网站独立不同的FTP空间。</p>
            <p>2. 使用WPFTP插件分离图片、附件文件，存储在FTP空间根目录，比如：2019、2018、2017这样的直接目录。</p>
            <p>3. 如果是已运行的网站需要使用WPFTP插件，插件激活之后，需要：</p>
            <ul>
                <li>- 将本地wp-content目录中的文件对应时间目录上传至FTP存储空间</li>
                <li>- 在数据库中替换静态文件路径</li>
            </ul>
            <p>4. 详细使用教程请访问：<a href="https://www.lezaiyun.com/799.html" target="_blank">插件主页</a></p>
        </div>
    </div>

    <script>
    jQuery(document).ready(function($) {
        $('.toggle-password').click(function() {
            var input = $(this).parent().find('input');
            var icon = $(this).find('.dashicons');
            
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('dashicons-visibility').addClass('dashicons-hidden');
            } else {
                input.attr('type', 'password');
                icon.removeClass('dashicons-hidden').addClass('dashicons-visibility');
            }
        });
    });
    </script>
    <?php
}
?>