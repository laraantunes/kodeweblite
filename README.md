# KodeWeb Lite (aposentado)

> **O KodeWeb Lite foi aposentado.** A [KodeWeb IDE](https://github.com/laraantunes/kodeweb) agora funciona no celular, com barra inferior (Arquivos, Editor, Terminal, Git e Banco) e o Compartilhar do Android. O Lite não recebe mais atualizações.

O KodeWeb Lite foi a versão da KodeWeb IDE feita para o celular. Com a IDE responsiva, manter dois códigos com as mesmas funções deixou de fazer sentido, então esta última versão do Lite só mostra um aviso apontando para a IDE.

## O que mudou nesta última versão

- A página inicial virou um aviso com o link para a IDE.
- Nenhuma API do Lite responde mais (arquivos, terminal, banco, FTP, SSH): todas devolvem `410`.
- O Compartilhar do Android e o instalador levam ao aviso.
- O service worker apaga o cache da interface antiga, então o app instalado no celular também mostra o aviso.

## Como migrar para a IDE

1. Instale a [KodeWeb IDE](https://github.com/laraantunes/kodeweb/releases/latest) na mesma hospedagem, numa pasta `kodeweb` ao lado da pasta do Lite, e configure o login dela.
2. Abra o Lite, entre com a senha dele e clique em **Copiar conexões para a IDE**. As conexões de banco, FTP e SSH são copiadas e cifradas de novo com a chave da IDE. As que já existem na IDE não são substituídas.
3. Se houver arquivos recebidos pelo Compartilhar na pasta `shared` do Lite, abra ou mova esses arquivos pela IDE ou pelo [KodeWeb Explorer](https://github.com/laraantunes/kodewebexplorer).
4. No celular, abra a IDE no Chrome, use **Instalar app** e desinstale o app do Lite.
5. Apague a pasta do Lite do servidor.

Se a IDE estiver em outro endereço, coloque `IDE_URL=https://...` no `.env` do Lite para que o aviso aponte para ela. A cópia automática das conexões só funciona com a IDE na pasta `kodeweb` ao lado do Lite.

## 📄 Licença

Criado e mantido por [Laralabs](https://laralabs.dev).
