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

    // Retorna ['ok' => bool, 'mensagem' => string] para a tela exibir.
    // Regra: com vínculo, bloqueia e avisa em vez de falhar em silencio.
    public function excluir($id) {
        $id = (int) $id;
        if ($this->temVinculo("SELECT codigo FROM roteiroEntrega WHERE codigoVeiculo = ? LIMIT 1", $id)) {
            return ['ok' => false, 'mensagem' => 'Veiculo não excluído: existem roteiros vinculados a ele.'];
        }
        $ok = $this->excluirRegistro(
            "DELETE FROM veiculo WHERE codigo = ?", $id
        );
        return $ok
            ? ['ok' => true, 'mensagem' => 'Veiculo excluído com sucesso!']
            : ['ok' => false, 'mensagem' =>
                'Não foi possível excluir. Registro não encontrado ou erro no banco.'];
    }
}
