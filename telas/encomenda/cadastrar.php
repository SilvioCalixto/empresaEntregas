<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/EncomendaDAO.php');
require_once('../../DAO/conexao.php');

use Projeto\DAO\EncomendaDAO;
use Projeto\DAO\Conexao;

$dao = new EncomendaDAO();
$conn = (new Conexao())->conectar();

$erros = [];
if($_POST){
    csrf_verify();
    $erros = erros_obrigatorios([
        'descricao' => 'Descrição', 'peso' => 'Peso', 'horario' => 'Horário',
        'situacao' => 'Situação', 'cliente' => 'Cliente', 'roteiro' => 'Roteiro',
    ]);
    if (!$erros && (!is_numeric(str_replace(',', '.', campo('peso'))) || (float) str_replace(',', '.', campo('peso')) <= 0)) {
        $erros[] = 'Informe um peso válido, maior que zero.';
    }
    if (!$erros && campo('valor') !== '' && (!is_numeric(str_replace(',', '.', campo('valor'))) || (float) str_replace(',', '.', campo('valor')) < 0)) {
        $erros[] = 'Informe um valor válido, maior ou igual a zero.';
    }
    if (!$erros && !in_array(campo('situacao'), ['Pendente', 'Em trânsito', 'Entregue'], true)) {
        $erros[] = 'Selecione uma situação válida.';
    }
    if (!$erros) {
        $ok = $dao->inserir(
            campo('descricao'),
            str_replace(',', '.', campo('peso')),
            campo('valor') === '' ? 0 : str_replace(',', '.', campo('valor')),
            campo('horario'), campo('situacao'),
            (int) campo('cliente'), (int) campo('roteiro')
        );
        if ($ok) {
            flash_set('sucesso', 'Encomenda cadastrada com sucesso!');
            header("Location: listar.php");
            exit;
        }
        $erros[] = 'Não foi possível salvar a encomenda. Tente novamente.';
    }
}

$clientes = mysqli_query($conn, "SELECT * FROM cliente");
$roteiros = mysqli_query($conn, "SELECT * FROM roteiroEntrega");
?>
<?php
$titulo = 'Cadastrar Encomenda - CargoTech';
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
          Cadastro de Encomenda<br />
            <span style="color: hsl(218, 81%, 75%)">rápido e simples</span>
          </h1>
          <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">
            Registre novas encomendas de forma simples e organizada.<br><br>
          
            Preencha as informações necessárias para garantir o controle
            completo da entrega, desde o envio até a finalização.<br><br>
        
            Com poucos dados, você já pode acompanhar o status
            e manter sua operação sempre atualizada.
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
                <h4 class="mb-5 text-left"><strong>Especificações da Encomenda:</strong></h4>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-descricao" class="form-control" name="descricao"/>
                  <label class="form-label" for="campo-descricao">Descrição: </label>
                </div>

                <!-- Email input -->
                <div data-mdb-input-init class="form-outline mb-4">
                    
                    <input type="number" step="0.01" id="campo-peso" class="form-control" name="peso"/>
                    <label class="form-label" for="campo-peso">Peso: </label>
                </div>
  
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="number" step="0.01" min="0" id="valor" class="form-control" name="valor"/>
                  <label class="form-label" for="valor">Valor declarado (R$): </label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="time" id="campo-horario" class="form-control" name="horario"/>
                  <label class="form-label" for="campo-horario">Horário: </label>
                </div>

                <div class="form-outline mb-4">
                  <select class="form-select" id="campo-situacao" name="situacao" required>
                    <option value="Pendente" selected>Pendente</option>
                    <option value="Em trânsito">Em trânsito</option>
                    <option value="Entregue">Entregue</option>
                  </select>
                </div>


                <!-- CLIENTE -->
<div class="form-outline mb-4">
  <select class="form-select" id="campo-cliente" name="cliente" required>
    
    <option selected disabled>Selecione um cliente</option>

    <?php while($c = mysqli_fetch_assoc($clientes)){ ?>
      <option value="<?= e($c['codigo']) ?>">
        <?= e($c['nome']) ?>
      </option>
    <?php } ?>

  </select>
</div>

<!-- ROTEIRO -->
<div class="form-outline mb-4">
  <select class="form-select" id="campo-roteiro" name="roteiro" required>
    
    <option selected disabled>Selecione um roteiro</option>

    <?php while($r = mysqli_fetch_assoc($roteiros)){ ?>
      <option value="<?= e($r['codigo']) ?>">
        <?= e($r['regiaoEntrega']) ?> - <?= e($r['diaEntrega']) ?>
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
