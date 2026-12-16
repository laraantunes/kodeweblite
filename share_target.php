<?php
// share_target.php - Handles Web Share Target API uploads directly
define('KW_SHARE_TARGET', true);
require_once __DIR__ . '/api/base.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sharedCount = 0;
    
    // Save to a "shared" folder inside kodeweb-lite
    $sharedDir = __DIR__ . DIRECTORY_SEPARATOR . 'shared';
    
    if (!is_dir($sharedDir)) {
        mkdir($sharedDir, 0755, true);
    }
    // Never served by the web server (also blocked in the root .htaccess)
    @file_put_contents($sharedDir . '/.htaccess', "Require all denied\nDeny from all\n");

    // Clean name and never overwrite an earlier shared file
    $shared_target = function ($name) use ($sharedDir) {
        $name = trim(preg_replace('/[\x00-\x1F<>:"|?*\/\\\\]/u', '_', basename(str_replace('\\', '/', $name))), ' .');
        if ($name === '' || $name[0] === '.') $name = 'shared_' . $name;
        $target = $sharedDir . DIRECTORY_SEPARATOR . $name;
        for ($n = 2; file_exists($target); $n++) {
            $dot = strrpos($name, '.');
            $target = $sharedDir . DIRECTORY_SEPARATOR . ($dot > 0 ? substr($name, 0, $dot) . " ($n)" . substr($name, $dot) : "$name ($n)");
        }
        return $target;
    };
    
    $fileNames = [];
    
    if (isset($_FILES['shared_file'])) {
        $files = $_FILES['shared_file'];
        if (is_array($files['name'])) {
            for ($i = 0; $i < count($files['name']); $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK) {
                    $name = basename($files['name'][$i]);
                    if (empty($name)) $name = 'shared_file_' . time() . '_' . $i;
                    $target = $shared_target($name);
                    if (move_uploaded_file($files['tmp_name'][$i], $target)) {
                        $fileNames[] = basename($target);
                        $sharedCount++;
                    }
                }
            }
        } else {
            if ($files['error'] === UPLOAD_ERR_OK) {
                $name = basename($files['name']);
                if (empty($name)) $name = 'shared_file_' . time();
                $target = $shared_target($name);
                if (move_uploaded_file($files['tmp_name'], $target)) {
                    $fileNames[] = basename($target);
                    $sharedCount++;
                }
            }
        }
    }
    
    $appDirRelPath = get_relative_path(__DIR__);
    $sharedRelPath = $appDirRelPath ? $appDirRelPath . '/shared' : 'shared';
    $sharedRelPath = str_replace('\\', '/', $sharedRelPath);
    
    $filesQuery = urlencode(implode(',', $fileNames));
    header("Location: index.php?server_shared_files=" . $sharedCount . "&shared_names=" . $filesQuery . "&shared_path=" . urlencode($sharedRelPath));
    exit;
}

header("Location: index.php?share_error=invalid_method");
exit;
