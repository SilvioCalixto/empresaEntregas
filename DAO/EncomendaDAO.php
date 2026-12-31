<?php
namespace Projeto\DAO;

require_once(__DIR__ . '/conexao.php');

use Projeto\DAO\Conexao;

require_once(__DIR__ . '/PreparedStatement.php');

class EncomendaDAO {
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
        return $this->consultar("
            SELECT
                e.*,
                c.nome AS cliente,
                r.regiaoEntrega,
                r.diaEntrega,
                ent.nome AS entregador,
                v.modelo AS veiculo
            FROM encomenda e
            LEFT JOIN cliente c ON e.codigoCliente = c.codigo
            LEFT JOIN roteiroEntrega r ON e.codigoRoteiroEntrega = r.codigo
            LEFT JOIN entregador ent ON r.codigoEntregador = ent.codigo
            LEFT JOIN veiculo v ON r.codigoVeiculo = v.codigo
        ");
    }

    public function inserir($descricao, $peso, $valor, $horario, $situacao, $cliente, $roteiro) {
        return $this->executar(
            "INSERT INTO encomenda
             (descricao, peso, valorDeclarado, horarioPrevisto, situacao, codigoCliente, codigoRoteiroEntrega)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            "sddssii", $descricao, (float) $peso, (float) $valor,
            $horario, $situacao, (int) $cliente, (int) $roteiro
        );
    }

    public function buscarPorId($id) {
        return $this->buscarUm(
            "SELECT * FROM encomenda WHERE codigo = ?", "i", (int) $id
        );
    }

    public function atualizar($id, $descricao, $peso, $valor, $horario, $situacao, $cliente, $roteiro) {
        return $this->executar(
            "UPDATE encomenda SET
                descricao = ?, peso = ?, valorDeclarado = ?,
                horarioPrevisto = ?, situacao = ?,
                codigoCliente = ?, codigoRoteiroEntrega = ?
             WHERE codigo = ?",
            "sddssiii", $descricao, (float) $peso, (float) $valor,
            $horario, $situacao, (int) $cliente, (int) $roteiro, (int) $id
        );
    }

    // Retorna ['ok' => bool, 'mensagem' => string] para a tela exibir.
    public function excluir($id) {
        $ok = $this->excluirRegistro(
            "DELETE FROM encomenda WHERE codigo = ?", (int) $id
        );
        return $ok
            ? ['ok' => true, 'mensagem' => 'Encomenda excluida com sucesso!']
            : ['ok' => false, 'mensagem' =>
                'Não foi possível excluir. Registro não encontrado ou erro no banco.'];
    }
}
