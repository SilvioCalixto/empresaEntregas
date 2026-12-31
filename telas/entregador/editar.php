<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/EntregadorDAO.php');

use Projeto\DAO\EntregadorDAO;

$dao = new EntregadorDAO();

$id = $_GET['id'];

$erros = [];
if($_POST){
    csrf_verify();
    $erros = erros_obrigatorios(['nome' => 'Nome', 'cpf' => 'CPF', 'cnh' => 'CNH']);
    if (!$erros && strlen(preg_replace('/\D/', '', campo('cpf'))) !== 11) {
        $erros[] = 'Informe um CPF válido, com 11 dígitos.';
    }
    if (!$erros) {
        if ($dao->atualizar($id, campo('nome'), campo('cpf'), campo('cnh'))) {
            flash_set('sucesso', 'Entregador atualizado com sucesso!');
            header("Location: listar.php");
            exit;
        }
        $erros[] = 'Não foi possível salvar o entregador. Tente novamente.';
    }
}

$entregador = $dao->buscarPorId($id);
?>
<?php
$titulo = 'Editar Entregador - CargoTech';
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
          Cadastro de Entregadores<br />
            <span style="color: hsl(218, 81%, 75%)">rápido e simples</span>
          </h1>
          <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">
            Nossos entregadores são preparados para garantir rapidez,
            segurança e cuidado em cada entrega.<br><br>
        
            Cadastre profissionais responsáveis e comprometidos,
            mantendo sua operação organizada e eficiente.<br><br>
        
            Uma equipe de qualidade faz toda a diferença no sucesso
            das suas entregas.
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
                <h4 class="mb-5 text-left"><strong>Editar Entregador</strong></h4>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="nome" value="<?= e($entregador['nome'] ?? '') ?>"/>
                  <label class="form-label" for="form3Example4">Nome: </label>
                </div>
  
                <!-- Password input -->
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="cpf" value="<?= e($entregador['cpf'] ?? '') ?>" placeholder="000.000.000-00"
                  pattern="\d{3}\.\d{3}\.\d{3}-\d{2}"
                  title="Digite no formato: 000.000.000-00"
                  required/>
                  <label class="form-label" for="form3Example4">Cpf: </label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="cnh" value="<?= e($entregador['cnh'] ?? '') ?>" placeholder="Somente números (11 dígitos)"
                  inputmode="numeric"
                  pattern="\d{11}"
                  title="Digite apenas 11 números"
                  required/>
                  <label class="form-label" for="form3Example4">Cnh: </label>
                </div>
                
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
