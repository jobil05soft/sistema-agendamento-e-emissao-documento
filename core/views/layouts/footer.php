<footer id="footer" class="footer position-relative light-background">

    <div class="container footer-top">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6 footer-about">
                <a href="?a=inicio" class="logo d-flex align-items-center">
                    <span class="sitename"><?= APP_NAME?></span>
                </a>
                <div class="footer-contact pt-3">
                    <p>Av. Pedro de Castro Van-Dúnem Loy</p>
                    <p>Golf 1, Luanda</p>
                    <p class="mt-3"><strong>Telefone:</strong> <span>+244 987 654 321</span></p>
                    <p><strong>Email:</strong> <span>info@example.com</span></p>
                </div>
                <div class="social-links d-flex mt-4">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-3 footer-links">
                <h4>Secções</h4>
                <ul>
                    <li><a href="?a=inicio">Inicio</a></li>
                    <li><a href="#">Sobre</a></li>
                    <li><a href="?a=servicos">Serviços</a></li>
                    <li><a href="#">Termos de Serviços</a></li>
                    <li><a href="#">Política de Privacidade</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-3 footer-links">
                <h4>Nossos Serviços</h4>
                <ul>
                    <li><a href="?a=pagina_agendamento">Agendamento</a></li>
                    <li><a href="?a=pagina_emissao">Emissão de Documentos</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12 footer-newsletter">
                <h4>Subscrever</h4>
                <p>Subscreve para saber mais!</p>
                <form action="" method="post" class="php-email-form">
                    <div class="newsletter-form"><input type="email" name="email"><input type="submit" value="Subscribe"></div>
                    <div class="loading">Loading</div>
                    <div class="error-message"></div>
                    <div class="sent-message">Your subscription request has been sent. Thank you!</div>
                </form>
            </div>

        </div>
    </div>

    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename"> <?= APP_NAME ?></strong><span>Todos os direitos são reservados</span></p>
        <div class="credits">
            <!-- All the links in the footer should remain intact. -->
            <!-- You can delete the links only if you've purchased the pro version. -->
            <!-- Licensing information: https://bootstrapmade.com/license/ -->
            <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
            Desenvolvido por <a href="/">SoftProblema</a>
        </div>
    </div>

</footer>