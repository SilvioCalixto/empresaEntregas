<?php
// Escapa um valor para impressão segura em HTML (anti XSS).
// Uso: <td><?= e($dados['nome']) ?></td>
function e($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}
