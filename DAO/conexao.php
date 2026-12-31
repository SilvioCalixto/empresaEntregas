<?php
namespace Projeto\DAO;

use RuntimeException;
use Throwable;

class Conexao
{
    public function conectar()
    {
        $config = $this->carregarConfig();

        try {
            $conn = mysqli_connect(
                $config['host'],
                $config['usuario'],
                $config['senha'],
                $config['banco']
            );

            if (!$conn) {
                throw new RuntimeException('Falha ao conectar ao banco de dados.');
            }

            if (!mysqli_set_charset($conn, 'utf8mb4')) {
                error_log('CargoTech: nao foi possivel definir o charset utf8mb4.');
            }

            return $conn;
        } catch (Throwable $erro) {
            // O detalhe fica so no log do servidor; para quem usa, erro generico.
            error_log('CargoTech: erro de conexao com o banco: ' . $erro->getMessage());
            throw new RuntimeException('Erro ao conectar ao banco de dados. Tente novamente mais tarde.');
        }
    }

    private function carregarConfig(): array
    {
        // 1) Variaveis de ambiente (producao / servidor).
        $config = [
            'host'    => getenv('DB_HOST') ?: null,
            'usuario' => getenv('DB_USER') ?: null,
            'senha'   => getenv('DB_PASS'),
            'banco'   => getenv('DB_NAME') ?: null,
        ];

        // 2) config.php local, fora do Git (ver config.example.php).
        $arquivo = __DIR__ . '/../config.php';
        if (is_file($arquivo)) {
            $local = require $arquivo;
            if (is_array($local)) {
                foreach (['host', 'usuario', 'senha', 'banco'] as $chave) {
                    if (($config[$chave] === null || $config[$chave] === false) && array_key_exists($chave, $local)) {
                        $config[$chave] = $local[$chave];
                    }
                }
            }
        }

        foreach (['host', 'usuario', 'banco'] as $chave) {
            if (empty($config[$chave])) {
                error_log('CargoTech: configuracao do banco incompleta (defina DB_HOST/DB_USER/DB_PASS/DB_NAME ou crie config.php).');
                throw new RuntimeException('Erro ao conectar ao banco de dados. Tente novamente mais tarde.');
            }
        }

        $config['senha'] = $config['senha'] === false ? '' : (string) $config['senha'];

        return $config;
    }
}
