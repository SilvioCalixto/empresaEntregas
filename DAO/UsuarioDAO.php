<?php
namespace Projeto\DAO;

require_once(__DIR__ . '/conexao.php');

use Projeto\DAO\Conexao;

require_once(__DIR__ . '/PreparedStatement.php');

class UsuarioDAO {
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

    public function cadastrar($nome, $email, $senha) {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        return $this->executar(
            "INSERT INTO usuario (nome, email, senha) VALUES (?, ?, ?)",
            "sss", $nome, $email, $senhaHash
        );
    }

    public function buscarPorEmail($email) {
        return $this->buscarUm(
            "SELECT * FROM usuario WHERE email = ?", "s", $email
        );
    }

    public function login($email, $senha) {
        $usuario = $this->buscarPorEmail($email);
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }
        return false;
    }
}
