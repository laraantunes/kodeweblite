<?php
// retired.php - O KodeWeb Lite foi aposentado: a KodeWeb IDE agora funciona no celular.
// Helpers do aviso (index.php) e da cópia das conexões para a IDE (migrate.php).

/** Pasta da KodeWeb IDE instalada ao lado do Lite (…/kodeweb), ou null. */
function kwlite_ide_dir() {
    $dir = dirname(__DIR__) . '/kodeweb';
    return is_file($dir . '/index.php') && is_file($dir . '/encryption.php') ? $dir : null;
}

/** Endereço da IDE: IDE_URL no .env, ou a pasta ao lado; senão a página de download. */
function kwlite_ide_url() {
    $envFile = __DIR__ . '/.env';
    $env = is_file($envFile) ? (@parse_ini_file($envFile) ?: []) : [];
    $url = trim((string)($env['IDE_URL'] ?? ''));
    if ($url !== '' && preg_match('#^(https?://|\.\./|/)#i', $url)) return $url;
    return kwlite_ide_dir() ? '../kodeweb/' : null;
}

/** Conexões salvas no Lite (banco, FTP, SSH). */
function kwlite_connection_files() {
    return glob(__DIR__ . '/connections/*.enc') ?: [];
}
