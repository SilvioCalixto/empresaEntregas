<?php
namespace Projeto\DAO;

require_once(__DIR__ . '/conexao.php');

use Projeto\DAO\Conexao;

require_once(__DIR__ . '/PreparedStatement.php');

class VeiculoDAO {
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
        return $this->consultar("SELECT * FROM veiculo");
    }

    public function buscarPorId($id) {
        return $this->buscarUm(
            "SELECT * FROM veiculo WHERE codigo = ?", "i", (int) $id
        );
    }

    public function inserir($tipo, $modelo, $ano, $cor, $placa) {
        return $this->executar(
            "INSERT INTO veiculo (tipo, modelo, ano, cor, placa)
             VALUES (?, ?, ?, ?, ?)",
            "sssss", $tipo, $modelo, $ano, $cor, $placa
        );
    }

    public function atualizar($id, $tipo, $modelo, $ano, $cor, $placa) {
        return $this->executar(
            "UPDATE veiculo SET tipo = ?, modelo = ?, ano = ?, cor = ?, placa = ?
             WHERE codigo = ?",
            "sssssi", $tipo, $modelo, $ano, $cor, $placa, (int) $id
        );
    }

    public function excluir($id) {
        return $this->executar(
            "DELETE FROM veiculo WHERE codigo = ?", "i", (int) $id
        );
    }
}
