<?php
$titulo = 'Quem Somos? - CargoTechs';
$base = '../../';
require __DIR__ . '/../../includes/head.php';
require __DIR__ . '/../../includes/navbar.php';
?>

  <!-- Section: Design Block -->
<section class="background-radial-gradient overflow-hidden">
    <style>
      .carousel-inner img {
        border-radius: 15px;
      }

      #carouselExampleInterval {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

    </style>
  
    <div class="container px-4 py-5 px-md-5 text-center text-lg-start my-5">
      <div class="row gx-lg-5 align-items-center mb-5">
        <div class="col-lg-6 mb-5 mb-lg-0" style="z-index: 10">
          <h1 class="my-5 display-5 fw-bold ls-tight" style="color: hsl(218, 81%, 95%)">
            Por que a<br />
            <span style="color: hsl(218, 81%, 75%)">CargoTech ?</span>
          </h1>
          <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">
      
            Escolher a CargoTech é optar por segurança, agilidade e tecnologia em cada entrega.
            <br>
            Somos especializados no transporte de produtos tecnológicos, entendendo a importância e o valor de cada             item. Por isso, trabalhamos com processos organizados, rastreamento inteligente e um sistema eficiente            que garante controle total das entregas.
            <br>
            Nosso diferencial está na combinação entre logística e tecnologia, proporcionando mais confiabilidade,            transparência e rapidez em todas as etapas.
            <br>
            Na CargoTech, sua entrega não é apenas transportada — ela é tratada com prioridade.
          </p>
        </div>
  
        <div class="col-lg-6 mb-5 mb-lg-0 position-relative">
          <div class="radius-shape-1 position-absolute rounded-circle shadow-5-strong"></div>
          <div class="radius-shape-2 position-absolute shadow-5-strong"></div>

          <div class="row">
            <div id="carouselExampleInterval" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init>
              <div class="carousel-inner">
                <div class="carousel-item active" data-mdb-interval="2000">
                  <img loading="lazy" src="../../img/1.png" class="d-block w-100" alt="homem segurando uma caixa de papelão"/>
                </div>
                <div class="carousel-item" data-mdb-interval="2000">
                  <img loading="lazy" src="../../img/3.png" class="d-block w-100" alt="Homens com caixas de papelão"/>
                </div>
                <div class="carousel-item">
                  <img loading="lazy" src="../../img/4.png" class="d-block w-100" alt="Caixas de papelão"/>
                </div>
                <div class="carousel-item">
                  <img loading="lazy" src="../../img/6.png" class="d-block w-100" alt="homem com caneta anotando as informações das caixas de papelão"/>
                </div>
              </div>
              <button class="carousel-control-prev" data-mdb-target="#carouselExampleInterval" type="button" data-mdb-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next" data-mdb-target="#carouselExampleInterval" type="button" data-mdb-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>
          </div>

            </div>
          </div>
        </div>
      </div>
    </div>
    
  <br>
  <div class="container pb-5" style="z-index: 10">
  <div class="row text-center mt-4">
    <div class="col-md-4 pb-5">
      <h4 style="color: hsl(218, 81%, 95%)">Segurança</h4>
      <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">Proteção total para produtos tecnológicos de alto valor.</p>
    </div>

    <div class="col-md-4" >
      <h4 style="color: hsl(218, 81%, 95%)">Agilidade</h4>
      <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">Entregas rápidas com rotas otimizadas.</p>
    </div>

    <div class="col-md-4" >
      <h4 style="color: hsl(218, 81%, 95%)">Tecnologia</h4>
      <p class="mb-4 opacity-70" style="color: hsl(218, 81%, 85%)">Rastreamento e controle inteligente em tempo real.</p>
    </div>
  
    </div>
    
    <div class="row">
      <div class="col-md" >
        <h2><span style="color: hsl(218, 81%, 75%)">Foco Tecnológico</span></h2>
       
        <p style="color: hsl(218, 81%, 95%)">Focada exclusivamente no transporte de produtos tecnológicos, garantindo um cuidado diferenciado para itens de alto valor como equipamentos eletrônicos em geral.
        <br>
        Nossa operação é pensada para minimizar riscos e garantir que cada produto chegue com segurança e integridade ao destino.</p>
      </div>
      <div class="col-md">
      <h2><span style="color: hsl(218, 81%, 75%)">Eficiência Logística</span></h2>

        <p style="color: hsl(218, 81%, 95%)">Utilizamos processos organizados e rotas otimizadas para garantir entregas rápidas e eficientes. Nosso sistema permite acompanhar cada etapa da entrega, trazendo mais controle e previsibilidade.
        <br>
        Com isso, conseguimos reduzir atrasos e melhorar a experiência do cliente.</p>
      </div>
      <div class="col-md">
      <h2><span style="color: hsl(218, 81%, 75%)">Inovação e Controle</span></h2>

        <p style="color: hsl(218, 81%, 95%)">A tecnologia está no centro da nossa operação. Oferecemos rastreamento inteligente e gerenciamento completo das entregas, proporcionando transparência e confiança em todo o processo.
        <br>
        Na CargoTech, cada entrega é monitorada para garantir qualidade e eficiência.</p>
      </div>
    </div>
  </div>
  </section>
        <?php
require __DIR__ . '/../../includes/footer.php';
?>
