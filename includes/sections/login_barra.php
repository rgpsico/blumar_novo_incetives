<section id="login_barra">
    <div class="container_login">
        <?php if (isset($_SESSION['user'])): ?>
            <!-- Usuário está logado -->
            <div class="logged-in-info">
                <p class="welcome-message">
                    <i class="fa fa-user-circle" aria-hidden="true"></i>
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['nome_user'] ?? 'User'); ?></strong>!
                </p>
                <div class="logged-actions">
                    <a href="https://www.blumar.com.br/client_area_2021/index.php" class="btn-admin">
                        <i class="fa fa-lock" aria-hidden="true"></i> Access Client Area
                    </a>
                    <a href="logout.php" class="btn-logout">
                        <i class="fa fa-sign-out" aria-hidden="true"></i> Logout
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Formulário de login -->
            <form action="autenticar.php" method="post" autocomplete="on">
                <?php
                // Exibe mensagem de erro se houver
                if (isset($_SESSION['erro_login'])) {
                    echo '<div class="alert-error">' . htmlspecialchars($_SESSION['erro_login']) . '</div>';
                    unset($_SESSION['erro_login']);
                }
                ?>

                <p class="text_login">LOGIN HERE to our client privileged area to access our rates and other special information.</p>

                <div class="input-wrapper">
                    <i class="fa fa-user input-icon" aria-hidden="true"></i>
                    <input
                        type="text"
                        name="login"
                        id="login"
                        placeholder="Username"
                        aria-label="Username"
                        autocomplete="username"
                        required>
                </div>

                <div class="input-wrapper">
                    <i class="fa fa-lock input-icon" aria-hidden="true"></i>
                    <input
                        type="password"
                        name="pass"
                        id="pass"
                        placeholder="Password"
                        aria-label="Password"
                        autocomplete="current-password"
                        required>
                </div>

                <button class="login" type="submit" aria-label="Login to client area">
                    <i class="fa fa-sign-in" aria-hidden="true"></i> Login
                </button>

                <p class="contact_us">Don't have a password yet? <a href="#contact">CONTACT US</a></p>
            </form>
        <?php endif; ?>
    </div>
</section>