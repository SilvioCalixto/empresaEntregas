<?php
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once(__DIR__ . '/includes/helpers.php');
require_once('DAO/UsuarioDAO.php');

use Projeto\DAO\UsuarioDAO;

$dao = new UsuarioDAO();

if($_POST){
  csrf_verify();

  // valida termos
  if(!isset($_POST['termos'])){
      echo "Você precisa aceitar os termos!";
      exit;
  }

  $usuario = $dao->login(
      $_POST['email'],
      $_POST['senha']
  );

  if($usuario){
      session_regenerate_id(true);
      $_SESSION['csrf'] = bin2hex(random_bytes(32)); // rotaciona o token após o login
      $_SESSION['usuario_id'] = $usuario['codigo'] ?? null;
      $_SESSION['usuario'] = $usuario['nome'];

      header("Location:telas/institucional/menu.php");
      exit;
  } else {
      echo "Email ou senha inválidos!";
  }
}
?>

<?php
$titulo = 'CargoTech';
$base = '';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/navbar.php';
?>
<?= flash_render() ?>

  <!-- Section: Design Block -->
<section class="background-radial-gradient overflow-hidden">
  
    <div class="container px-4 py-5 px-md-5 text-center text-lg-start my-5">
      <div class="row gx-lg-5 align-items-center mb-5">
        <div class="col-lg-6 mb-5 mb-lg-0" style="z-index: 10">
          <h1 class="my-5 display-5 fw-bold ls-tight" style="color: hsl(218, 81%, 95%)">
          Tecnologia em movimento<br />
            <span style="color: hsl(218, 81%, 75%)">Segurança em cada entrega</span>
          </h1>
          <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">
          A CargoTech é especialista em logística para produtos tecnológicos, oferecendo entregas rápidas, seguras e com rastreamento inteligente em tempo real.
          <br>
          Sabemos que equipamentos tecnológicos exigem cuidado, precisão e confiança. Por isso, desenvolvemos uma operação focada em segurança, agilidade e controle total das entregas.
          <br>
          Com tecnologia aplicada à logística, garantimos que cada produto chegue ao seu destino com qualidade, eficiência e transparência em todas as etapas.
          <br>
          CargoTech — conectando tecnologia e velocidade em cada entrega.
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
                <h4 class="mb-5 text-left"><strong>Tem uma conta?</strong></h4>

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
  
                <!-- Checkbox -->
                <div class="form-check d-flex justify-content-left mb-4">
                  <input class="form-check-input me-2" type="checkbox" value="" id="form2Example33" checked name="termos"/>
                  <label class="form-check-label" for="form2Example33">
                    Concordo com os <a href="#">termos de uso</a>
                  </label>
                </div>
  
                <!-- Submit button -->

                <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block-mb-4" href="cadastrar.php">Login</button>
                <!-- Register buttons -->
                <div class="text-left">
                  <br>
                  <p>Não tem uma conta? <a href="telas/usuario/cadastrar.php">Cadastre-se </a></p>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

        <?php
require __DIR__ . '/includes/footer.php';
?>
