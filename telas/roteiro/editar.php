<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/RoteiroDAO.php');
require_once('../../DAO/conexao.php');

use Projeto\DAO\RoteiroEntregaDAO;
use Projeto\DAO\Conexao;

$dao = new RoteiroEntregaDAO();
$conn = (new Conexao())->conectar();

$id = $_GET['id'];

$erros = [];
if($_POST){
    csrf_verify();
    $erros = erros_obrigatorios([
        'regiao' => 'Região', 'dia' => 'Dia',
        'entregador' => 'Entregador', 'veiculo' => 'Veículo',
    ]);
    if (!$erros) {
        $ok = $dao->atualizar(
            $id, campo('regiao'), campo('dia'),
            (int) campo('entregador'), (int) campo('veiculo')
        );
        if ($ok) {
            flash_set('sucesso', 'Roteiro atualizado com sucesso!');
            header("Location: listar.php");
            exit;
        }
        $erros[] = 'Não foi possível salvar o roteiro. Tente novamente.';
    }
}

// BUSCAR DADOS DO ROTEIRO
$roteiro = $dao->buscarPorId($id);

// BUSCAR ENTREGADORES
$entregadores = mysqli_query($conn, "SELECT * FROM entregador");

// BUSCAR VEÍCULOS
$veiculos = mysqli_query($conn, "SELECT * FROM veiculo");
?>
<?php
$titulo = 'Editar Rota - CargoTech';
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
          Cadastro de Rotas<br />
            <span style="color: hsl(218, 81%, 75%)">rápido e simples</span>
          </h1>
          <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">
            Organize suas rotas de entrega com praticidade e precisão.<br><br>

            Cadastre roteiros definindo regiões, dias e responsáveis,
            garantindo uma operação mais ágil e bem estruturada.<br><br>

            Um bom planejamento de rotas reduz custos, otimiza tempo
            e melhora a qualidade do serviço.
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
                <h4 class="mb-5 text-left"><strong>Editar Rotas</strong></h4>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-regiao" class="form-control" name="regiao" value="<?= e($roteiro['regiaoEntrega'] ?? '') ?>"/>
                  <label class="form-label" for="campo-regiao">Região: </label>
                </div>
  

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-dia" class="form-control" name="dia" value="<?= e($roteiro['diaEntrega'] ?? '') ?>"/>
                  <label class="form-label" for="campo-dia">Dia: </label>
                </div>
                <div class="form-outline mb-4">
  <select class="form-select" id="campo-entregador" name="entregador" required>
    
    <option disabled>Selecione um entregador</option>

    <?php while($e = mysqli_fetch_assoc($entregadores)){ ?>
      <option value="<?= e($e['codigo']) ?>"
        <?= ($e['codigo'] == ($roteiro['codigoEntregador'] ?? 0)) ? 'selected' : '' ?>>
        <?= e($e['nome']) ?>
      </option>
    <?php } ?>

  </select>
</div>

<div class="form-outline mb-4">
  <select class="form-select" id="campo-veiculo" name="veiculo" required>
    
    <option disabled>Selecione um veículo</option>

    <?php while($v = mysqli_fetch_assoc($veiculos)){ ?>
      <option value="<?= e($v['codigo']) ?>"
        <?= ($v['codigo'] == ($roteiro['codigoVeiculo'] ?? 0)) ? 'selected' : '' ?>>
        <?= e($v['modelo']) ?>
      </option>
    <?php } ?>

  </select>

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
