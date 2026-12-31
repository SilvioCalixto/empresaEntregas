<?php
namespace Projeto\DAO;

require_once(__DIR__ . '/conexao.php');

use Projeto\DAO\Conexao;

require_once(__DIR__ . '/PreparedStatement.php');

class RoteiroEntregaDAO {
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
            SELECT r.*, e.nome AS entregador, v.modelo AS veiculo
            FROM roteiroEntrega r
            LEFT JOIN entregador e ON r.codigoEntregador = e.codigo
            LEFT JOIN veiculo v ON r.codigoVeiculo = v.codigo
        ");
    }

    public function inserir($regiao, $dia, $entregador, $veiculo) {
        return $this->executar(
            "INSERT INTO roteiroEntrega (regiaoEntrega, diaEntrega, codigoEntregador, codigoVeiculo)
             VALUES (?, ?, ?, ?)",
            "ssii", $regiao, $dia, (int) $entregador, (int) $veiculo
        );
    }

    public function buscarPorId($id) {
        return $this->buscarUm(
            "SELECT * FROM roteiroEntrega WHERE codigo = ?", "i", (int) $id
        );
    }

    public function atualizar($id, $regiao, $dia, $entregador, $veiculo) {
        return $this->executar(
            "UPDATE roteiroEntrega SET
                regiaoEntrega = ?, diaEntrega = ?,
                codigoEntregador = ?, codigoVeiculo = ?
             WHERE codigo = ?",
            "ssiii", $regiao, $dia, (int) $entregador, (int) $veiculo, (int) $id
        );
    }

    // Retorna ['ok' => bool, 'mensagem' => string] para a tela exibir.
    // Regra: com vínculo, bloqueia e avisa em vez de falhar em silencio.
    public function excluir($id) {
        $id = (int) $id;
        if ($this->temVinculo("SELECT codigo FROM encomenda WHERE codigoRoteiroEntrega = ? LIMIT 1", $id)) {
            return ['ok' => false, 'mensagem' => 'Roteiro não excluído: existem encomendas vinculadas a ele.'];
        }
        $ok = $this->excluirRegistro(
            "DELETE FROM roteiroEntrega WHERE codigo = ?", $id
        );
        return $ok
            ? ['ok' => true, 'mensagem' => 'Roteiro excluído com sucesso!']
            : ['ok' => false, 'mensagem' =>
                'Não foi possível excluir. Registro não encontrado ou erro no banco.'];
    }
}
