# GitHub 代码同步到宝塔面板 - 完整指南

## 文件说明

| 文件 | 用途 |
|------|------|
| [sync-config.php](file:///workspace/sync-config.php) | 配置文件（Git仓库、部署路径等） |
| [webhook.php](file:///workspace/webhook.php) | GitHub Webhook 自动同步脚本 |
| [manual-sync.php](file:///workspace/manual-sync.php) | 手动同步脚本 |

## 快速开始

### 步骤1：修改配置

编辑 [sync-config.php](file:///workspace/sync-config.php)：

```php
'git_repo' => 'https://github.com/qmkjcm/qccm.git',  // 你的Git仓库地址
'git_branch' => 'main',                               // 要同步的分支
'deploy_path' => '/www/wwwroot/qccm',                 // 宝塔面板的网站目录
'webhook_secret' => 'your_webhook_secret_here',       // 自定义Webhook密钥
```

### 步骤2：上传文件到宝塔

将这三个文件上传到宝塔面板的网站目录，例如：

```
/www/wwwroot/qccm/
├── sync-config.php
├── webhook.php
└── manual-sync.php
```

### 步骤3：首次手动同步

在宝塔终端中运行：

```bash
cd /www/wwwroot/qccm
php manual-sync.php
```

## 配置 GitHub Webhook 自动同步

1. 进入 GitHub 仓库 → Settings → Webhooks → Add webhook
2. **Payload URL**：`https://你的域名/webhook.php`
3. **Content type**：`application/json`
4. **Secret**：填入与 [sync-config.php](file:///workspace/sync-config.php#L6) 中相同的 `webhook_secret`
5. **Which events would you like to trigger this webhook?** 选择 `Just the push event`
6. 点击 **Add webhook**

## 功能特性

- ✅ **自动备份**：同步前自动备份到 `backups/` 目录
- ✅ **安全签名验证**：防止伪造请求
- ✅ **日志记录**：所有操作记录在 `sync.log`
- ✅ **双向支持**：支持手动和Webhook自动同步
- ✅ **备份清理**：自动保留最近5个备份

## 宝塔面板设置注意事项

1. 确保你的PHP版本 ≥ 7.0
2. 需要启用 ZipArchive 扩展（用于备份）
3. 确保网站目录有写入权限
4. 建议在宝塔面板 → 安全 中设置目录权限为 755
