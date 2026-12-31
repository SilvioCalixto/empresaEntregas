<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/VeiculoDAO.php');

use Projeto\DAO\VeiculoDAO;

$dao = new VeiculoDAO();

$id = $_GET['id'];

$erros = [];
if($_POST){
    csrf_verify();
    $erros = erros_obrigatorios([
        'tipo' => 'Tipo', 'modelo' => 'Modelo', 'ano' => 'Ano',
        'cor' => 'Cor', 'placa' => 'Placa',
    ]);
    if (!$erros && !preg_match('/^[A-Za-z]{3}-?\d[A-Za-z0-9]\d{2}$/', campo('placa'))) {
        $erros[] = 'Informe uma placa válida (ex.: ABC-1234 ou ABC1D23).';
    }
    if (!$erros) {
        $ok = $dao->atualizar(
            $id, campo('tipo'), campo('modelo'), campo('ano'),
            campo('cor'), strtoupper(campo('placa'))
        );
        if ($ok) {
            flash_set('sucesso', 'Veículo atualizado com sucesso!');
            header("Location: listar.php");
            exit;
        }
        $erros[] = 'Não foi possível salvar o veículo. Tente novamente.';
    }
}

$veiculo = $dao->buscarPorId($id);
?>
<?php
$titulo = 'CargoTech - Editar Veículo';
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
          Cadastro de Veículos<br />
            <span style="color: hsl(218, 81%, 75%)">rápido e simples</span>
          </h1>
          <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">
            Gerencie sua frota com organização e eficiência.<br><br>

            Cadastre veículos com todas as informações necessárias,
            garantindo mais controle e segurança nas suas operações.<br><br>

            Uma frota bem estruturada contribui para entregas mais rápidas,
            redução de custos e melhor desempenho logístico.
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
                <h4 class="mb-5 text-left"><strong>Editar Veículo</strong></h4>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="tipo" value="<?= e($veiculo['tipo'] ?? '') ?>"/>
                  <label class="form-label" for="form3Example4">Tipo: </label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="modelo" value="<?= e($veiculo['modelo'] ?? '') ?>"/>
                  <label class="form-label" for="form3Example4">Modelo: </label>
                </div>
                
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="ano" value="<?= e($veiculo['ano'] ?? '') ?>"/>
                  <label class="form-label" for="form3Example4">Ano: </label>
                </div>  

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="color" id="form3Example4" class="form-control" name="cor" value="<?= e($veiculo['cor'] ?? '') ?>"/>
                  <label class="form-label" for="form3Example4">Cor: </label>
                </div>  

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="placa" value="<?= e($veiculo['placa'] ?? '') ?>" pattern="[A-Z]{3}[0-9][A-Z0-9][0-9]{2}" title="Formato válido: ABC1D23 ou ABC1234" style="text-transform: uppercase;/>
                  <label class="form-label" for="form3Example4">Placa: </label>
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
