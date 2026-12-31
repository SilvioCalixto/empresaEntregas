<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/EncomendaDAO.php');
require_once('../../DAO/conexao.php');

use Projeto\DAO\EncomendaDAO;
use Projeto\DAO\Conexao;

$dao = new EncomendaDAO();
$conn = (new Conexao())->conectar();

$id = $_GET['id'];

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
        $ok = $dao->atualizar(
            $id, campo('descricao'),
            str_replace(',', '.', campo('peso')),
            campo('valor') === '' ? 0 : str_replace(',', '.', campo('valor')),
            campo('horario'), campo('situacao'),
            (int) campo('cliente'), (int) campo('roteiro')
        );
        if ($ok) {
            flash_set('sucesso', 'Encomenda atualizada com sucesso!');
            header("Location: listar.php");
            exit;
        }
        $erros[] = 'Não foi possível salvar a encomenda. Tente novamente.';
    }
}

$encomenda = $dao->buscarPorId($id);

$clientes = mysqli_query($conn, "SELECT * FROM cliente");
$roteiros = mysqli_query($conn, "SELECT * FROM roteiroEntrega");
?>
<?php
$titulo = 'Editar Encomenda - CargoTech';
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
          Cadastro de Encomendas<br />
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
                <h4 class="mb-5 text-left"><strong>Editar Encomenda</strong></h4>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-descricao" class="form-control" name="descricao" value="<?= e($encomenda['descricao'] ?? '') ?>"/>
                  <label class="form-label" for="campo-descricao">Descrição: </label>
                </div>
  
                <!-- Password input -->
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="number" id="campo-peso" class="form-control" step="0.01" name="peso" value="<?= e($encomenda['peso'] ?? '') ?>"/>
                  <label class="form-label" for="campo-peso">Peso: </label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="number" id="campo-valor" class="form-control" step="0.01" name="valor" min="0" value="<?= e($encomenda['valorDeclarado'] ?? '') ?>"/>
                  <label class="form-label" for="campo-valor">Valor: </label>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="time" id="campo-horario" class="form-control" step="0.01" name="horario" value="<?= e($encomenda['horarioPrevisto'] ?? '') ?>"/>
                  <label class="form-label" for="campo-horario">Horário: </label>
                </div>
                <div class="form-outline mb-4">
                  <select class="form-select" id="campo-situacao" name="situacao" required>
                    <?php foreach (['Pendente', 'Em trânsito', 'Entregue'] as $situacaoOpcao) { ?>
                      <option value="<?= e($situacaoOpcao) ?>" <?= (($encomenda['situacao'] ?? '') === $situacaoOpcao) ? 'selected' : '' ?>><?= e($situacaoOpcao) ?></option>
                    <?php } ?>
                  </select>
                </div>
                <!-- CLIENTE -->
<div class="form-outline mb-4">
  <select class="form-select" id="campo-cliente" name="cliente" required>
    
    <option disabled>Selecione um cliente</option>

    <?php while($c = mysqli_fetch_assoc($clientes)){ ?>
      <option value="<?= e($c['codigo']) ?>"
        <?= ($c['codigo'] == ($encomenda['codigoCliente'] ?? 0)) ? 'selected' : '' ?>>
        
        <?= e($c['nome']) ?>
      
      </option>
    <?php } ?>

  </select>
</div>

<!-- ROTEIRO -->
<div class="form-outline mb-4">
  <select class="form-select" id="campo-roteiro" name="roteiro" required>
    
    <option disabled>Selecione um roteiro</option>

    <?php while($r = mysqli_fetch_assoc($roteiros)){ ?>
      <option value="<?= e($r['codigo']) ?>"
        <?= ($r['codigo'] == ($encomenda['codigoRoteiroEntrega'] ?? 0)) ? 'selected' : '' ?>>
        
        <?= e($r['regiaoEntrega']) ?> - <?= e($r['diaEntrega']) ?>
      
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
