<style>
    .login .btn-getstarted,
    .login .btn-getstarted:focus {
        color: #000000;
        background: #e0d310;
        font-size: 14px;
        padding: 8px 25px;
        margin: 0 0 0 30px;
        border-radius: 50px;
        transition: 0.3s;
    }

    .login .btn-getstarted:hover,
    .login .btn-getstarted:focus:hover {
        color: #000000;
        background: color-mix(in srgb, #a89e11, transparent 15%);
    }
</style>

<body class="h-100">
    <div class="authincation h-100">
        <div class="container-fluid h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12 text-dark">
                                <div class="auth-form">
                                    <h3 class="text-center mb-4"><strong>Login Adminstrador</strong></h3>
                                    <form action="?a=admin_login_submit" method="post">
                                        <div class="form-group">
                                            <label><strong>Email</strong></label>
                                            <input type="email" class="form-control" placeholder="hello@example.com" name="text_admin">
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Password</strong></label>
                                            <input type="password" class="form-control" placeholder="Password" name="text_senha">
                                        </div>
                                        <div class="form-row d-flex justify-content-between mt-4 mb-2">
                                            <div class="form-group">
                                                <div class="form-check ml-2">
                                                    <input class="form-check-input" type="checkbox" id="basic_checkbox_1">
                                                    <label class="form-check-label" for="basic_checkbox_1">Lembrar de mim</label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <a href="?a=sss" class="text-dark"><strong>Forgot Password?</strong></a>
                                            </div>
                                        </div>
                                        <div class="text-center login mb-3">
                                            <button type="submit" class="btn btn-block btn-getstarted">Entrar</button>
                                        </div>
                                        <a href="<?= BASE_URL ?>" class="text-warning">Voltar a Pagina</a>
                                    </form>
                                    <?php if (isset($_SESSION['erro'])): ?>
                                        <div class="mt-3 alert alert-danger text-center">
                                            <?= $_SESSION['erro'] ?>
                                            <?php unset($_SESSION['erro']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>