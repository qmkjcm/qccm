<?php
return [
    'git_repo' => 'https://github.com/qmkjcm/qccm.git',
    'git_branch' => 'main',
    'deploy_path' => '/www/wwwroot/qccm',
    'webhook_secret' => 'your_webhook_secret_here',
    'log_file' => __DIR__ . '/sync.log',
    'backup_before_sync' => true,
    'backup_path' => __DIR__ . '/backups',
    'max_backup_retention' => 5
];
