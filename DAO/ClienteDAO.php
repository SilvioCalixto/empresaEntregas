<?php
namespace Projeto\DAO;

require_once(__DIR__ . '/conexao.php');

use Projeto\DAO\Conexao;

require_once(__DIR__ . '/PreparedStatement.php');

class ClienteDAO {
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
        return $this->consultar("SELECT * FROM cliente");
    }

    public function listarComEndereco() {
        return $this->consultar("
            SELECT cliente.*, endereco.logradouro, endereco.numero, endereco.bairro
            FROM cliente
            LEFT JOIN endereco
            ON cliente.codigoEndereco = endereco.codigo
        ");
    }

    public function buscarPorId($id) {
        return $this->buscarUm(
            "SELECT * FROM cliente WHERE codigo = ?", "i", (int) $id
        );
    }

    public function inserir($nome, $cnpj, $telefone, $codigoEndereco) {
        return $this->executar(
            "INSERT INTO cliente (nome, cnpj, telefone, codigoEndereco)
             VALUES (?, ?, ?, ?)",
            "sssi", $nome, $cnpj, $telefone, (int) $codigoEndereco
        );
    }

    public function atualizar($id, $nome, $telefone) {
        return $this->executar(
            "UPDATE cliente SET nome = ?, telefone = ? WHERE codigo = ?",
            "ssi", $nome, $telefone, (int) $id
        );
    }

    public function excluir($id) {
        $id = (int) $id;
        $result = $this->consultar(
            "SELECT codigo FROM encomenda WHERE codigoCliente = ? LIMIT 1",
            "i", $id
        );
        if ($result && mysqli_num_rows($result) > 0) {
            return false;
        }
        return $this->executar(
            "DELETE FROM cliente WHERE codigo = ?", "i", $id
        );
    }
}
