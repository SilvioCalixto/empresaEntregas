<?php
namespace Projeto\DAO;

require_once(__DIR__ . '/conexao.php');

use Projeto\DAO\Conexao;

require_once(__DIR__ . '/PreparedStatement.php');

class EnderecoDAO {
    use PreparedStatement;

    private $conn;

    // Aceita uma conexao compartilhada (ex.: transacao cliente + endereco);
    // sem argumento, abre a propria conexao, como antes.
    public function __construct($conn = null) {
        if ($conn) {
            $this->conn = $conn;
        } else {
            $conexao = new Conexao();
            $this->conn = $conexao->conectar();
        }
    }

    public function getConexao() {
        return $this->conn;
    }

    public function listar() {
        return $this->consultar("SELECT * FROM endereco ORDER BY logradouro");
    }

    public function buscarPorId($id) {
        return $this->buscarUm(
            "SELECT * FROM endereco WHERE codigo = ?", "i", (int) $id
        );
    }

    // Retorna o codigo do endereco inserido, ou false em erro.
    public function inserir($logradouro, $numero, $bairro, $estado, $cep) {
        $ok = $this->executar(
            "INSERT INTO endereco (logradouro, numero, bairro, estado, cep)
             VALUES (?, ?, ?, ?, ?)",
            "sisss", $logradouro, (int) $numero, $bairro, $estado, $cep
        );
        return $ok ? mysqli_insert_id($this->conn) : false;
    }

    public function atualizar($id, $logradouro, $numero, $bairro, $estado, $cep) {
        return $this->executar(
            "UPDATE endereco SET logradouro = ?, numero = ?, bairro = ?,
             estado = ?, cep = ? WHERE codigo = ?",
            "sisssi", $logradouro, (int) $numero, $bairro, $estado, $cep, (int) $id
        );
    }

    public function excluir($id) {
        return $this->executar(
            "DELETE FROM endereco WHERE codigo = ?", "i", (int) $id
        );
    }
}
