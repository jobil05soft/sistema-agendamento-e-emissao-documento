        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <a href="?a=painel" class="brand-logo">
                <img class="logo-abbr" src="assets/img/logo.png" alt="">
                <img class="logo-compact" src="assets/img/logo-text.png" alt="">
                <img class="brand-title" src="assets/img/logo-text.png" alt="">
            </a>

            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">
                            
                        </div>

                        <ul class="navbar-nav header-right">
                           
                            <li class="nav-item dropdown header-profile">
                                <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                                    <?php if (isset($_SESSION['cliente_foto'])): ?>
                                        <img src="assets/img/foto/<?= $_SESSION['cliente_foto']?>" alt="">
                                    <?php else: ?>
                                        <i class="mdi mdi-account"></i>
                                    <?php endif; ?>
                                </a>
                                <p class="mt-3 text-dark"><?= $_SESSION['usuario'] ?></p>

                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="?a=perfil" class="dropdown-item">
                                        <?php if (isset($_SESSION['cliente_foto'])): ?>
                                            <img src="assets/img/foto/<?= $_SESSION['cliente_foto'] ?>" alt="">
                                        <?php else: ?>
                                            <i class="icon-user"></i>
                                        <?php endif; ?>
                                        <span class="ml-2">Meu Perfil </span>
                                    </a>
                                   
                                    <a href="?a=logout" class="dropdown-item">
                                        <i class="icon-key"></i>
                                        <span class="ml-2">Logout </span>
                                    </a>
                                </div>
                            </li>
                        </ul>

                    </div>
                </nav>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->