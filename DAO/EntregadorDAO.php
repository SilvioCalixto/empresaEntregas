<?php
namespace Projeto\DAO;

require_once(__DIR__ . '/conexao.php');

use Projeto\DAO\Conexao;

require_once(__DIR__ . '/PreparedStatement.php');

class EntregadorDAO {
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
        return $this->consultar("SELECT * FROM entregador");
    }

    public function buscarPorId($id) {
        return $this->buscarUm(
            "SELECT * FROM entregador WHERE codigo = ?", "i", (int) $id
        );
    }

    public function inserir($nome, $cpf, $cnh) {
        return $this->executar(
            "INSERT INTO entregador (nome, cpf, cnh) VALUES (?, ?, ?)",
            "sss", $nome, $cpf, $cnh
        );
    }

    public function atualizar($id, $nome, $cpf, $cnh) {
        return $this->executar(
            "UPDATE entregador SET nome = ?, cpf = ?, cnh = ? WHERE codigo = ?",
            "sssi", $nome, $cpf, $cnh, (int) $id
        );
    }

    // Retorna ['ok' => bool, 'mensagem' => string] para a tela exibir.
    // Regra: com vínculo, bloqueia e avisa em vez de falhar em silencio.
    public function excluir($id) {
        $id = (int) $id;
        if ($this->temVinculo("SELECT codigo FROM roteiroEntrega WHERE codigoEntregador = ? LIMIT 1", $id)) {
            return ['ok' => false, 'mensagem' => 'Entregador não excluído: existem roteiros vinculados a ele.'];
        }
        $ok = $this->excluirRegistro(
            "DELETE FROM entregador WHERE codigo = ?", $id
        );
        return $ok
            ? ['ok' => true, 'mensagem' => 'Entregador excluído com sucesso!']
            : ['ok' => false, 'mensagem' =>
                'Não foi possível excluir. Registro não encontrado ou erro no banco.'];
    }
}
