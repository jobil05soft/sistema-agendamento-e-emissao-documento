<?php

use core\classes\Store;

?>

<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="?a=inicio" class="logo d-flex align-items-center me-auto">
            <img src="assets/img/logo.png"  alt="">
            <h4 class="sitename bold"><?= APP_NAME ?></h4>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="?a=inicio" class="active">Home</a></li>
                <li><a href="?a=lista_servicos" class="">Serviços</a></li>
                <!-- lista_servicos -->



                <!-- <li><a href="?a=inicio#about">Sobre</a></li>
                <li><a href="?a=inicio#features-details">Dicas</a></li>
                <li><a href="?a=inicio#services">Serviços</a></li>
                features-details

            <li><a href="?a=inicio#contact">Contato</a></li> -->

                <!-- verifica se existe cliente na sessao -->
                <?php if (Store::clienteLogado()): ?>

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