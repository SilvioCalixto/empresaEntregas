<?php
require_once(__DIR__ . '/../../includes/helpers.php');
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
csrf_token();

$erros = [];
if ($_POST) {
    csrf_verify();
    $erros = erros_obrigatorios([
        'nome' => 'Nome', 'email' => 'E-mail', 'mensagem' => 'Mensagem',
    ]);
    if (!$erros && !filter_var(campo('email'), FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail válido.';
    }
    if (!$erros) {
        // Destino fora do código: variável CONTACT_EMAIL ou 'contato_email'
        // no config.php local. Sem destino, nada é fingido como enviado.
        $destino = getenv('CONTACT_EMAIL') ?: null;
        $arquivoConfig = __DIR__ . '/../../config.php';
        if (!$destino && is_file($arquivoConfig)) {
            $config = require $arquivoConfig;
            $destino = $config['contato_email'] ?? null;
        }
        if (!$destino || !filter_var($destino, FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'O canal de contato ainda não está configurado. '
                . 'Tente novamente mais tarde.';
        } else {
            $cabecalhos = [
                'Content-Type: text/plain; charset=UTF-8',
                'Reply-To: ' . campo('email'),
            ];
            if (!empty($_POST['copia'])) {
                $cabecalhos[] = 'Cc: ' . campo('email');
            }
            $corpo = 'Nome: ' . campo('nome') . "\n"
                . 'E-mail: ' . campo('email') . "\n\n"
                . campo('mensagem');
            if (mail($destino, 'Contato pelo site CargoTech', $corpo,
                     implode("\r\n", $cabecalhos))) {
                flash_set('sucesso', 'Mensagem enviada com sucesso!');
                header('Location: contato.php');
                exit;
            }
            $erros[] = 'Não foi possível enviar a mensagem. Tente novamente.';
        }
    }
}
$titulo = 'Entre em Contato - CargoTech';
$base = '../../';
$cssExtra = 'css/contato.css';
require __DIR__ . '/../../includes/head.php';
require __DIR__ . '/../../includes/navbar.php';
?>
<?= render_erros($erros) ?>
<?= flash_render() ?>

  <!-- Section: Design Block -->
<section class="background-radial-gradient overflow-hidden">
    <div class="container px-4 py-5 px-md-5 text-center text-lg-start my-5">
      <div class="row gx-lg-5 align-items-center mb-5">
        <div class="col-lg-6 mb-5 mb-lg-0" style="z-index: 10">
          <h1 class="my-5 display-5 fw-bold ls-tight" style="color: hsl(218, 81%, 95%)">
          Precisa de uma entrega inteligente?<br />
            <span style="color: hsl(218, 81%, 75%)">Fale com a gente</span>
          </h1>
          <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">
          Na CargoTech, acreditamos que uma boa comunicação é o primeiro passo para uma entrega eficiente.
          <br>
          Se você tem dúvidas, precisa de informações ou deseja conhecer melhor nossos serviços, nossa equipe está pronta para te atender com rapidez, clareza e atenção.
          <br>
          Estamos sempre disponíveis para entender sua necessidade e oferecer a melhor solução em logística para produtos tecnológicos, garantindo segurança, agilidade e confiança em cada etapa do processo.
          <br>
          Entre em contato conosco e descubra como podemos facilitar suas entregas com tecnologia e eficiência.
          </p>
        </div>
  
        <div class="col-lg-6 mb-5 mb-lg-0 position-relative">
          <div class="radius-shape-1 position-absolute rounded-circle shadow-5-strong"></div>
          <div class="radius-shape-2 position-absolute shadow-5-strong"></div>
  
          <div class="card bg-glass">
            <div class="card-body px-4 py-5 px-md-5">
              <form method="POST">
                <?= csrf_field() ?>
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="campo-nome" class="form-control" name="nome" value="<?= e(campo('nome')) ?>" />
                  <label class="form-label" for="campo-nome">Nome</label>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="email" id="campo-email" class="form-control" name="email" value="<?= e(campo('email')) ?>" />
                  <label class="form-label" for="campo-email">E-mail</label>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                  <textarea class="form-control" id="campo-mensagem" name="mensagem" rows="4"><?= e(campo('mensagem')) ?></textarea>
                  <label class="form-label" for="campo-mensagem">Mensagem</label>
                </div>
                <div class="form-check d-flex justify-content-left mb-4">
                  <input class="form-check-input me-2" type="checkbox" value="1" id="campo-copia" name="copia" />
                  <label class="form-check-label" for="campo-copia">
                    Gostaria de receber uma cópia do e-mail
                  </label>
                </div>
                <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Enviar</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
        <div class="col-lg- mb-5 mb-lg-0 position-relative">
          <div class="radius-shape-1 position-absolute rounded-circle shadow-5-strong"></div>
          <div class="radius-shape-2 position-absolute shadow-5-strong"></div>
  
          <div class="container mt-5">

<div class="row justify-content-center">

  <div class="col-md-8 text-center mb-4">
    <h2 style="color: #fff;">📍 Nossa Localização</h2>
    <p style="color:#ccc;">
      Estamos localizados em Santo André - SP, atendendo toda a região de São Paulo com eficiência, zelo com seu equipamentos e rapidez.
    </p>
  </div>

  <div>
    <div class="card bg-glass shadow">

      <div class="card-body p-0">

        <iframe
          title="Mapa da localização da CargoTech em Santo André - SP"
          class="mapa"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3654.335916174235!2d-46.510401290104944!3d-23.663942265278266!2m3!1f0!2f0!0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce69cfc315d69f%3A0xd1090b8ed1f1758d!2sAtrium%20Shopping!5e0!3m2!1spt-BR!2sbr!4v1777463459221!5m2!1spt-BR!2sbr"
          allowfullscreen=""
          loading="lazy">
        </iframe>

      </div>

    </div>
  </div>

</div>

</div>

  </section>

       
        <?php
require __DIR__ . '/../../includes/footer.php';
?>
