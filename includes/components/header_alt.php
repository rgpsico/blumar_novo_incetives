<!DOCTYPE html>
<html lang="<?php echo SITE_LANG; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <style>
        header {
            background: linear-gradient(135deg, #103349 0%, #1a4d6d 100%);
        }

        /* REMOVE BANNERS DO GOOGLE */
        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }

        /* REMOVE O POPUP DE CONFIRMAÇÃO DO GOOGLE */
        .goog-te-spinner-pos,
        div#goog-gt-tt,
        .goog-te-balloon-frame,
        .goog-te-menu-frame,
        .goog-te-banner,
        .goog-te-menu2,
        .goog-tooltip,
        .goog-tooltip:hover,
        .goog-text-highlight,
        VIpgJd-ZVi9od-ORHb,
        body.VIpgJd-ZVi9od-ORHb,
        html.VIpgJd-ZVi9od-ORHb {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }

        /* REMOVE O FUNDO E O OVERLAY */
        .VIpgJd-ZVi9od-aZ2wEe {
            display: none !important;
        }

        .VIpgJd-ZVi9od-ORHb-OEVmcd {
            display: none !important;
        }

        .VIpgJd-ZVi9od-xl07Ob-lTBxed {
            display: none !important;
        }

        .goog-te-menu-frame {
            display: none !important;
            visibility: hidden !important;
        }

        iframe.goog-te-banner-frame {
            display: none !important;
        }

        /* GARANTIR QUE NADA MAIS APAREÇA */
        iframe[id^=":"] {
            display: none !important;
        }
    </style>


    <!-- Remove banner do Google Translate -->
    <style>
        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }

        /* Evitar problemas de altura */
        .goog-te-gadget-icon {
            display: none !important;
        }

        .goog-tooltip,
        .goog-tooltip:hover {
            display: none !important;
        }

        .goog-text-highlight {
            background: none !important;
            box-shadow: none !important;
        }
    </style>

    <!-- Google Translate INIT -->
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'pt',
                includedLanguages: 'pt,en,es,fr,de,it,ja,ar',
                autoDisplay: false
            }, 'google_translate_element');
        }
    </script>

    <!-- GOOGLE SCRIPT -->
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>


    <!-- SCRIPT DE TRADUÇÃO FUNCIONANDO 2025 -->
    <script>
        const LANG_STORAGE_KEY = 'selectedLanguage';

        function translateTo(lang) {
            let attempts = 0;
            const maxAttempts = 50;

            function tryTranslate() {
                const select = document.querySelector("select.goog-te-combo");

                if (select) {
                    select.value = lang;

                    // evento do Google
                    select.dispatchEvent(new Event("change", {
                        bubbles: true
                    }));

                    console.log("Idioma alterado para:", lang);
                    return;
                }

                attempts++;

                if (attempts < maxAttempts) {
                    console.log("Tentando carregar tradutor... tentativa " + attempts);
                    setTimeout(tryTranslate, 200);
                } else {
                    console.error("Google Translate não carregou.");
                }
            }

            tryTranslate();
        }

        function updateLanguageButton(flagPath, label, flagEmoji) {
            const btn = document.getElementById('translateBtn');
            const labelSpan = document.querySelector('.drop_label');
            const img = btn ? btn.querySelector('img.bandeiras_drop') : null;
            const emojiSpan = btn ? btn.querySelector('.drop_flag_emoji') : null;

            if (img) {
                if (flagPath) {
                    img.src = flagPath;
                    img.style.display = 'inline-block';
                } else {
                    img.style.display = 'none';
                }
            }

            if (emojiSpan) {
                if (flagEmoji) {
                    emojiSpan.textContent = flagEmoji;
                    emojiSpan.style.display = 'inline-block';
                } else {
                    emojiSpan.style.display = 'none';
                }
            }

            if (labelSpan && label) {
                labelSpan.textContent = label;
            }
        }

        function translateLanguage(lang, flagPath, label, flagEmoji) {
            updateLanguageButton(flagPath, label, flagEmoji);
            localStorage.setItem(LANG_STORAGE_KEY, JSON.stringify({
                lang,
                flagPath,
                label,
                flagEmoji
            }));
            translateTo(lang);
            closeDropdown();
        }

        function closeDropdown() {
            const dropdown = document.getElementById('langDropdown');
            if (dropdown) dropdown.classList.remove('show');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('translateBtn');
            const dropdown = document.getElementById('langDropdown');
            if (btn && dropdown) {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdown.classList.toggle('show');
                });
            }

            document.addEventListener('click', function() {
                closeDropdown();
            });

            // Keep the selected flag/label when navigating between pages.
            const saved = localStorage.getItem(LANG_STORAGE_KEY);
            if (saved) {
                try {
                    const data = JSON.parse(saved);
                    if (data && data.lang) {
                        updateLanguageButton(data.flagPath, data.label, data.flagEmoji);
                        translateTo(data.lang);
                    }
                } catch (err) {
                    console.warn('Erro ao restaurar idioma salvo', err);
                    localStorage.removeItem(LANG_STORAGE_KEY);
                }
            }
        });
    </script>


    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
