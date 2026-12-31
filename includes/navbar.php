<?php
// Layout compartilhado: barra de navegação.
// Antes de incluir, a tela define:
//   $base        prefixo até a raiz do projeto ('' no index, '../../' nas telas)
//   $navInterna  true nas telas logadas (mostra Menu e as entidades)
//   $mostrarSair true só no menu (link Sair com o nome do usuário)
$base = $base ?? '';
$navInterna = $navInterna ?? false;
$mostrarSair = $mostrarSair ?? false;
?>
    <header>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg bg-body fixed-top">
          <div class="container-fluid">
            <button
              class="navbar-toggler"
              type="button"
              data-mdb-toggle="collapse"
              data-mdb-target="#navbarExample01"
              aria-controls="navbarExample01"
              aria-expanded="false"
              aria-label="Toggle navigation"
              >
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse " id="navbarExample01">
            <a href="<?= $base ?>index.php"><img src="<?= $base ?>img/logo.png" class="mx-auto d-block text-center" width="200px" alt="CargoTech"></a>
              <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item active">
                  <a class="nav-link" aria-current="page" href="<?= $base ?>index.php">Início</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link " href="<?= $base ?>telas/institucional/sobre.php">Quem Somos</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= $base ?>telas/institucional/contato.php">Contato</a>
                </li>
<?php if ($navInterna) { ?>
                <li class="nav-item">
                  <a class="nav-link" href="<?= $base ?>telas/institucional/menu.php"> Menu</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= $base ?>telas/cliente/listar.php">Cliente</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= $base ?>telas/encomenda/listar.php">Encomenda</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= $base ?>telas/entregador/listar.php">Entregador</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= $base ?>telas/veiculo/listar.php">Veículo</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?= $base ?>telas/roteiro/listar.php">Roteiro</a>
                </li>
<?php } ?>
<?php if ($mostrarSair) { ?>
                <li class="nav-item">
                  <a class="nav-link" href="<?= $base ?>telas/institucional/logout.php">Sair (<?= e($_SESSION['usuario'] ?? '') ?>)</a>
                </li>
<?php } ?>
              </ul>
            </div>
            <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-link btn-floating mx-1">
                    <i class="fab fa-facebook-f"></i>
                  </button>

                  <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-link btn-floating mx-1">
                    <i class="fab fa-google"></i>
                  </button>

                  <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-link btn-floating mx-1">
                    <i class="fab fa-twitter"></i>
                  </button>

                  <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-link btn-floating mx-1">
                    <i class="fab fa-github"></i>
                  </button>
          </div>
        </nav>
        <!-- Navbar -->
      </header>
