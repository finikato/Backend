<?php
function getSystemInfo() {
    return [
        'whoami' => shell_exec('whoami 2>&1'),
        'id' => shell_exec('id 2>&1'),
        'hostname' => shell_exec('hostname 2>&1'),
        'php_version' => phpversion(),
        'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
        'server_name' => $_SERVER['SERVER_NAME'] ?? 'Unknown',
        'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown'
    ];
}

function getFileList($path = '/var/www/html') {
    return shell_exec("ls -la $path 2>&1");
}

function getProcessList() {
    return shell_exec('ps aux 2>&1');
}

function getMemoryInfo() {
    return shell_exec('free -h 2>&1');
}

function getDiskInfo() {
    return shell_exec('df -h 2>&1');
}
?>