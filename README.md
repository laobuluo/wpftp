# WPFTP - WordPress FTP文件存储插件

这是一个WordPress插件，可以将上传的媒体文件自动同步到FTP服务器，实现网站数据与静态资源分离，提高网站加载速度。

## 插件团队和技术支持

[老蒋](https://www.laojiang.me/)（老蒋和他的伙伴们），本着资源共享原则，在运营网站过程中用到的或者是有需要用到的主题、插件资源，有选择的免费分享给广大的网友站长，希望能够帮助到你建站过程中提高效率。

感谢团队成员，以及网友提出的优化工具的建议，才有后续产品的不断迭代适合且满足用户需要。不能确保100%的符合兼容网站，我们也仅能做到在工作之余不断的接近和满足你的需要。

| 类目             | 信息                                                         |
| ---------------- | ------------------------------------------------------------ |
| 插件更新地址     | https://www.laojiang.me/5997.html                            |
| 团队成员         | [老蒋](https://www.laojiang.me/)、老赵、CNJOEL、木村         |
| 支持网站         | [乐在云](https://www.lezaiyun.com/)、主机评价网              |
| 建站资源推荐     | [便宜VPS推荐](https://www.zhujipingjia.com/pianyivps.html)、[美国VPS推荐](https://www.zhujipingjia.com/uscn2gia.html)、[外贸建站主机](https://www.zhujipingjia.com/wordpress-hosting.html)、[SSL证书推荐](https://www.zhujipingjia.com/two-ssls.html)、[WordPress主机推荐](https://www.zhujipingjia.com/wpblog-host.html) |
| 提交WP官网（是） | https://cn.wordpress.org/plugins/wpftp/                      |

## 主要特性

- 支持FTP和FTPS（FTP over SSL/TLS）连接
- 自动同步上传的媒体文件到FTP服务器
- 支持WordPress的图片缩略图功能
- 可选择是否在本地保留文件副本
- 文件上传失败自动重试机制
- 完整的日志记录系统
- 文件类型和大小限制
- 友好的设置界面

## 系统要求

- WordPress 4.5 或更高版本
- PHP 7.0 或更高版本
- FTP或FTPS服务器

## 安装方法

1. 下载插件压缩包
2. 在WordPress后台导航到"插件" > "安装插件"
3. 点击"上传插件"按钮
4. 选择下载的压缩包并安装
5. 安装完成后启用插件

## 配置说明

1. 在WordPress后台导航到"WPFTP设置"
2. 填写以下必要信息：
   - FTP服务器地址
   - FTP端口（默认21）
   - FTP用户名和密码
   - FTP根目录路径
   - 文件访问URL

## 高级设置

- **安全设置**
  - 使用FTPS加密连接
  - 使用被动模式传输

- **文件处理**
  - 上传后删除本地文件
  - 设置最大文件大小限制

- **重试机制**
  - 启用自动重试
  - 设置最大重试次数
  - 设置重试延迟时间

- **日志系统**
  - 启用日志记录
  - 查看操作日志
  - 清除日志记录

## 常见问题

1. **如何测试FTP连接？**
   在设置页面点击"测试FTP连接"按钮。

2. **如何查看操作日志？**
   在设置页面底部可以查看最近的操作日志。

3. **上传失败怎么办？**
   - 检查FTP连接设置
   - 确认目录权限
   - 查看错误日志

4. **如何完全卸载？**
   禁用并删除插件即可，插件会自动清理相关设置。

![](wechat.png)

