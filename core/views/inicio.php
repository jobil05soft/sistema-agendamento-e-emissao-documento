<style>
  .img {
    width: 100% !important;
    height: 90% !important;
  }
</style>
<main class="main">

  <!-- Hero Section -->
  <section id="hero" class="hero section">
    <div class="hero-bg">

    </div>
    <div class="container text-center">
      <div class="d-flex flex-column justify-content-center align-items-center">
        <h1 data-aos="fade-up">Bem-Vindo ao <span>Sistema de Agendamento</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">Faz o seu agendamento de maneira fácil e rápida<br></p>
        <div class="d-flex" data-aos="fade-up" data-aos-delay="200">
          <a href="?a=pagina_agendamento" class="btn-get-started">Iniciar</a>

          <a href="<?= BASE_URL ?>/assets/videos/filme.mp4"
            class="glightbox btn-watch-video d-flex align-items-center"
            data-type="video"
            data-source="local"
            data-width="900"
            data-height="506">
            <i class="bi bi-play-circle"></i><span>Como Agendar</span>
          </a>


        </div>

        <img src="<?= BASE_URL ?>/assets/img/hero-services-img.webp" class="img-fluid hero-img" alt="" data-aos="zoom-out"
          data-aos-delay="300">
      </div>
    </div>

  </section><!-- /Hero Section -->

  <!-- Featured Services Section -->
  <section id="featured-services" class="featured-services section light-background">

    <div class="container">

      <div class="row gy-4 offset-1">

        <div class="col-xl-6 col-lg-6" data-aos="fade-up" data-aos-delay="200">
          <div class="service-item d-flex">
            <div class="icon flex-shrink-0"><i class="bi bi-card-checklist"></i></div>
            <div>
              <h4 class="title"><a href="?a=pagina_agendamento" class="stretched-link">Agendamento</a></h4>
              <p class="description">Nosso sistema permite que você configure e acompanhe agendamentos de forma
                prática e eficiente</p>
            </div>
          </div>
        </div><!-- End Service Item -->



        <div class="col-xl-6 col-lg-6" data-aos="fade-up" data-aos-delay="100">
          <div class="service-item d-flex">
            <div class="icon flex-shrink-0"><i class="bi bi-briefcase"></i></div>
            <div>
              <h4 class="title"><a href="?a=verificacao_emissao" class="stretched-link">Emisão de Documentos</a></h4>
              <p class="description">Clica aqui para emitir certos documentos de forma rápida e segura</p>
            </div>
          </div>
        </div>
        <!-- End Service Item -->

      </div>

    </div>

  </section><!-- /Featured Services Section -->

  <!-- About Section -->
  <section id="about" class="about section">

    <div class="container">

      <div class="row gy-4">

        <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
          <p class="who-we-are">Quem Nós Somos</p>
          <h3>Repartição Fiscal do distrito do Golf</h3>
          <h5 class="title primary-color"><strong>Introdução</strong></h5>
          <p class="fst-italic" style="text-align:justify;">
            A RFG - Repartição Fiscal do distrito do Golf,
            pertecente ao
            Ministério da Administração Pública e Segurança Social (MAPTSS), está localizado no Golf 2,
            Av. Pedro de Castro Van-Dúnem Loy - Golf 1.
          </p>
          <ul>
            <p class="mb-4">
              A Repartição, tem como actividade principal a Administração, fiscalização e arrecadação de tributos, além de orientar os impostos sobre obrigações fiscais e aplicar a legislação tributária.</p>
            </p>
            <li><i class="bi bi-check-circle"></i> <span> Funcionarios Qualificados </span></li>
            <li><i class="bi bi-check-circle"></i> <span> Equipa Empenhada Nos Serviços</span></li>
          </ul>
          <a href="?a=lista_servicos" class="read-more"><span>Ver Serviços</span><i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="col-lg-6 about-images" data-aos="fade-up" data-aos-delay="200">
          <div class="row gy-4">
            <div class="col-lg-6">
              <img src="assets/img/director1.jpg" class="img-fluid" alt="">
            </div>
            <div class="col-lg-6">
              <img src="assets/img/director.png" class="img-fluid" alt="">
            </div>
            <div class="col-lg-6">
              <img src="assets/img/about-company-3.jpg" class="img-fluid" alt="">
            </div>
            <div class="col-lg-6">
              <img src="assets/img/people.jpg" class="img-fluid" style="height: 100%;" alt="">
            </div>
          </div>

        </div>

      </div>

    </div>
  </section><!-- /About Section -->

  <!-- Clients Section -->
  <section id="clients" class="clients section">

    <div class="container" data-aos="fade-up">

      <div class="row gy-4">

        <div class="col-xl-2 col-md-3 col-6 client-logo">
          <img src="assets/img/clients/client-1.jpeg" class="img-fluid" alt="">
        </div><!-- End Client Item -->

        <div class="col-xl-2 col-md-3 col-6 client-logo">
          <img src="assets/img/clients/client-2.jpeg" class="img-fluid" alt="">
        </div><!-- End Client Item -->

        <div class="col-xl-2 col-md-3 col-6 client-logo">
          <img src="assets/img/clients/client-3.jpeg" class="img-fluid" alt="">
        </div><!-- End Client Item -->

        <div class="col-xl-2 col-md-3 col-6 client-logo">
          <img src="assets/img/clients/client-4.jpeg" class="img-fluid" alt="">
        </div><!-- End Client Item -->

        <div class="col-xl-2 col-md-3 col-6 client-logo">
          <img src="assets/img/clients/client-5.jpeg" class="img-fluid" alt="">
        </div><!-- End Client Item -->

        <div class="col-xl-2 col-md-3 col-6 client-logo">
          <img src="assets/img/clients/client-1.jpeg" class="img-fluid" alt="">
        </div><!-- End Client Item -->

      </div>

    </div>

  </section><!-- /Clients Section -->

  <!-- Features Details Section -->
  <section id="features-details" class="features-details section">

    <div class="container">

      <div class="row gy-4 justify-content-between features-item">

        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
          <img src="assets/img/features-1.jpg" class="img-fluid img" alt="">
        </div>

        <div class="col-lg-5 d-flex align-items-center" data-aos="fade-up" data-aos-delay="200">
          <div class="content">
            <h3>Serviço de Agendamento</h3>
            <p>
              É o processo de organizar e planejar atividades ou compromissos com base em datas e horários
              específicos. <br><br> Com funcionalidades modernas, oferecemos uma experiência intuitiva para serviços
              de forma profissional e sem complicações.
            </p>
            <a href="?a=pagina_agendamento" class="btn more-btn">Iniciar</a>
          </div>
        </div>

      </div><!-- Features Item -->

      <div class="row gy-4 justify-content-between features-item">

        <div class="col-lg-5 d-flex align-items-center order-2 order-lg-1" data-aos="fade-up" data-aos-delay="100">

          <div class="content">
            <h3>Emissão de documentos</h3>
            <p>
              É o processo de gerar e disponibilizar documentos oficiais ou personalizados de forma automatizada e
              segura. Nosso sistema facilita:
            </p>
            <ul>
              <li><i class="bi bi-easel flex-shrink-0"></i> A crição</li>
              <li><i class="bi bi-patch-check flex-shrink-0"></i> O armazenamento</li>
              <li><i class="bi bi-brightness-high flex-shrink-0"></i> A entrega de documentos</li>
            </ul>
            <p></p>
            <a href="?a=emitir" class="btn more-btn">Iniciar</a>
          </div>

        </div>

        <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="200">
          <img src="assets/img/features-2.png" class="img-fluid img" alt="">
        </div>

      </div><!-- Features Item -->

    </div>

  </section><!-- /Features Details Section -->

  <!-- Services Section -->
  <section id="services" class="services section light-background">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Serviços</h2>
      <p>Nossos serviços que podem ser emitidos seus documentos bem como agendar</p>
    </div><!-- End Section Title -->

    <div class="container">

      <div class="row g-5">
        <?php if (empty($servicos)): ?>
          <div class="alert alert-info mt-0 text-center" data-aos="fade-up">
            Nenhum serviço disponível encontrado
          </div>
        <?php else: ?>
          <?php
          // Limitar os serviços aos três primeiros
          $servicos = array_slice($servicos, 0, 4);
          foreach ($servicos as $servico):
          ?>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
              <div class="service-item item-cyan position-relative">
                <i class="bi bi-activity icon"></i>
                <div>
                  <h3><?= htmlspecialchars($servico->designacao, ENT_QUOTES, 'UTF-8') ?> - <span style="font-size:medium;"><?= $servico->fins ?></span></h3>
                  <a href="?a=detalhe_servico&id=<?= \core\classes\Store::aesEncriptar($servico->id_servico) ?>" class="read-more stretched-link">
                    Learn More <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Service Item -->
          <?php endforeach; ?>
        <?php endif; ?>
      </div>



    </div>

  </section><!-- /Services Section -->



  <!-- Faq Section -->
  <section id="faq" class="faq section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Perguntas Frequentes</h2>
    </div><!-- End Section Title -->

    <div class="container">

      <div class="row justify-content-center">

        <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">

          <div class="faq-container">

            <div class="faq-item faq-active">
              <h3>Como fazer um agendamento apartir do sistema de agendamento?</h3>
              <div class="faq-content">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Id consequuntur quia alias deserunt maxime inventore at? Officiis eveniet soluta, mollitia ullam consequatur commodi quam sint omnis accusamus dolor facere illo?</p>
              </div>
              <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

            <div class="faq-item">
              <h3>Quias são os requisitos necessários para a emissão de documentos?</h3>
              <div class="faq-content">
                <p>Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet
                  id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque
                  elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.</p>
              </div>
              <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

            <div class="faq-item">
              <h3>Como emitir um documento apartir do sistema de agendamento?</h3>
              <div class="faq-content">
                <p>Eleifend mi in nulla posuere sollicitudin aliquam ultrices sagittis orci. Faucibus pulvinar
                  elementum integer enim. Sem nulla pharetra diam sit amet nisl suscipit. Rutrum tellus pellentesque
                  eu tincidunt. Lectus urna duis convallis convallis tellus. Urna molestie at elementum eu facilisis
                  sed odio morbi quis</p>
              </div>
              <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

            <div class="faq-item">
              <h3>Como acompanhar o status do meu agendamento?</h3>
              <div class="faq-content">
                <p>Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet
                  id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque
                  elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.</p>
              </div>
              <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

            <div class="faq-item">
              <h3>Como criar uma conta de usuário?</h3>
              <div class="faq-content">
                <p>Molestie a iaculis at erat pellentesque adipiscing commodo. Dignissim suspendisse in est ante in.
                  Nunc vel risus commodo viverra maecenas accumsan. Sit amet nisl suscipit adipiscing bibendum est.
                  Purus gravida quis blandit turpis cursus in</p>
              </div>
              <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

            <div class="faq-item">
              <h3>Para que serve a conta de usuário?</h3>
              <div class="faq-content">
                <p>Enim ea facilis quaerat voluptas quidem et dolorem. Quis et consequatur non sed in suscipit sequi.
                  Distinctio ipsam dolore et.</p>
              </div>
              <i class="faq-toggle bi bi-chevron-right"></i>
            </div><!-- End Faq item-->

          </div>

        </div><!-- End Faq Column-->

      </div>

    </div>

  </section><!-- /Faq Section -->

  <!-- Testimonials Section -->
  <section id="testimonials" class="testimonials section light-background">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Testemunhos</h2>
      <p>O que eles dizem sobre o funcionamento do Sistema</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

      <div class="swiper init-swiper">
        <script type="application/json" class="swiper-config">
          {
            "loop": true,
            "speed": 600,
            "autoplay": {
              "delay": 5000
            },
            "slidesPerView": "auto",
            "pagination": {
              "el": ".swiper-pagination",
              "type": "bullets",
              "clickable": true
            },
            "breakpoints": {
              "320": {
                "slidesPerView": 1,
                "spaceBetween": 40
              },
              "1200": {
                "slidesPerView": 3,
                "spaceBetween": 1
              }
            }
          }
        </script>
        <div class="swiper-wrapper">

          <div class="swiper-slide">
            <div class="testimonial-item">
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                  class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>
                Quem diria que agora, os serviços da repartição estão mais simplificado &Amacr;.
              </p>
              <div class="profile mt-auto">
                <img src="assets/img/testimonials/testimonials-1.jpg" class="testimonial-img" alt="">
                <h3>Telmo Kuaia</h3>
                <h4>Utente &amp; </h4>
              </div>
            </div>
          </div><!-- End testimonial item -->

          <div class="swiper-slide">
            <div class="testimonial-item">
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                  class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>
                Graça a Deus conseguiram implementar o serviço online, com fim de reduzir stress <i class="mdi mdi-sticker-emoji:"></i>.
              </p>
              <div class="profile mt-auto">
                <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
                <h3>Leondina Joaquim</h3>
                <h4>Utente</h4>
              </div>
            </div>
          </div><!-- End testimonial item -->

          <div class="swiper-slide">
            <div class="testimonial-item">
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                  class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>
                Sistema muito simples e interativo, agora posso trarar os meu documento mais rapido sem sair de casa.
              </p>
              <div class="profile mt-auto">
                <img src="assets/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="">
                <h3>Jonas Manuel</h3>
                <h4>Utente </h4>
              </div>
            </div>
          </div><!-- End testimonial item -->

          <div class="swiper-slide">
            <div class="testimonial-item">
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                  class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>
                Este sistema vei nos facilitar muito, pelo menos já não cumpro bixa na repartiçao
              </p>
              <div class="profile mt-auto">
                <img src="assets/img/testimonials/testimonials-4.jpg" class="testimonial-img" alt="">
                <h3>Emilson Rodrigues</h3>
                <h4>Utente</h4>
              </div>
            </div>
          </div><!-- End testimonial item -->


        </div>
        <div class="swiper-pagination"></div>
      </div>

    </div>

  </section><!-- /Testimonials Section -->

  <!-- Contact Section -->
  <section id="contact" class="contact section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Contacto</h2>
      <p>Deseja ter mais informações sobre um determinado assunto, Contacte-nos! Éis os nossos endereços</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

      <div class="row gy-4">

        <div class="col-lg-6">
          <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up"
            data-aos-delay="200">
            <i class="bi bi-geo-alt"></i>
            <h3>endereço</h3>
            <p>Av. Pedro de Castro Van-Dúnem Loy - Golf 1, Luanda, Angola</p>
          </div>
        </div><!-- End Info Item -->

        <div class="col-lg-3 col-md-6">
          <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up"
            data-aos-delay="300">
            <i class="bi bi-telephone"></i>
            <h3>Telefone</h3>
            <p>+244 987 654 321</p>
          </div>
        </div><!-- End Info Item -->

        <div class="col-lg-3 col-md-6">
          <div class="info-item d-flex flex-column justify-content-center align-items-center" data-aos="fade-up"
            data-aos-delay="400">
            <i class="bi bi-envelope"></i>
            <h3>Email</h3>
            <p>info@example.com</p>
          </div>
        </div><!-- End Info Item -->

      </div>

      <div class="row gy-4 mt-1">
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus"
            frameborder="0" style="border:0; width: 100%; height: 400px;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div><!-- End Google Maps -->

        <div class="col-lg-6">
          <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up"
            data-aos-delay="400">
            <div class="row gy-4">

              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Nome" required="">
              </div>

              <div class="col-md-6 ">
                <input type="email" class="form-control" name="email" placeholder="Email" required="">
              </div>

              <div class="col-md-12">
                <input type="text" class="form-control" name="subject" placeholder="Assunto" required="">
              </div>

              <div class="col-md-12">
                <textarea class="form-control" name="message" rows="6" placeholder="Mensagem" required=""></textarea>
              </div>

              <div class="col-md-12 text-center">
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your message has been sent. Thank you!</div>

                <button type="submit">Enviar Mensagem</button>
              </div>

            </div>
          </form>
        </div><!-- End Contact Form -->

      </div>

    </div>

  </section><!-- /Contact Section -->

</main>