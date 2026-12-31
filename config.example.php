<?php
// Copie este arquivo para config.php e preencha com os dados do seu banco.
// O config.php fica fora do Git (ver .gitignore): credencial real nunca vai
// para o repositorio. Em producao, prefira as variaveis de ambiente
// DB_HOST, DB_USER, DB_PASS e DB_NAME.
return [
    'host'    => 'localhost',
    'usuario' => 'seu_usuario',
    'senha'   => 'sua_senha',
    'banco'   => 'entregas',
    // E-mail que recebe o formulário de contato (ou use a variável
    // de ambiente CONTACT_EMAIL). Vazio = contato desativado.
    'contato_email' => '',
];
