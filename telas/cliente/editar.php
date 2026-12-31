<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/ClienteDAO.php');
require_once('../../DAO/conexao.php');

use Projeto\DAO\Conexao;
use Projeto\DAO\ClienteDAO;

$clienteDAO = new ClienteDAO();
$conexao = new Conexao();
$conn = $conexao->conectar();

$id = $_GET['id'];

$erros = [];
if($_POST){
    csrf_verify();
    $erros = erros_obrigatorios(['nome' => 'Nome', 'telefone' => 'Telefone']);
    if (!$erros) {
        if ($clienteDAO->atualizar($id, campo('nome'), campo('telefone'))) {
            flash_set('sucesso', 'Cliente atualizado com sucesso!');
            header("Location: listar.php");
            exit;
        }
        $erros[] = 'Não foi possível atualizar o cliente. Tente novamente.';
    }
}

// BUSCAR CLIENTE
$cliente = $clienteDAO->buscarPorId($id);

// BUSCAR ENDEREÇOS 
$sqlEndereco = "SELECT * FROM endereco";
$resultEndereco = mysqli_query($conn, $sqlEndereco);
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
          <div id="radius-shape-1" class="position-absolute rounded-circle shadow-5-strong"></div>
          <div id="radius-shape-2" class="position-absolute shadow-5-strong"></div>
  
          <div class="card bg-glass">
            <div class="card-body px-4 py-5 px-md-5">
              <form method="POST">
              <?= csrf_field() ?>
                <!-- 2 column grid layout with text inputs for the first and last names -->
                <div class="row">
                <h4 class="mb-5 text-left"><strong>Editar Cliente</strong></h4>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="nome" value="<?= e($cliente['nome']) ?>"/>
                  <label class="form-label" for="form3Example4">Nome: </label>
                </div>
  
                <!-- Password input -->
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="telefone" value="<?= e($cliente['telefone']) ?>"/>
                  <label class="form-label" for="form3Example4">Telefone: </label>
    </div>

                <div data-mdb-input-init class="form-outline mb-4">
                <select name="codigoEndereco" class="form-select">

                  <?php while($end = mysqli_fetch_assoc($resultEndereco)){ ?>

                  <option value="<?= e($end['codigo']) ?>"
                  <?= ($end['codigo'] == $cliente['codigoEndereco']) ? 'selected' : '' ?>>

                  <?= e($end['logradouro']) ?>, <?= e($end['numero']) ?> - <?= e($end['bairro']) ?>

                  </option>

                  <?php } ?>

                </select>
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
