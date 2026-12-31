<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/ClienteDAO.php');
require_once('../../DAO/EnderecoDAO.php');

use Projeto\DAO\ClienteDAO;
use Projeto\DAO\EnderecoDAO;

$clienteDAO = new ClienteDAO();
$enderecoDAO = new EnderecoDAO($clienteDAO->getConexao());

$id = (int) ($_GET['id'] ?? 0);
$cliente = $clienteDAO->buscarPorId($id);
if (!$cliente) {
    flash_set('erro', 'Cliente não encontrado.');
    header("Location: listar.php");
    exit;
}
$endereco = $enderecoDAO->buscarPorId($cliente['codigoEndereco']) ?: [];

$erros = [];
if($_POST){
    csrf_verify();
    $erros = erros_obrigatorios([
        'nome' => 'Nome', 'cnpj' => 'CNPJ', 'telefone' => 'Telefone',
        'logradouro' => 'Logradouro', 'numero' => 'Número', 'bairro' => 'Bairro',
        'estado' => 'Estado', 'cep' => 'CEP',
    ]);
    if (!$erros && strlen(preg_replace('/\D/', '', campo('cep'))) !== 8) {
        $erros[] = 'Informe um CEP válido, com 8 dígitos.';
    }
    if (!$erros && strlen(campo('estado')) !== 2) {
        $erros[] = 'Informe o estado pela sigla, com 2 letras (ex.: SP).';
    }
    if (!$erros) {
        // Cliente + endereço numa transação: ou grava os dois, ou nenhum.
        $conn = $clienteDAO->getConexao();
        $ok = false;
        try {
            mysqli_begin_transaction($conn);
            $ok = $enderecoDAO->atualizar(
                $cliente['codigoEndereco'], campo('logradouro'), campo('numero'),
                campo('bairro'), strtoupper(campo('estado')), campo('cep')
            ) && $clienteDAO->atualizar(
                $id, campo('nome'), campo('cnpj'), campo('telefone'),
                $cliente['codigoEndereco']
            );
            if ($ok) {
                mysqli_commit($conn);
            } else {
                mysqli_rollback($conn);
            }
        } catch (mysqli_sql_exception $e) {
            mysqli_rollback($conn);
            error_log('Erro ao atualizar cliente: ' . $e->getMessage());
            $ok = false;
        }
        if ($ok) {
            flash_set('sucesso', 'Cliente atualizado com sucesso!');
            header("Location: listar.php");
            exit;
        }
        $erros[] = 'Não foi possível atualizar o cliente. Tente novamente.';
    }
    // Mantém na tela o que foi digitado quando há erro.
    $cliente = array_merge($cliente, [
        'nome' => campo('nome'), 'cnpj' => campo('cnpj'),
        'telefone' => campo('telefone'),
    ]);
    $endereco = array_merge($endereco, [
        'logradouro' => campo('logradouro'), 'numero' => campo('numero'),
        'bairro' => campo('bairro'), 'estado' => campo('estado'),
        'cep' => campo('cep'),
    ]);
}
?>
<?php
$titulo = 'Editar Cliente - CargoTech';
$base = '../../';
$navInterna = true;
require __DIR__ . '/../../includes/head.php';
require __DIR__ . '/../../includes/navbar.php';
?>
<?= render_erros($erros) ?>
<?= flash_render() ?>
      <section class="background-radial-gradient overflow-hidden">
    <div class="container px-4 py-5 px-md-5 text-center text-lg-start my-5">
      <div class="row gx-lg-5 align-items-center mb-5">
        <div class="col-lg-6 mb-5 mb-lg-0" style="z-index: 10">
          <h1 class="my-5 display-5 fw-bold ls-tight" style="color: hsl(218, 81%, 95%)">
          Cadastro de Cliente<br />
            <span style="color: hsl(218, 81%, 75%)">rápido e simples</span>
          </h1>
          <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">
            Cadastre novos clientes de forma prática e organizada. e    tecnologia.
            <br>
            Mantenha todas as informações centralizadas para facilitar
            o gerenciamento das entregas e melhorar o atendimento.
            <br>
            Com poucos dados, você já consegue registrar e começar a utilizar
            o cliente no sistema.
          </p>
        </div>
  
        <div class="col-lg-6 mb-5 mb-lg-0 position-relative">
          <div class="radius-shape-1 position-absolute rounded-circle shadow-5-strong"></div>
          <div class="radius-shape-2 position-absolute shadow-5-strong"></div>
  
          <div class="card bg-glass">
            <div class="card-body px-4 py-5 px-md-5">
              <form method="POST">
              <?= csrf_field() ?>
                <!-- 2 column grid layout with text inputs for the first and last names -->
                <div class="row">
                <h4 class="mb-5 text-left"><strong>Editar Cliente</strong></h4>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-nome" class="form-control" name="nome" value="<?= e($cliente['nome'] ?? '') ?>" />
                  <label class="form-label" for="campo-nome">Nome: </label>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-cnpj" class="form-control" name="cnpj" value="<?= e($cliente['cnpj'] ?? '') ?>" maxlength="18"/>
                  <label class="form-label" for="campo-cnpj">Cnpj: </label>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-telefone" class="form-control" name="telefone" value="<?= e($cliente['telefone'] ?? '') ?>" />
                  <label class="form-label" for="campo-telefone">Telefone: </label>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-logradouro" class="form-control" name="logradouro" value="<?= e($endereco['logradouro'] ?? '') ?>" />
                  <label class="form-label" for="campo-logradouro">Logradouro: </label>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-numero" class="form-control" name="numero" value="<?= e($endereco['numero'] ?? '') ?>" />
                  <label class="form-label" for="campo-numero">Número: </label>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-bairro" class="form-control" name="bairro" value="<?= e($endereco['bairro'] ?? '') ?>" />
                  <label class="form-label" for="campo-bairro">Bairro: </label>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-estado" class="form-control" name="estado" value="<?= e($endereco['estado'] ?? '') ?>" maxlength="2"/>
                  <label class="form-label" for="campo-estado">Estado: </label>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-cep" class="form-control" name="cep" value="<?= e($endereco['cep'] ?? '') ?>" maxlength="9"/>
                  <label class="form-label" for="campo-cep">Cep: </label>
                </div>
                <!-- Submit button -->

                <button data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block-mb-4">Salvar</button>
                <!-- Register buttons -->
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
        <?php
require __DIR__ . '/../../includes/footer.php';
?>
