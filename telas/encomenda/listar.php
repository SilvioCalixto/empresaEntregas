<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/EncomendaDAO.php');

use Projeto\DAO\EncomendaDAO;

$dao = new EncomendaDAO();

if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'excluir'){
    csrf_verify();
    $resultado = $dao->excluir($_POST['id']);
    flash_set($resultado['ok'] ? 'sucesso' : 'erro', $resultado['mensagem']);
    header("Location: listar.php");
    exit;
}

$result = $dao->listar();
?>
<?php
$titulo = 'Encomendas - CargoTech';
$base = '../../';
$navInterna = true;
require __DIR__ . '/../../includes/head.php';
require __DIR__ . '/../../includes/navbar.php';
?>
<?= flash_render() ?>

<h1>Encomendas</h1>


</table>

<section class="background-radial-gradient py-5 form" style="margin-top: 60px;">

<div class="container">

  <div class="card bg-glass shadow-5-strong p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Encomenda</h2>
      <a href="cadastrar.php" class="btn btn-success">+ Nova Encomenda</a>
    </div>

    <div class="table-responsive">

      <table class="table table-hover align-middle text-center">

        <thead class="table-dark">
          <tr>
          <th>ID</th>
            <th>Descrição</th>
            <th>Peso</th>
            <th>Valor</th>
            <th>Cliente</th>
            <th>Entregador</th>
            <th>Veículo</th>
            <th>Região</th>
            <th>Dia</th>
            <th>Ações</th>
          </tr>
        </thead>

        <tbody>

          <?php while($e = mysqli_fetch_assoc($result)){ ?>
          <tr>
            <td><?= e($e['codigo']) ?></td>
            <td><?= e($e['descricao']) ?></td>
            <td><?= e($e['peso']) ?></td>
            <td><?= e($e['valorDeclarado']) ?></td>

            <td><?= e($e['cliente'] ?? '-') ?></td>
            <td><?= e($e['entregador'] ?? '-') ?></td>
            <td><?= e($e['veiculo'] ?? '-') ?></td>
            <td><?= e($e['regiaoEntrega'] ?? '-') ?></td>
            <td><?= e($e['diaEntrega'] ?? '-') ?></td>

            <td>
              <a href="editar.php?id=<?= e($e['codigo']) ?>" class="btn btn-warning btn-sm">
                ✏️
              </a>
            
              <form method="POST" style="display:inline" onsubmit="return confirm('Tem certeza que deseja excluir?')">
                <?= csrf_field() ?>
                <input type="hidden" name="acao" value="excluir">
                <input type="hidden" name="id" value="<?= e($e['codigo']) ?>">
                <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
              </form>
            </td>
          </tr>
          <?php } ?>

        </tbody>

      </table>

    </div>

  </div>

</div>

</section>

        <?php
require __DIR__ . '/../../includes/footer.php';
?>
