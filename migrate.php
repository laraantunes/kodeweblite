<?php
// migrate.php - Copia as conexões salvas do Lite (banco, FTP, SSH) para a KodeWeb IDE instalada ao lado.
// Cada app cifra com a própria chave (.key): aqui decifra com a do Lite e cifra de novo com a da IDE.
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/retired.php';
require_once __DIR__ . '/encryption.php';

function kwlite_back($ok, $text) {
    $_SESSION['kwlite_flash'] = ['ok' => $ok, 'text' => $text];
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}
if (!kodeweb_csrf_valid()) kwlite_back(false, 'Sessão expirada. Recarregue a página e tente de novo.');

$ide = kwlite_ide_dir();
if (!$ide) kwlite_back(false, 'A KodeWeb IDE não foi encontrada ao lado do Lite (pasta kodeweb).');
$ideKey = @file_get_contents($ide . '/.key');
if ($ideKey === false || strlen($ideKey) < 32) {
    kwlite_back(false, 'Abra e configure a KodeWeb IDE uma vez antes de copiar as conexões.');
}
$ideConnections = $ide . '/connections';
if (!is_dir($ideConnections) && !@mkdir($ideConnections, 0755, true)) {
    kwlite_back(false, 'Não foi possível criar a pasta de conexões da IDE.');
}

$copied = 0; $skipped = 0; $failed = 0;
foreach (kwlite_connection_files() as $file) {
    $id = basename($file, '.enc');
    $data = json_decode((string)KodeWebEncryption::decrypt((string)file_get_contents($file)), true);
    if (!preg_match('/^[A-Za-z0-9_]{1,64}$/', $id) || !is_array($data)) { $failed++; continue; }
    $target = $ideConnections . '/' . $id . '.enc';
    if (file_exists($target)) { $skipped++; continue; }
    // Mesmo formato do encryption.php da IDE: base64(IV + texto cifrado em AES-256-CBC)
    $iv = random_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $enc = openssl_encrypt(json_encode($data), 'aes-256-cbc', $ideKey, 0, $iv);
    if ($enc === false || @file_put_contents($target, base64_encode($iv . $enc)) === false) { $failed++; continue; }
    $copied++;
}

$parts = [];
$parts[] = $copied === 0 ? 'Nenhuma conexão nova copiada.' : ($copied === 1 ? '1 conexão copiada para a IDE.' : "$copied conexões copiadas para a IDE.");
if ($skipped) $parts[] = $skipped === 1 ? '1 já estava na IDE e não foi alterada.' : "$skipped já estavam na IDE e não foram alteradas.";
if ($failed) $parts[] = $failed === 1 ? '1 não pôde ser lida.' : "$failed não puderam ser lidas.";
kwlite_back($failed === 0, implode(' ', $parts));
