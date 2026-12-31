<?php
// Escapa um valor para impressão segura em HTML (anti XSS).
// Uso: <td><?= e($dados['nome']) ?></td>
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
