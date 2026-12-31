<?php
require_once(__DIR__ . '/../../includes/auth.php');
require_once('../../DAO/ClienteDAO.php');
use Projeto\DAO\ClienteDAO;

$clienteDAO = new ClienteDAO();

// EXCLUIR
if($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'excluir'){
    csrf_verify();
    $resultado = $clienteDAO->excluir($_POST['id']);
    flash_set($resultado['ok'] ? 'sucesso' : 'erro', $resultado['mensagem']);
    header("Location: listar.php");
    exit;
}

// LISTAR COM ENDEREÇO
$result = $clienteDAO->listarComEndereco();
?>
<?php
$titulo = 'Clientes - CargoTech';
$base = '../../';
$navInterna = true;
require __DIR__ . '/../../includes/head.php';
require __DIR__ . '/../../includes/navbar.php';
?>
<?= flash_render() ?>
<main>
<section class="background-radial-gradient py-5 form" style="margin-top: 60px;">

<div class="container">

  <div class="card bg-glass shadow-5-strong p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Clientes</h2>
      <a href="cadastrar.php" class="btn btn-success">+ Novo Cliente</a>
    </div>

    <div class="table-responsive">

      <table class="table table-hover align-middle text-center">

        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Telefone</th>
            <th>Endereço</th>
            <th>Ações</th>
          </tr>
        </thead>

        <tbody>

          <?php while($dados = mysqli_fetch_assoc($result)){ ?>
          <tr>
            <td><?= e($dados['codigo']) ?></td>
            <td><?= e($dados['nome']) ?></td>
            <td><?= e($dados['telefone']) ?></td>

            <td>
              <?= e($dados['logradouro']) ?>, <?= e($dados['numero']) ?> - <?= e($dados['bairro']) ?>
            </td>

            <td>
              <a href="editar.php?id=<?= e($dados['codigo']) ?>" class="btn btn-warning btn-sm">
                ✏️
              </a>

              <form method="POST" style="display:inline" onsubmit="return confirm('Tem certeza que deseja excluir?')">
                <?= csrf_field() ?>
                <input type="hidden" name="acao" value="excluir">
                <input type="hidden" name="id" value="<?= e($dados['codigo']) ?>">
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
