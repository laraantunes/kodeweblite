<?php
require_once __DIR__ . '/base.php';

try {
    switch ($action) {
        case 'update_kodeweb':
            // Buscar a última release no repositório laraantunes/kodeweblite
            $ch = curl_init('https://api.github.com/repos/laraantunes/kodeweblite/releases/latest');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERAGENT, 'KodeWebLite-Updater');
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $apiResponse = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if (!$apiResponse || $httpCode !== 200) {
                throw new Exception("Falha ao buscar a última versão no GitHub. HTTP: $httpCode");
            }
            
            $releaseData = json_decode($apiResponse, true);
            $assets = $releaseData['assets'] ?? [];
            
            $zipUrl = '';
            foreach ($assets as $asset) {
                if (strpos($asset['name'], 'kodeweb') !== false && strpos($asset['name'], '.zip') !== false) {
                    $zipUrl = $asset['browser_download_url'];
                    break;
                }
            }
            
            if (empty($zipUrl)) {
                // GitHub's zipball has an extra top folder and can't be extracted over the app
                throw new Exception("Esta versão não tem o .zip do app anexado; nada foi alterado.");
            }
            
            $tempZip = $rootDir . '/data/kodeweblite-release-temp.zip';
            
            // Usando cURL para baixar o ZIP
            $ch = curl_init($zipUrl);
            $fp = fopen($tempZip, 'w+');
            curl_setopt($ch, CURLOPT_FILE, $fp);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_USERAGENT, 'KodeWebLite-Updater');
            curl_setopt($ch, CURLOPT_TIMEOUT, 60); // 60 segundos max para baixar
            curl_exec($ch);
            $curlError = curl_error($ch);
            curl_close($ch);
            fclose($fp);
            
            if ($curlError || filesize($tempZip) < 1024) {
                if (file_exists($tempZip)) unlink($tempZip);
                throw new Exception("Falha ao baixar o arquivo da versão. Erro: $curlError");
            }
            
            $zip = new ZipArchive;
            if ($zip->open($tempZip) !== TRUE) {
                if (file_exists($tempZip)) unlink($tempZip);
                throw new Exception("Falha ao abrir o arquivo .zip da atualização.");
            }

            // The release zip must have the app at its root; never touch local data, keys or connections.
            $names = [];
            $hasConfig = false;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if ($name === 'config.php') $hasConfig = true;
                if (strpos($name, '..') !== false || $name[0] === '/' || strpos($name, ':') !== false
                    || preg_match('#^(data|connections|shared)/#', $name) || in_array($name, ['.env', '.key'], true)) {
                    continue;
                }
                $names[] = $name;
            }
            if (!$hasConfig) {
                $zip->close();
                unlink($tempZip);
                throw new Exception("O .zip da versão não tem o formato esperado; nada foi alterado.");
            }

            // Backup of the current app files, so a bad release can be undone by hand.
            $backupFile = $rootDir . '/data/backup-' . preg_replace('/[^A-Za-z0-9._-]/', '', $app_version ?? 'old') . '-' . date('Ymd-His') . '.zip';
            $backup = new ZipArchive;
            if ($backup->open($backupFile, ZipArchive::CREATE) === TRUE) {
                $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($rootDir, FilesystemIterator::SKIP_DOTS));
                foreach ($it as $f) {
                    $rel = str_replace('\\', '/', substr($f->getPathname(), strlen($rootDir) + 1));
                    if (preg_match('#^(data|connections|shared|vendor|\.git)/#', $rel) || in_array($rel, ['.env', '.key'], true)) continue;
                    $backup->addFile($f->getPathname(), $rel);
                }
                $backup->close();
            }

            $ok = $zip->extractTo($rootDir, $names);
            $zip->close();
            unlink($tempZip);
            if (!$ok) {
                throw new Exception("Falha ao extrair a atualização. Há um backup em data/.");
            }
            echo json_encode(['success' => true, 'message' => 'Aplicação atualizada para a ' . $releaseData['tag_name']]);
            break;

        default:
            throw new Exception("Ação não reconhecida.");
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
