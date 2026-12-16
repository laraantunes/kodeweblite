<?php
// api/base.php - O KodeWeb Lite foi aposentado: nenhuma API responde mais.
// Este arquivo continua no pacote porque instalações antigas ainda têm os outros
// arquivos de api/ (que o atualizador não apaga) e todos eles carregam este aqui.
http_response_code(410);
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'success' => false,
    'error' => 'O KodeWeb Lite foi aposentado. Use a KodeWeb IDE, que agora funciona no celular.',
    'message' => 'O KodeWeb Lite foi aposentado. Use a KodeWeb IDE, que agora funciona no celular.',
]);
exit;