</head>

<body>

    <header>

        <div class="container_top">
            <img class="logo" src="img/logo_blumar.png" alt="<?php echo COMPANY_NAME; ?>">

            <!-- Google Translator oculto -->
            <div id="google_translate_element" style="display:none;"></div>

            <div class="header_right_actions">
                <!-- Language Selector Dropdown -->
                <div class="language_selector">
                    <div class="dropdown">
                        <button id="translateBtn" class="dropbtn">
                            <img class="bandeiras_drop" id="currentFlag" src="img/flags/br.png" alt="">
                            <span class="drop_flag_emoji flag_emoji" style="display:none;" id="currentEmoji"></span>
                            <span class="drop_label" id="currentLabel">Português</span>
                        </button>

                        <div class="dropdown-content" id="langDropdown">
                            <a onclick="translateLanguage('pt', 'img/flags/br.png', 'Português', '')">
                                <img class="bandeiras_drop" src="img/flags/br.png" alt=""> Português
                            </a>

                            <a onclick="translateLanguage('en', 'img/flags/us.png', 'English', '')">
                                <img class="bandeiras_drop" src="img/flags/us.png" alt=""> English
                            </a>

                            <a onclick="translateLanguage('es', 'img/flags/es.png', 'Español', '')">
                                <img class="bandeiras_drop" src="img/flags/es.png" alt=""> Español
                            </a>

                            <a onclick="translateLanguage('fr', 'img/flags/france.png', 'Français', '🇫🇷')">
                                <img class="bandeiras_drop" src="img/flags/france.png" alt=""> Français
                            </a>

                            <a onclick="translateLanguage('de', 'img/flags/germany.png', 'Deutsch', '🇩🇪')">
                                <img class="bandeiras_drop" src="img/flags/germany.png" alt=""> Deutsch
                            </a>

                            <a onclick="translateLanguage('it', 'img/flags/italy.png', 'Italiano', '🇮🇹')">
                                <img class="bandeiras_drop" src="img/flags/italy.png" alt=""> Italiano
                            </a>

                            <a onclick="translateLanguage('ja', 'img/flags/japan.png', '日本語', '🇯🇵')">
                                <img class="bandeiras_drop" src="img/flags/japan.png" alt=""> 日本語
                            </a>

                            <a onclick="translateLanguage('ar', 'img/flags/saudi.png', 'العربية', '🇸🇦')">
                                <img class="bandeiras_drop" src="img/flags/saudi.png" alt=""> العربية
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Menu Hamburguer -->
                <div class="menu_top">
                    <div class="line_burg"></div>
                    <div class="line_burg02"></div>
                    <div class="line_burg03"></div>
                </div>

            </div>
        </div>

        <div class="open_menu">
            <div class="close_menu">
                <div class="line_close"></div>
                <div class="line_close02"></div>
            </div>

            <div class="content_links">
                <?php
                global $menu_items;
                if (isset($menu_items) && is_array($menu_items)) {
                    foreach ($menu_items as $item) {
                        echo '<a href="' . htmlspecialchars($item['url']) . '">' . htmlspecialchars($item['label']) . '</a>' . "\n";
                    }
                }
                ?>
            </div>
        </div>

    </header>