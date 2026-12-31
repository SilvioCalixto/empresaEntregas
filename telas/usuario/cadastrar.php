<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
require_once(__DIR__ . '/../../includes/helpers.php');
require_once('../../DAO/UsuarioDAO.php');

use Projeto\DAO\UsuarioDAO;

$dao = new UsuarioDAO();

$erros = [];
if($_POST){
    csrf_verify();
    $erros = erros_obrigatorios(['nome' => 'Nome', 'email' => 'E-mail', 'senha' => 'Senha']);
    if (!$erros && !filter_var(campo('email'), FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail válido.';
    }
    if (!$erros && strlen($_POST['senha']) < 8) {
        $erros[] = 'A senha deve ter pelo menos 8 caracteres.';
    }
    if (!$erros && $dao->buscarPorEmail(campo('email'))) {
        $erros[] = 'Este e-mail já está cadastrado. Faça login ou use outro e-mail.';
    }
    if (!$erros) {
        if ($dao->cadastrar(campo('nome'), campo('email'), $_POST['senha'])) {
            flash_set('sucesso', 'Usuário cadastrado! Faça login para entrar.');
            header("Location: ../../index.php");
            exit;
        }
        $erros[] = 'Não foi possível cadastrar. Este e-mail pode já estar em uso.';
    }
}
?>
    <?php
$titulo = 'Cadastre-se - CargoTech';
$base = '../../';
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
          Crie sua conta<br />
            <span style="color: hsl(218, 81%, 75%)">é gratuito</span>
          </h1>
          <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">
            Tenha controle total das suas entregas com segurança, rapidez e tecnologia.
            <br>
            Ao se cadastrar, você poderá acompanhar encomendas em tempo real, gerenciar pedidos e acessar todos os recursos da plataforma de forma simples e eficiente.
            <br>
            Dê o primeiro passo para uma logística mais inteligente.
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
                <h4 class="mb-5 text-left"><strong>Cadastrar Usuário:</strong></h4>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example4" class="form-control" name="nome"/>
                  <label class="form-label" for="form3Example4">Nome: </label>
                </div>

                <!-- Email input -->
                <div data-mdb-input-init class="form-outline mb-4">
                    
                    <input type="email" id="form3Example3" class="form-control" name="email"/>
                    <label class="form-label" for="form3Example3">E-mail: </label>
                </div>
  
                <!-- Password input -->
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="password" id="form3Example4" class="form-control" name="senha"/>
                  <label class="form-label" for="form3Example4">Senha: </label>
                </div>
  
                <!-- Submit button -->

                <button data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block-mb-4">Cadastrar</button>
                <!-- Register buttons -->
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


        <?php
$scriptExtra = '<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>'
    . '<script>VanillaTilt.init(document.querySelectorAll(".card-custom"), {max: 25, speed: 400});</script>';
require __DIR__ . '/../../includes/footer.php';
?>
