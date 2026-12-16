<?php
// index.php - KodeWeb Lite aposentado: aviso apontando para a KodeWeb IDE
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/retired.php';
require_once __DIR__ . '/config.php';

$logged_in = !empty($_SESSION['logged_in']);
$ide_url = kwlite_ide_url();
$ide_dir = kwlite_ide_dir();
$connections = count(kwlite_connection_files());
$shared = is_dir(__DIR__ . '/shared') ? count(array_filter(glob(__DIR__ . '/shared/*') ?: [], 'is_file')) : 0;
$flash = $_SESSION['kwlite_flash'] ?? null;
$conn_text = $connections === 1 ? '1 conexão salva' : "$connections conexões salvas";
unset($_SESSION['kwlite_flash']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KodeWeb Lite foi aposentado</title>
    <link rel="icon" type="image/svg+xml" href="logo.svg">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#140523">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: #0b0114; color: #ece6f5; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            padding: 24px 16px; line-height: 1.55;
        }
        main { width: 100%; max-width: 520px; }
        .logo { width: 56px; height: 56px; display: block; margin-bottom: 18px; }
        h1 { font-size: 24px; margin: 0 0 10px; }
        p { margin: 0 0 14px; color: #c9bedb; }
        .card { background: #140523; border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; padding: 18px; margin-top: 18px; }
        .card h2 { font-size: 15px; margin: 0 0 8px; color: #fff; }
        .card p:last-child { margin-bottom: 0; }
        .btn {
            display: inline-block; border: 0; border-radius: 8px; padding: 11px 18px; font-size: 15px; font-weight: 600;
            background: #b026ff; color: #fff; text-decoration: none; cursor: pointer; font-family: inherit;
        }
        .btn.secondary { background: transparent; border: 1px solid rgba(255,255,255,0.2); color: #ece6f5; font-weight: 500; }
        .msg { border-radius: 8px; padding: 10px 14px; margin-top: 18px; font-size: 14px; }
        .msg.ok { background: rgba(0,230,118,0.12); color: #7df0b4; }
        .msg.err { background: rgba(255,82,82,0.12); color: #ff9a9a; }
        ul { margin: 0 0 12px; padding-left: 20px; color: #c9bedb; }
        code { background: rgba(255,255,255,0.08); padding: 1px 5px; border-radius: 4px; font-size: 0.92em; }
        a { color: #d38bff; }
        .foot { font-size: 13px; color: #8f82a6; margin-top: 22px; }
    </style>
</head>
<body>
<main>
    <img src="logo.svg" alt="" class="logo">
    <h1>O KodeWeb Lite foi aposentado</h1>
    <p>A KodeWeb IDE agora funciona no celular: barra inferior com Arquivos, Editor, Terminal, Git e Banco, e recebe arquivos e textos pelo Compartilhar do Android. Por isso o Lite não recebe mais atualizações e deixou de abrir arquivos, terminais e conexões.</p>

    <?php if ($ide_url): ?>
        <a class="btn" href="<?= htmlspecialchars($ide_url) ?>">Abrir a KodeWeb IDE</a>
    <?php else: ?>
        <a class="btn" href="https://github.com/laraantunes/kodeweb/releases/latest" target="_blank" rel="noopener">Baixar a KodeWeb IDE</a>
    <?php endif; ?>

    <?php if ($flash): ?>
        <div class="msg <?= $flash['ok'] ? 'ok' : 'err' ?>"><?= htmlspecialchars($flash['text']) ?></div>
    <?php endif; ?>

    <?php if ($connections > 0): ?>
    <div class="card">
        <h2>Suas conexões salvas</h2>
        <?php if (!$ide_dir): ?>
            <p>O Lite tem <?= $conn_text ?> (banco, FTP, SSH). Instale a IDE nesta mesma hospedagem, numa pasta <code>kodeweb</code> ao lado do Lite, e volte aqui para copiá-las sem precisar cadastrar de novo.</p>
        <?php elseif (!$logged_in): ?>
            <p>O Lite tem <?= $conn_text ?> (banco, FTP, SSH). Entre com a senha do Lite para copiá-las para a IDE.</p>
            <a class="btn secondary" href="login.php">Entrar para copiar</a>
        <?php else: ?>
            <p>O Lite tem <?= $conn_text ?> (banco, FTP, SSH). Copie para a IDE para não precisar cadastrar de novo. As que já existem na IDE não são substituídas.</p>
            <form method="post" action="migrate.php">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(kodeweb_csrf_token()) ?>">
                <button type="submit" class="btn secondary">Copiar conexões para a IDE</button>
            </form>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($shared > 0): ?>
    <div class="card">
        <h2>Arquivos recebidos pelo Compartilhar</h2>
        <p><?= $shared === 1 ? 'Há 1 arquivo' : "Há $shared arquivos" ?> na pasta <code>shared</code> dentro do Lite. Abra pela IDE ou pelo KodeWeb Explorer antes de apagar o Lite.</p>
    </div>
    <?php endif; ?>

    <div class="card">
        <h2>No celular</h2>
        <ul>
            <li>Abra a IDE no Chrome e use <strong>Instalar app</strong> para ter o ícone na tela inicial e o Compartilhar.</li>
            <li>Depois, desinstale o app do Lite.</li>
        </ul>
        <p>Com as conexões copiadas, é possível apagar a pasta do Lite do servidor.</p>
    </div>

    <p class="foot">KodeWeb Lite <?= htmlspecialchars($app_version) ?> · <a href="https://github.com/laraantunes/kodeweb" target="_blank" rel="noopener">KodeWeb IDE no GitHub</a><?= $logged_in ? ' · <a href="logout.php">Sair</a>' : '' ?></p>
</main>
<script>
    // Troca o service worker antigo (que guardava a interface) pelo novo, que só limpa o cache
    if ('serviceWorker' in navigator) navigator.serviceWorker.register('sw.js').catch(() => {});
</script>
</body>
</html>
