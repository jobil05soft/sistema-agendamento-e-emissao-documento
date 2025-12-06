<body class="service-details-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="?a=inicio" class="logo d-flex align-items-center me-auto">
        <img src="assets/img/logo.png" alt="">
        <h1 class="sitename">Agendamento</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="?a=inicio" class="">Home</a></li>
          <li><a href="?a=lista_servicos" class="active">Serviços</a></li>

          <!-- verifica se existe cliente na sessao -->
          <?php if (\core\classes\Store::clienteLogado()): ?>

            <li><a href="?a=perfil"><i class="fas fa-user"></i> <?= $_SESSION['usuario'] ?></a></li>
            <li><a href="?a=logout" class="nav-item"><i class="fas fa-sign-out-alt text-dark"></i>Logout</a></li>

          <?php else: ?>

            <li><a href="?a=login" class="nav-item">Login</a></li>
            <li><a href="?a=novo_cliente" class="nav-item">Criar conta</a></li>

          <?php endif; ?>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="?a=pagina_agendamento">Agendar</a>

    </div>
  </header>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Detalhe do Serviço</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="?a=inicio">Inicio</a></li>
            <li class="current">Detalhe do Serviço</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Service Details Section -->
    <section id="service-details" class="service-details section">

      <div class="container">

        <div class="row gy-5">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">


            <div class="service-box">
              <h4>Opções</h4>
              <div class="download-catalog">
                <a href="?a=pagina_agendamento"><i class="bi bi-filetype-pdf"></i><span>Agendamento</span></a>
                <a href="?a=verificacao_emissao"><i class="bi bi-file-earmark-word"></i><span>Emissão</span></a>
              </div>
            </div><!-- End Services List -->

            <div class="help-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-headset help-icon"></i>
              <h4>Tens uma Questão?</h4>
              <p class="d-flex align-items-center mt-2 mb-0"><i class="bi bi-telephone me-2"></i> <span>+244 987 654 321</span></p>
              <p class="d-flex align-items-center mt-1 mb-0"><i class="bi bi-envelope me-2"></i> <a href="mailto:contact@example.com">contact@example.com</a></p>
            </div>

          </div>

          <div class="col-lg-8 ps-lg-5" data-aos="fade-up" data-aos-delay="200">
            <img src="assets/img/services.jpg" alt="" class="img-fluid services-img">
            <h3><?= $servico->designacao ?></h3>
            <p> <?= $servico->fins ?> </p>
          </div>

        </div>

      </div>

    </section><!-- /Service Details Section -->

  </main>