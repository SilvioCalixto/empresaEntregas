<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/ClienteDAO.php');
require_once('../../DAO/EnderecoDAO.php');

use Projeto\DAO\ClienteDAO;
use Projeto\DAO\EnderecoDAO;

$clienteDAO = new ClienteDAO();
$enderecoDAO = new EnderecoDAO($clienteDAO->getConexao());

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
        // Endereco + cliente numa transação (mesma conexao nos dois DAOs):
        // se o cliente falhar, o endereço não fica órfão no banco.
        $conn = $clienteDAO->getConexao();
        $ok = false;
        try {
            mysqli_begin_transaction($conn);
            $codigoEndereco = $enderecoDAO->inserir(
                campo('logradouro'), campo('numero'), campo('bairro'),
                strtoupper(campo('estado')), campo('cep')
            );
            $ok = $codigoEndereco && $clienteDAO->inserir(
                campo('nome'), campo('cnpj'), campo('telefone'), $codigoEndereco
            );
            if ($ok) {
                mysqli_commit($conn);
            } else {
                mysqli_rollback($conn);
            }
        } catch (mysqli_sql_exception $e) {
            mysqli_rollback($conn);
            error_log('Erro ao cadastrar cliente: ' . $e->getMessage());
            $ok = false;
        }
        if ($ok) {
            flash_set('sucesso', 'Cliente cadastrado com sucesso!');
            header("Location: listar.php");
            exit;
        }
        $erros[] = 'Não foi possível cadastrar o cliente. Tente novamente.';
    }
}
?>

<?php
$titulo = 'Cadastrar Cliente - CargoTech';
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
          <div id="radius-shape-1" class="position-absolute rounded-circle shadow-5-strong"></div>
          <div id="radius-shape-2" class="position-absolute shadow-5-strong"></div>
  
          <div class="card bg-glass">
            <div class="card-body px-4 py-5 px-md-5">
              <form method="POST">
              <?= csrf_field() ?>
                <!-- 2 column grid layout with text inputs for the first and last names -->
                <div class="row">
                <h4 class="mb-5 text-left"><strong>Dados do Cliente:</strong></h4>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="nome"/>
                  <label class="form-label" for="form3Example4">Nome: </label>
                </div>

                <!-- Email input -->
                <div data-mdb-input-init class="form-outline mb-4">
                    
                    <input type="text" id="form3Example3" class="form-control" name="cnpj" maxlength="18"
                    placeholder="00.000.000/0000-00"
                    pattern="\d{2}\.\d{3}\.\d{3}/\d{4}-\d{2}"
                    title="Digite no formato: 00.000.000/0000-00"
                    required/>
                    <label class="form-label" for="form3Example3">Cnpj: </label>
                </div>
  
                <!-- Password input -->
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="telefone"/>
                  <label class="form-label" for="form3Example4">Telefone: </label>
                </div>

                <hr>  

                <h4 class="mb-5 text-left"><strong>Endereço:</strong></h4>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="logradouro"/>
                  <label class="form-label" for="form3Example4">Logradouro: </label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="number" id="form3Example4" class="form-control" name="numero"/>
                  <label class="form-label" for="form3Example4">Número: </label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="bairro"/>
                  <label class="form-label" for="form3Example4">Bairro: </label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="estado"/>
                  <label class="form-label" for="form3Example4">Estado: </label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="cep"
                  placeholder="00000-000"
                  pattern="\d{5}-\d{3}"
                  title="Digite no formato: 00000-000"
                  required/>
                  <label class="form-label" for="form3Example4">Cep: </label>
                </div>
  
                <!-- Submit button -->

                <button data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block-mb-4" type="submit">Cadastrar</button>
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
