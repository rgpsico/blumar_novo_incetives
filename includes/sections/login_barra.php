<?php
// Oculta a barra de login caso já exista sessão autenticada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user'])) {
    return;
}
?>

<section id="login_barra">
    <div class="container_login">
        <form action="autenticar.php" method="post" autocomplete="on">
            <?php
            // Inicializa sessão se necessário
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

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
    </div>
</section>