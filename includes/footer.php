<?php
// Layout compartilhado: rodapé, script do MDB e fechamento do documento.
// Antes de incluir, a tela pode definir:
//   $scriptExtra HTML de scripts específicos da tela (opcional)
?>
        <!-- Footer -->
        <footer class="text-center text-lg-start bg-body-tertiary text-muted">
    <!-- Section: Links  -->
    <section class="">
      <div class="container text-center text-md-start mt-5">
        <!-- Grid row -->
          </div>
          <!-- Grid column -->
        </div>
        <!-- Grid row -->
      </div>
    </section>
    <!-- Section: Links  -->

    <!-- Copyright -->
    <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
    Desenvolvido por <a class="text-reset fw-bold" href="https://github.com/SilvioCalixto" target="_blank">Silvio Calixto</a> © 2026 Copyright
    </div>
    <!-- Copyright -->
  </footer>
  <!-- Footer -->
<?php if (!empty($scriptExtra)) { ?>
<?= $scriptExtra ?>
<?php } ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>

  </body>
</html>
