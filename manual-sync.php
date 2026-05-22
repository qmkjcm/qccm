<?php
$config = require __DIR__ . '/sync-config.php';

echo "==================================\n";
echo "   GitHub 代码同步脚本\n";
echo "==================================\n\n";

echo "配置信息:\n";
echo "  - Git仓库: {$config['git_repo']}\n";
echo "  - 分支: {$config['git_branch']}\n";
echo "  - 部署路径: {$config['deploy_path']}\n\n";

function writeLog($message, $type = 'INFO') {
    global $config;
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[{$timestamp}] [{$type}] {$message}\n";
    file_put_contents($config['log_file'], $logEntry, FILE_APPEND | LOCK_EX);
    echo "[{$type}] {$message}\n";
}

function backup() {
    global $config;
    if (!$config['backup_before_sync']) {
        return true;
    }
    
    if (!is_dir($config['backup_path'])) {
        mkdir($config['backup_path'], 0755, true);
    }
    
    $backupName = 'backup_' . date('YmdHis') . '.zip';
    $backupFile = $config['backup_path'] . '/' . $backupName;
    
    echo "\n正在创建备份...\n";
    
    $zip = new ZipArchive();
    if ($zip->open($backupFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($config['deploy_path']),
            RecursiveIteratorIterator::LEAVES_ONLY
        );
        
        $count = 0;
        foreach ($files as $name => $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($config['deploy_path']) + 1);
                $zip->addFile($filePath, $relativePath);
                $count++;
            }
        }
        
        $zip->close();
        
        $backups = glob($config['backup_path'] . '/backup_*.zip');
        if (count($backups) > $config['max_backup_retention']) {
            usort($backups, function($a, $b) {
                return filemtime($a) - filemtime($b);
            });
            for ($i = 0; $i < count($backups) - $config['max_backup_retention']; $i++) {
                unlink($backups[$i]);
            }
        }
        
        writeLog('Backup created: ' . $backupName);
        echo "✓ 备份完成: {$backupName} ({$count} 个文件)\n";
        return true;
    }
    
    writeLog('Failed to create backup', 'ERROR');
    echo "✗ 备份创建失败\n";
    return false;
}

function sync() {
    global $config;
    writeLog('Starting sync process...');
    
    $codePath = $config['deploy_path'];
    
    echo "\n正在同步代码...\n";
    
    if (!is_dir($codePath)) {
        mkdir($codePath, 0755, true);
    }
    
    chdir($codePath);
    
    if (!is_dir('.git')) {
        echo "检查现有文件...\n";
        $existingFiles = glob('.git*') + glob('*');
        $existingFiles = array_filter($existingFiles, fn($f) => !in_array($f, ['.', '..']));
        
        if (!empty($existingFiles) && $codePath !== __DIR__) {
            echo "备份现有文件到临时目录...\n";
            $tempPath = sys_get_temp_dir() . '/qccm_backup_' . time();
            mkdir($tempPath);
            foreach ($existingFiles as $file) {
                if (is_dir($file) && $file !== '.' && $file !== '..') {
                    rename($file, $tempPath . '/' . $file);
                } elseif (is_file($file)) {
                    rename($file, $tempPath . '/' . $file);
                }
            }
            echo "克隆仓库...\n";
            $output = shell_exec("git clone --branch {$config['git_branch']} {$config['git_repo']} . 2>&1");
            echo "恢复同步脚本...\n";
            foreach (glob($tempPath . '/*') as $file) {
                $basename = basename($file);
                if (!file_exists($basename)) {
                    rename($file, $basename);
                }
            }
            rmdir($tempPath);
        } else {
            echo "首次克隆仓库...\n";
            $output = shell_exec("git clone --branch {$config['git_branch']} {$config['git_repo']} . 2>&1");
        }
    } else {
        echo "拉取最新代码...\n";
        $output = shell_exec("git reset --hard HEAD && git clean -fd && git pull origin {$config['git_branch']} 2>&1");
    }
    
    echo "\nGit 输出:\n{$output}\n";
    writeLog('Git output: ' . trim($output));
    return $output;
}

try {
    backup();
    sync();
    echo "\n==================================\n";
    echo "   ✓ 同步完成！\n";
    echo "==================================\n";
    writeLog('Sync completed successfully');
} catch (Exception $e) {
    echo "\n✗ 错误: " . $e->getMessage() . "\n";
    writeLog('Error: ' . $e->getMessage(), 'ERROR');
    exit(1);
}
