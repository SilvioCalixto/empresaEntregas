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

    public function atualizar($id, $nome, $cnpj, $telefone, $codigoEndereco) {
        return $this->executar(
            "UPDATE cliente SET nome = ?, cnpj = ?, telefone = ?,
             codigoEndereco = ? WHERE codigo = ?",
            "sssii", $nome, $cnpj, $telefone, (int) $codigoEndereco, (int) $id
        );
    }

    // Retorna ['ok' => bool, 'mensagem' => string] para a tela exibir.
    // Regra: cliente com encomenda nao exclui; sem encomenda, exclui o
    // cliente e o endereço dele (se nenhum outro cliente usar o mesmo),
    // tudo numa transação para nao sobrar endereço órfão.
    public function excluir($id) {
        $id = (int) $id;
        if ($this->temVinculo(
            "SELECT codigo FROM encomenda WHERE codigoCliente = ? LIMIT 1", $id
        )) {
            return ['ok' => false, 'mensagem' =>
                'Cliente não excluído: existem encomendas vinculadas a ele.'];
        }
        $cliente = $this->buscarPorId($id);
        if (!$cliente) {
            return ['ok' => false, 'mensagem' => 'Cliente não encontrado.'];
        }
        try {
            mysqli_begin_transaction($this->conn);
            if (!$this->excluirRegistro(
                "DELETE FROM cliente WHERE codigo = ?", $id
            )) {
                mysqli_rollback($this->conn);
                return ['ok' => false, 'mensagem' =>
                    'Não foi possível excluir o cliente. Tente novamente.'];
            }
            $codigoEndereco = (int) ($cliente['codigoEndereco'] ?? 0);
            if ($codigoEndereco && !$this->temVinculo(
                "SELECT codigo FROM cliente WHERE codigoEndereco = ? LIMIT 1",
                $codigoEndereco
            )) {
                $this->excluirRegistro(
                    "DELETE FROM endereco WHERE codigo = ?", $codigoEndereco
                );
            }
            mysqli_commit($this->conn);
        } catch (\mysqli_sql_exception $e) {
            mysqli_rollback($this->conn);
            error_log('Erro ao excluir cliente: ' . $e->getMessage());
            return ['ok' => false, 'mensagem' =>
                'Não foi possível excluir o cliente. Tente novamente.'];
        }
        return ['ok' => true, 'mensagem' => 'Cliente excluído com sucesso!'];
    }
}
