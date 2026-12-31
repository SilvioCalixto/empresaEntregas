<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/VeiculoDAO.php');

use Projeto\DAO\VeiculoDAO;

$dao = new VeiculoDAO();

// excluir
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
$titulo = 'Veículos - CargoTech';
$base = '../../';
$navInterna = true;
require __DIR__ . '/../../includes/head.php';
require __DIR__ . '/../../includes/navbar.php';
?>
<?= flash_render() ?>
</table>

<section class="background-radial-gradient py-5 form" style="margin-top: 60px;">

<div class="container">

  <div class="card bg-glass shadow-5-strong p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Veículos</h2>
      <a href="cadastrar.php" class="btn btn-success">+ Novo Veículo</a>
    </div>
    <div class="table-responsive">

      <table class="table table-hover align-middle text-center">

        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Modelo</th>
            <th>Ano</th>
            <th>Cor</th>
            <th>Placa</th>
            <th>Ações</th>
        </thead>

        <tbody>

          <?php while($v = mysqli_fetch_assoc($result)){ ?>
          <tr>
            <td><?= e($v['codigo']) ?></td>
            <td><?= e($v['tipo']) ?></td>
            <td><?= e($v['modelo']) ?></td>
            <td><?= e($v['ano']) ?></td>
            <td><?= e($v['cor']) ?></td>
            <td><?= e($v['placa']) ?></td>
            <td>
              <a href="editar.php?id=<?= e($v['codigo']) ?>" class="btn btn-warning btn-sm">
                ✏️
              </a>
              <form method="POST" style="display:inline" onsubmit="return confirm('Tem certeza que deseja excluir?')">
                <?= csrf_field() ?>
                <input type="hidden" name="acao" value="excluir">
                <input type="hidden" name="id" value="<?= e($v['codigo']) ?>">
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
