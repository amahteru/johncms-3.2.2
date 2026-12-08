# JohnCMS 3.2.2（PHP 8 中文版）

[JohnCMS](https://github.com/johncms/johncms) 3.2.2（2010 年发布）的非官方修改版，原版是一套面向手机浏览器的 WAP 建站系统。本仓库在原版基础上做了以下改动：

- 适配 PHP 8：数据库访问改用 PDO 预处理语句，字符集改为 `utf8mb4`
- 界面、演示数据全部翻译为中文
- 修复原版遗留的安全问题与 bug，例如改用 `password_hash` 存储密码、为操作链接加 CSRF 令牌

包含论坛、留言板、聊天室、文库、相册、下载区、站内私信等模块。

## 系统要求
- PHP 8.0 及以上，需启用扩展：`pdo_mysql`、`gd`、`zlib`、`zip`、`iconv`、`mbstring`
- MySQL 8（需支持 `utf8mb4`）
- Apache 2.4 及以上，并允许使用 `.htaccess`

## 安装
1. 上传全部文件，并让 Web 服务器用户对以下目录有写权限：
   `cache/` `incfiles/` `files/avatar/` `files/photo/` `pratt/`
   `forum/files/` `forum/temtemp/` `gallery/foto/` `gallery/temp/`
   `library/files/` `library/temp/` `library/java/textfile.txt` `library/java/META-INF/MANIFEST.MF`
   `download/files/` `download/screen/` `download/upl/` `download/arctemp/` `download/graftemp/` `download/mp3temp/`
2. 在浏览器访问 `http://你的域名/install`，按向导完成安装。
3. 安装完成后删除 `install/` 目录，并把 `incfiles/` 改回只读。

## 部署注意
- 上传目录只靠 `.htaccess` 里的 `php_flag engine 0` 禁止执行 PHP，而这一项只在 Apache + mod_php 下生效。使用 PHP-FPM 或 nginx 时，请在服务器配置中禁止上述可写目录执行 PHP。
- 访客 IP 只取 `REMOTE_ADDR`。部署在反向代理或 CDN 之后时，请用 nginx `real_ip` 或 Apache `mod_remoteip` 还原真实 IP，否则所有访客会共用同一个 IP，全站一起触发防刷限制。

## 许可
见 [LICENSE.txt](LICENSE.txt)（原版许可）。
