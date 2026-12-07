# [JohnCMS](http://johncms.com)

JohnCMS 是一套面向手机浏览器设计的网站内容管理系统。  
遵循 XHTML Mobile Profile 规范，生成的页面体积小巧。

## 主要功能
- 较高的安全性
- 基于 MySQL，运行速度快
- 完善的管理员与版主权限分级体系
- 论坛：支持置顶/关闭主题、导出主题为 `.txt` 文件、主题附件上传等
- 留言板
- 管理员俱乐部
- 聊天室：支持问答房间与私密房间
- 文库：支持无限级分类，访客可投稿并经版主审核发布，支持自动打包 Java 电子书
- 相册：支持用户创建个人相册
- 下载区：支持无限级分类、下载计数、评分与评论
- 站内私信：支持发送附件
- 便捷的表情系统
- 主题风格切换
- 以及更多功能……

## 系统要求
- PHP 8.0 及以上（已在 PHP 8.6 验证），需启用扩展：`pdo_mysql`、`gd`、`zlib`、`zip`、`iconv`、`mbstring`
- 支持 `utf8mb4` 的 MySQL（已在 MySQL 9.7 验证）
- 支持 `.htaccess`

## 安装步骤
1. 解压程序压缩包
2. 将解压后的全部文件上传至主机
3. 将以下目录权限设为 `777`：  
   `/incfiles`  
   `/gallery/foto`  
   `/gallery/temp`  
   `/library/files/`  
   `/library/java/`  
   `/library/java/META-INF/`  
   `/library/temp/`  
   `/pratt/`  
   `/forum/files/`  
   `/forum/temtemp/`  
   `/download/arctemp/`  
   `/download/files/`  
   `/download/graftemp/`  
   `/download/screen/`  
   `/download/mp3temp/`  
   `/download/upl/`  
4. 将以下文件权限设为 `666`：  
   `/flood.dat`
5. 在浏览器访问 `http://你的域名/install` 启动安装向导
6. 系统会先进行环境检测。  
   如果有标红项，可能无法正常运行，通常是因为主机的 PHP 配置不当或限制过严（例如部分主机不支持 `.htaccess`）。  
   检查通过后，点击“继续”
7. 填写 MySQL 数据库连接参数  
   注意：数据库服务器地址在部分主机上为 `localhost`，在另一些主机上则需填写完整地址（例如 `mysql.myhost.com`）。  
   填写完成后点击“继续”
8. 填写系统管理员信息，然后点击“继续”
9. 若信息填写无误，程序将自动初始化 MySQL 数据库，完成后即安装成功。

## 已有站点升级至 utf8mb4
全新安装的数据表默认使用 `utf8mb4` 编码。已有站点仍可照常运行，但表情符号（Emoji）等 4 字节字符会被保存为 `?`。如需修复，请先备份数据库，然后一次性执行以下 SQL（将 `数据库名` 替换为你的实际数据库名）：

```sql
ALTER DATABASE `数据库名` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `chat` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `cms_ads` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `cms_ban_ip` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `cms_ban_users` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `cms_counters` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `cms_forum_files` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `cms_forum_rdm` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `cms_guests` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `cms_settings` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `download` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `forum` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `forum_vote` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `forum_vote_us` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `gallery` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `guest` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `karma_users` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `lib` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `news` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `privat` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `users` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE `vik` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

## 已有站点升级密码存储方式
密码现已改用 `password_hash()` 存储。旧密码哈希仍可正常登录，并在用户下次通过登录表单登录时自动升级为新哈希。由于新哈希需要最多 255 个字符的字段长度，请在上传新版文件**之前**先执行：

```sql
ALTER TABLE `users` MODIFY `password` varchar(255) NOT NULL DEFAULT '';
```
