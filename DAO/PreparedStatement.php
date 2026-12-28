<?php
namespace Projeto\DAO;

// Helpers de prepared statement compartilhados pelos DAOs.
// Toda entrada do usuario entra como parametro (?), nunca concatenada no SQL.
trait PreparedStatement {

    // Executa INSERT/UPDATE/DELETE. Retorna true/false.
    private function executar($sql, $tipos, ...$valores) {
        $stmt = mysqli_prepare($this->conn, $sql);
        if (!$stmt) {
            error_log('Erro ao preparar consulta: ' . mysqli_error($this->conn));
            return false;
        }
        if ($tipos !== '') {
            mysqli_stmt_bind_param($stmt, $tipos, ...$valores);
        }
        $ok = mysqli_stmt_execute($stmt);
        if (!$ok) {
            error_log('Erro ao executar consulta: ' . mysqli_stmt_error($stmt));
        }
        mysqli_stmt_close($stmt);
        return $ok;
    }

    // Executa SELECT e retorna o mysqli_result (ou false em erro).
    private function consultar($sql, $tipos = '', ...$valores) {
        $stmt = mysqli_prepare($this->conn, $sql);
        if (!$stmt) {
            error_log('Erro ao preparar consulta: ' . mysqli_error($this->conn));
            return false;
        }
        if ($tipos !== '') {
            mysqli_stmt_bind_param($stmt, $tipos, ...$valores);
        }
        if (!mysqli_stmt_execute($stmt)) {
            error_log('Erro ao executar consulta: ' . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return false;
        }
        return mysqli_stmt_get_result($stmt);
    }

    // SELECT de um registro: retorna array associativo ou null.
    private function buscarUm($sql, $tipos, ...$valores) {
        $result = $this->consultar($sql, $tipos, ...$valores);
        if (!$result) {
            return null;
        }
        $linha = mysqli_fetch_assoc($result);
        return $linha ?: null;
    }
}
