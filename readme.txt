=== WPFTP ===

Contributors: laobuluo
Donate link: https://www.lezaiyun.com/donate/
Tags:WordPress对象存储,WordPress加速,WordPress FTP空间, FTP空间存储,自建云存储
Requires at least: 4.5.0
Tested up to: 6.8.1
Stable tag: 5.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

== Description ==

WordPress FTP（简称:WPFTP），基于自建FTP空间存储与WordPress实现静态资源到FTP存储中。提高网站项目的访问速度，以及静态资源的安全存储功能。

<strong>主要功能：</strong>

* 1、下载和激活【WPFTP】插件后，配置FTP空间账户信息。
* 2、可以选择只存储到FTP空间、也可以本地网站也同时备份。
* 3、对于FTP空间，我们可以服务器配置WEB空间，也可以使用虚拟主机空间。
* 插件更多详细介绍和安装：[https://www.lezaiyun.com/799.html](https://www.lezaiyun.com/799.html)

## 网站支持

* [主机评价网](https://www.zhujipingjia.com/ "主机评价网")

* [乐在云工作室](https://www.lezaiyun.com/ "乐在云工作室")

* 欢迎加入插件和站长微信公众号：老蒋朋友圈（公众号）

== Installation ==

* 1、把WPFTP文件夹上传到/wp-content/plugins/目录下<br />
* 2、在后台插件列表中激活WPFTP<br />
* 3、在左侧【WPFTP设置】菜单中输入FTP存储空间账户信息。<br />

== Frequently Asked Questions ==

* 1.当发现插件出错时，开启调试获取错误信息。
* 2.我们可以选择备份对象存储或者本地同时备份。
* 3.如果已有网站使用WPFTP，插件调试没有问题之后，需要将原有本地静态资源上传到自建FTP空间中，然后修改数据库原有固定静态文件链接路径。、
* 4.如果不熟悉使用这类插件的用户，一定要先备份，确保错误设置导致网站故障。

== Screenshots ==

1. screenshot-1.png

== Changelog ==

= 5.1 =
* 检测兼容WP6.8.1版本
* 完善部分文档

= 5.0 =
* 移除Layui框架，采用原生态的WordPress后端框架
* 重构流程兼容虚拟主机和云服务器自建FTP空间
* 改进表单处理逻辑，降低延迟问题
* 修复nonce验证问题
* 完善文件上传失败自动重试机制

= 4.5 =
* 兼容WordPress6.7.2测试

= 4.3 =
* 兼容WordPress6.2测试

= 4.1 =
* 兼容WordPress5.9.3测试

= 3.1 =
* 修改兼容最新WP5.7.2版本

= 2.3 =
* 1. 修改兼容最新WP5.7版本

= 2.2 =
* 1. 微调兼容
* 2. 修改兼容最新WP5.6版本

= 2.1 =
* 1. 重构插件前端
* 2. 修改兼容最新WP版本

= 1.1 =
* 1. 解决钩子重复提交的问题
* 2. 被动上传改成主动上传模式

= 1.0 =
* 1. 在完成WPCOS、WPOSS等传统云存储插件之后，有网友呼吁开发利用FTP空间的自建存储-WPFTP。

== Upgrade Notice ==
* 