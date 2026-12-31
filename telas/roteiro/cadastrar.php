<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/RoteiroDAO.php');
require_once('../../DAO/conexao.php');

use Projeto\DAO\RoteiroEntregaDAO;
use Projeto\DAO\Conexao;

$dao = new RoteiroEntregaDAO();
$conn = (new Conexao())->conectar();

$erros = [];
if($_POST){
    csrf_verify();
    $erros = erros_obrigatorios([
        'regiao' => 'Região', 'dia' => 'Dia',
        'entregador' => 'Entregador', 'veiculo' => 'Veículo',
    ]);
    if (!$erros) {
        $ok = $dao->inserir(
            campo('regiao'), campo('dia'),
            (int) campo('entregador'), (int) campo('veiculo')
        );
        if ($ok) {
            flash_set('sucesso', 'Roteiro cadastrado com sucesso!');
            header("Location: listar.php");
            exit;
        }
        $erros[] = 'Não foi possível salvar o roteiro. Tente novamente.';
    }
}

// buscar entregadores
$entregadores = mysqli_query($conn, "SELECT * FROM entregador");

// buscar veículos
$veiculos = mysqli_query($conn, "SELECT * FROM veiculo");
?>
<?php
$titulo = 'CargoTech - Cadastrar Roteiro';
$base = '../../';
$navInterna = true;
require __DIR__ . '/../../includes/head.php';
require __DIR__ . '/../../includes/navbar.php';
?>
<?= render_erros($erros) ?>
<?= flash_render() ?>
  
</form>
<section class="background-radial-gradient overflow-hidden">
    <div class="container px-4 py-5 px-md-5 text-center text-lg-start my-5">
      <div class="row gx-lg-5 align-items-center mb-5">
        <div class="col-lg-6 mb-5 mb-lg-0" style="z-index: 10">
          <h1 class="my-5 display-5 fw-bold ls-tight" style="color: hsl(218, 81%, 95%)">
          Cadastro de Roteiros<br />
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
                <h4 class="mb-5 text-left"><strong>Dados do Rota:</strong></h4>

                <!-- Email input -->
                <div data-mdb-input-init class="form-outline mb-4">
                    
                    <input type="text" id="campo-regiao" class="form-control" name="regiao"/>
                    <label class="form-label" for="campo-regiao">Região: </label>
                </div>
  
                <!-- Password input -->
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-dia" class="form-control" name="dia"/>
                  <label class="form-label" for="campo-dia">Dia: </label>
                </div>

                <div class="form-outline mb-4">
  <select class="form-select" id="campo-entregador" name="entregador" required>
    
    <option selected disabled>Selecione um entregador</option>

    <?php while($e = mysqli_fetch_assoc($entregadores)){ ?>
      <option value="<?= e($e['codigo']) ?>">
        <?= e($e['nome']) ?>
      </option>
    <?php } ?>

  </select>
</div>

<div class="form-outline mb-4">
  <select class="form-select" id="campo-veiculo" name="veiculo" required>
    
    <option selected disabled>Selecione um veículo</option>

    <?php while($v = mysqli_fetch_assoc($veiculos)){ ?>
      <option value="<?= e($v['codigo']) ?>">
        <?= e($v['modelo']) ?>
      </option>
    <?php } ?>

  </select>
</div>

                <button data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block-mb-4" >Cadastrar</button>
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
