<?php
$config = require __DIR__ . '/sync-config.php';

function writeLog($message, $type = 'INFO') {
    global $config;
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[{$timestamp}] [{$type}] {$message}\n";
    file_put_contents($config['log_file'], $logEntry, FILE_APPEND | LOCK_EX);
}

function verifySignature() {
    global $config;
    $payload = file_get_contents('php://input');
    $signatureHeader = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';
    
    if (empty($signatureHeader)) {
        return false;
    }
    
    [$algorithm, $signature] = explode('=', $signatureHeader, 2) + [null, null];
    if ($algorithm !== 'sha256') {
        return false;
    }
    
    $expectedSignature = hash_hmac('sha256', $payload, $config['webhook_secret']);
    return hash_equals($expectedSignature, $signature);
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
    
    $zip = new ZipArchive();
    if ($zip->open($backupFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($config['deploy_path']),
            RecursiveIteratorIterator::LEAVES_ONLY
        );
        
        foreach ($files as $name => $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($config['deploy_path']) + 1);
                $zip->addFile($filePath, $relativePath);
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
        return true;
    }
    
    writeLog('Failed to create backup', 'ERROR');
    return false;
}

function sync() {
    global $config;
    writeLog('Starting sync process...');
    
    $codePath = $config['deploy_path'];
    
    if (!is_dir($codePath)) {
        mkdir($codePath, 0755, true);
    }
    
    chdir($codePath);
    
    if (!is_dir('.git')) {
        writeLog('Checking existing files...');
        $existingFiles = glob('.git*') + glob('*');
        $existingFiles = array_filter($existingFiles, fn($f) => !in_array($f, ['.', '..']));
        
        if (!empty($existingFiles) && $codePath !== __DIR__) {
            writeLog('Moving existing files to temp directory...');
            $tempPath = sys_get_temp_dir() . '/qccm_backup_' . time();
            mkdir($tempPath);
            foreach ($existingFiles as $file) {
                if (is_dir($file) && $file !== '.' && $file !== '..') {
                    rename($file, $tempPath . '/' . $file);
                } elseif (is_file($file)) {
                    rename($file, $tempPath . '/' . $file);
                }
            }
            writeLog('Cloning repository...');
            $output = shell_exec("git clone --branch {$config['git_branch']} {$config['git_repo']} . 2>&1");
            writeLog('Restoring sync scripts from temp directory...');
            foreach (glob($tempPath . '/*') as $file) {
                $basename = basename($file);
                if (!file_exists($basename)) {
                    rename($file, $basename);
                }
            }
            rmdir($tempPath);
        } else {
            writeLog('Initializing Git repository...');
            $output = shell_exec("git clone --branch {$config['git_branch']} {$config['git_repo']} . 2>&1");
        }
    } else {
        writeLog('Pulling latest changes...');
        $output = shell_exec("git reset --hard HEAD && git clean -fd && git pull origin {$config['git_branch']} 2>&1");
    }
    
    writeLog('Git output: ' . trim($output));
    return $output;
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

if (!verifySignature()) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Invalid signature']);
    writeLog('Invalid signature attempt', 'ERROR');
    exit;
}

try {
    backup();
    $output = sync();
    echo json_encode(['status' => 'success', 'message' => 'Sync completed', 'output' => $output]);
    writeLog('Sync completed successfully');
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    writeLog('Error: ' . $e->getMessage(), 'ERROR');
}
