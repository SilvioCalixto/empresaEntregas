<?php
// Escapa um valor para impressão segura em HTML (anti XSS).
// Uso: imprimir com echo e($dados['nome']) dentro da célula.
function e($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

// Token CSRF da sessão: criado uma vez e reutilizado nos formulários.
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Campo hidden para colocar dentro de todo formulário POST.
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

// Confere o token recebido; sem token válido, nada é executado.
function csrf_verify() {
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Token CSRF inválido.');
    }
}

// Valor de campo POST já aparado (string vazia se ausente).
function campo($nome) {
    return trim($_POST[$nome] ?? '');
}

// Erros de campos obrigatórios: ['nome' => 'Nome', ...] -> lista de mensagens.
function erros_obrigatorios($campos) {
    $erros = [];
    foreach ($campos as $nome => $rotulo) {
        if (campo($nome) === '') {
            $erros[] = "O campo {$rotulo} é obrigatório.";
        }
    }
    return $erros;
}

// Mensagem flash: guardada na sessão, exibida uma vez após o redirect.
function flash_set($tipo, $mensagem) {
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function flash_render() {
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $classe = $flash['tipo'] === 'sucesso' ? 'alert-success' : 'alert-danger';
    return '<div class="container mt-3"><div class="alert ' . $classe . '" role="alert">'
        . e($flash['mensagem']) . '</div></div>';
}

// Lista de erros de validação para exibir acima do formulário.
function render_erros($erros) {
    if (!$erros) {
        return '';
    }
    $itens = '';
    foreach ($erros as $erro) {
        $itens .= '<li>' . e($erro) . '</li>';
    }
    return '<div class="container mt-3"><div class="alert alert-danger" role="alert"><ul class="mb-0">'
        . $itens . '</ul></div></div>';
}
