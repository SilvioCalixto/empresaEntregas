<?php
require_once(__DIR__ . '/../../includes/auth.php');
?>
<?php
$titulo = 'Bem-Vindo - CargoTech';
$base = '../../';
$cssExtra = 'css/menu.css';
$navInterna = true;
$mostrarSair = true;
require __DIR__ . '/../../includes/head.php';
require __DIR__ . '/../../includes/navbar.php';
?>

      <div class="container min-vh-100 cartao py-5">
  <div class="row gx-lg-5 d-flex align-items-center text-white">

    <!-- TEXTO -->
    <div class="col-12 col-md-6 mb-5 mb-md-0 d-flex align-items-center">
      <div class="animation-delay fade text-center text-md-start">

        <h1 class="mb-4 opacity-90">
          Oferta Exclusiva!
        </h1>

        <h5 class="mb-4 opacity-80">
          Mais que entregas — uma experiência completa em tecnologia, crédito e vantagens.
        </h5>

        <p class="mb-4 opacity-70">
          O Cartão CargoTech foi criado para oferecer mais controle, vantagens exclusivas e uma experiência completa aos nossos clientes.
          <br><br>
          Acompanhe suas entregas em tempo real e tenha acesso prioritário aos serviços.
          <br><br>
          Funciona como solução de crédito com vantagens em grandes varejistas.
          <br><br>
          Benefícios exclusivos como descontos em cinemas e parceiros.
        </p>

        <a class="btn btn-white btn-rounded btn-lg me-2 mb-2">
          Peça Agora
        </a>

        <a class="btn btn-outline-white btn-rounded btn-lg mb-2">
          Saiba Mais
        </a>

      </div>
    </div>

    <!-- CARD -->
    <div class="col-12 col-md-5 offset-md-1 mb-4 position-relative text-center">

      <!-- FORMAS (opcional, pode remover se quiser) -->
      <div id="shape-1" class="position-absolute rounded-circle shadow-5-strong"></div>
      <div id="shape-2" class="position-absolute shadow-5-strong"></div>

      <!-- CARTÃO -->
      <div id="card-custom" class="card shadow-6 rounded-6 card-custom mx-auto" style="max-width: 350px;">

        <div class="card-body p-4">
          <h4>
            <strong>Membro</strong> <span class="fw-light">CargoTech</span>
          </h4>
        </div>

        <div class="card-footer px-4 border-0">

          <img
            id="chip"
            class="mb-4"
            src="https://ascensus-youtube-projects.mdbgo.io/img/chip.png"
            alt="chip"
          />

          <h6 class="mb-4">4981 5678 9012 3456</h6>

          <p class="mb-1">John Dorian</p>
          <p>12/30</p>

        </div>
      </div>

    </div>

  </div>
</div>

        <?php
$scriptExtra = '<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>'
    . '<script>VanillaTilt.init(document.querySelectorAll(".card-custom"), {max: 25, speed: 400});</script>';
require __DIR__ . '/../../includes/footer.php';
?>
