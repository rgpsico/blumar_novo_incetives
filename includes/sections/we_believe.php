<style>
    .open-auth-modal {
        cursor: pointer;
    }
</style>
<section id="we_believe">
    <div class="content_believe01">
        <div class="line"></div>
        <h2>We believe<br>the best journeys<br>start with people.</h2>
        <p>Our team travels across Brazil - exploring, experiencing and connecting - so they can share not just destinations, but deep, personal insight. <br><br>

            <strong>Let them inspire you with stories, discoveries and the very best Brazil has to offer.</strong>
        </p>
    </div>
    <div id="content_believe02">
        <div id="container_drag">

            <div class="box_believe">
                <img src="img/foto01.png" alt="Tucano Boat">
                <div class="line"></div>
                <h3><span>Inspection By</span><br>
                    Carolina Hue</h3>
                <h4>Tucano Boat</h4>
                <p>We were recently invited to launch the Kaiara - Amazon cruise in one of the most beautiful regions of the forest. Our specialist Roberta Diniz participated in this trip and this is her report.</p>
                <button
                    type="button"
                    class="open-auth-modal"
                    data-report="carolina"
                    data-report-url="https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=125&id=22">Read More</button>
            </div>

            <div class="box_believe">
                <img src="img/ibitipoca.jpg" alt="Projeto Ibiti">
                <div class="line"></div>
                <h3><span>Inspection By</span><br>
                    Maria Paula</h3>
                <h4>Projeto Ibiti</h4>
                <p>We were recently invited to launch the Kaiara - Amazon cruise in one of the most beautiful regions of the forest. Our specialist Roberta Diniz participated in this trip and this is her report.</p>
                <button
                    type="button"
                    class="open-auth-modal"
                    data-report="maria"
                    data-report-url="https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=159&id=2">Read More</button>
            </div>

            <div class="box_believe">
                <img src="img/kaiara.jpg" alt="Kaiara">
                <div class="line"></div>
                <h3><span>Inspection by</span><br>
                    Riberta Diniz</h3>
                <h4>Kaiara</h4>
                <p>We were recently invited to launch the Kaiara - Amazon cruise in one of the most beautiful regions of the forest. Our specialist Roberta Diniz participated in this trip and this is her report.</p>
                <button
                    type="button"
                    class="open-auth-modal"
                    data-report="roberta"
                    data-report-url="https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=160&id=132">Read More</button>
            </div>

            <div class="box_believe">
                <img src="img/manaus_lodge.jpg" alt="Manaus Hotels & Lodges">
                <div class="line"></div>
                <h3><span>Inspection By</span><br>
                    Claudia Duarte</h3>
                <h4>Manaus Hotels & Lodges</h4>
                <p>I recently went to Manaus to revisit some lodges and explore a few new options. During this trip, I traveled through two regions where the lodges are concentrated: Careiro and Manacapuru in the Rio Ariau area.</p>
                <button
                    type="button"
                    class="open-auth-modal"
                    data-report="claudia"
                    data-report-url="https://www.blumar.com.br/client_area_2021/inspections_reports.php?destinos=165&id=14">Read More</button>
            </div>

        </div>
    </div>
</section>

<div id="authModal" class="auth-modal" aria-hidden="true">
    <div class="auth-modal__backdrop"></div>
    <div class="auth-modal__dialog" role="dialog" aria-modal="true">
        <button class="auth-modal__close" aria-label="Close authentication modal">&times;</button>
        <h3>Sign in to continue</h3>
        <p class="auth-modal__subtitle">Authenticate to read the full inspection report.</p>
        <form class="auth-modal__form" action="autenticar.php" method="post" autocomplete="on">
            <input type="hidden" name="redirect_report" id="redirectReport">
            <input type="hidden" name="redirect_report_url" id="redirectReportUrl">
            <label>
                <span>Username</span>
                <input type="text" name="login" placeholder="Username" autocomplete="username" required>
            </label>
            <label>
                <span>Password</span>
                <input type="password" name="pass" placeholder="••••••••" autocomplete="current-password" required>
            </label>
            <button type="submit" class="auth-modal__submit">Authenticate</button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('authModal');
        const backdrop = modal.querySelector('.auth-modal__backdrop');
        const closeBtn = modal.querySelector('.auth-modal__close');
        const triggers = document.querySelectorAll('.open-auth-modal');
        const redirectInput = document.getElementById('redirectReport');
        const redirectUrlInput = document.getElementById('redirectReportUrl');

        // Verifica se o usuário está autenticado
        const isAuthenticated = <?php echo isset($_SESSION['user']) ? 'true' : 'false'; ?>;

        function openModal() {
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
        }

        function closeModal() {
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
        }

        triggers.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const targetUrl = btn.getAttribute('data-report-url');

                // Se o usuário estiver autenticado, redireciona direto
                if (isAuthenticated && targetUrl) {
                    window.location.href = targetUrl;
                    return;
                }

                // Se não estiver autenticado, abre o modal
                const targetKey = btn.getAttribute('data-report');
                if (redirectInput) redirectInput.value = targetKey || '';
                if (redirectUrlInput) redirectUrlInput.value = targetUrl || '';
                openModal();
            });
        });

        [backdrop, closeBtn].forEach(el => {
            el.addEventListener('click', closeModal);
        });
    });
</script>