<?php
$halamanAktif = $_GET['halaman'] ?? 'home';

/*
|--------------------------------------------------------------------------
| ALAMAT OTOMATIS FOLDER PROYEK
|--------------------------------------------------------------------------
*/

$scriptDir = str_replace(
    '\\',
    '/',
    dirname($_SERVER['SCRIPT_NAME'] ?? '')
);

$baseUrl = ($scriptDir === '/' || $scriptDir === '.')
    ? ''
    : rtrim($scriptDir, '/');

$urlHome = $baseUrl . '/index.php?halaman=home';
?>

<nav class="izin-navbar">
    <div class="izin-nav-container">

        <!-- LOGO IZINLINK -->
        <a href="<?= htmlspecialchars($urlHome, ENT_QUOTES, 'UTF-8') ?>"
           class="izin-brand">

            <span class="izin-logo-img">
                <svg viewBox="0 0 64 64" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <path d="M13 17C13 14.8 14.8 13 17 13H39L51 25V51C51 53.2 49.2 55 47 55H17C14.8 55 13 53.2 13 51V17Z"
                          fill="#FFF0F6" stroke="#D95791"
                          stroke-width="3" stroke-linejoin="round"/>
                    <path d="M39 13V25H51"
                          stroke="#D95791" stroke-width="3"
                          stroke-linejoin="round"/>
                    <path d="M21 31H39M21 38H34"
                          stroke="#D95791" stroke-width="3"
                          stroke-linecap="round"/>
                    <circle cx="43" cy="45" r="10" fill="#D95791"/>
                    <path d="M38.5 45L42 48.5L48 41.5"
                          stroke="white" stroke-width="2.8"
                          stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9 12L29 4L49 12L29 20L9 12Z"
                          fill="#D95791"/>
                    <path d="M17 16V23C24 28 34 28 41 23V16"
                          stroke="#D95791" stroke-width="2.5"
                          stroke-linecap="round"/>
                    <path d="M49 12V23"
                          stroke="#D95791" stroke-width="2.5"
                          stroke-linecap="round"/>
                    <circle cx="49" cy="25" r="2" fill="#D95791"/>
                    <path d="M5 30L6.5 34L10.5 35.5L6.5 37L5 41L3.5 37L0 35.5L3.5 34L5 30Z"
                          fill="#F18BB8"/>
                    <path d="M57 34L58 37L61 38L58 39L57 42L56 39L53 38L56 37L57 34Z"
                          fill="#F18BB8"/>
                </svg>
            </span>

            <span class="izin-brand-text">
                Izin<span>Link</span>
                <small>SISTEM INFORMASI SEKOLAH</small>
            </span>
        </a>

        <!-- TOMBOL MENU HP -->
        <button class="izin-toggle"
                type="button"
                id="izinToggle"
                aria-label="Buka menu"
                aria-expanded="false"
                aria-controls="izinNavContent">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- MENU NAVIGASI -->
        <div class="izin-nav-content" id="izinNavContent">

            <ul class="izin-menu">

                <li>
                    <a href="<?= $urlHome ?>"
                       data-menu="home">
                        <i class="bi bi-house-door"></i>
                        <span>Beranda</span>
                    </a>
                </li>

                <li>
                    <a href="<?= $urlHome ?>#fitur"
                       data-menu="fitur">
                        <i class="bi bi-grid"></i>
                        <span>Fitur</span>
                    </a>
                </li>

                <li>
                    <a href="<?= $baseUrl ?>/index.php?halaman=tentang"
                       data-menu="tentang">
                        <i class="bi bi-info-circle"></i>
                        <span>Tentang</span>
                    </a>
                </li>

                <li>
                    <a href="<?= $baseUrl ?>/index.php?halaman=kontak"
                       data-menu="kontak">
                        <i class="bi bi-chat-dots"></i>
                        <span>Kontak</span>
                    </a>
                </li>

            </ul>

            <!-- TOMBOL MASUK -->
            <div class="izin-nav-actions">
                <a href="<?= $baseUrl ?>/index.php?halaman=loginuser"
                   class="izin-btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Masuk</span>
                </a>
            </div>

        </div>
    </div>
</nav>

<style>
@import url('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css');
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.izin-navbar,
.izin-navbar * {
    box-sizing: border-box;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
}

.izin-navbar {
    position: sticky;
    top: 0;
    z-index: 9999;
    width: 100%;
    min-height: 80px;
    background: rgba(255,255,255,.97);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-bottom: 1px solid #f8e5ed;
    box-shadow: 0 4px 25px rgba(190,91,135,.07);
}

.izin-nav-container {
    max-width: 1240px;
    min-height: 80px;
    margin: auto;
    padding: 0 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

/* LOGO */
.izin-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none !important;
    flex-shrink: 0;
}

.izin-logo-img {
    width: 52px;
    height: 52px;
    display: block;
    flex-shrink: 0;
}

.izin-logo-img svg {
    width: 100%;
    height: 100%;
    display: block;
}

.izin-brand-text {
    color: #38303a;
    font-size: 27px;
    font-weight: 800;
    letter-spacing: -1.5px;
    line-height: 1.1;
}

.izin-brand-text span {
    color: #d95791;
}

.izin-brand-text small {
    display: block;
    margin-top: 5px;
    color: #a69aa2;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

/* MENU */
.izin-nav-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex: 1;
    gap: 20px;
}

.izin-menu {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0;
    margin: 0 auto;
    list-style: none;
}

.izin-menu li {
    list-style: none;
    padding: 0;
    margin: 0;
}

.izin-navbar .izin-menu a,
.izin-navbar .izin-menu a:link,
.izin-navbar .izin-menu a:visited {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 13px;
    color: #625963;
    font-size: 13px !important;
    font-weight: 650 !important;
    line-height: 1.5 !important;
    text-decoration: none !important;
    border-radius: 9px;
    transition: .25s ease;
}

.izin-navbar .izin-menu a i {
    font-size: 15px !important;
}

.izin-navbar .izin-menu a span {
    font-size: 13px !important;
}

.izin-navbar .izin-menu a:hover {
    color: #d95791 !important;
    background: #fff5f9 !important;
}

/* MENU AKTIF */
.izin-navbar .izin-menu a.izin-menu-aktif {
    color: #c63e7e !important;
    background: #ffe5f0 !important;
    font-weight: 700 !important;
    box-shadow: inset 0 0 0 1px #f6c4d9;
}

.izin-navbar .izin-menu a.izin-menu-aktif::after {
    content: "";
    position: absolute;
    bottom: -8px;
    left: 20%;
    width: 60%;
    height: 4px;
    border-radius: 10px;
    background: #d95791;
}

/* TOMBOL MASUK */
.izin-nav-actions {
    display: flex;
    align-items: center;
    gap: 11px;
    flex-shrink: 0;
}

.izin-btn-login {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 25px;
    border-radius: 9px;
    color: white !important;
    background: #d95791;
    border: 1px solid #d95791;
    font-size: 13px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
    white-space: nowrap;
    transition: .25s ease;
}

.izin-btn-login:hover {
    color: #fff !important;
    background: #c65380;
    border-color: #c65380;
    transform: translateY(-2px);
}

/* TOMBOL MENU HP */
.izin-toggle {
    display: none;
    width: 43px;
    height: 43px;
    border: 1px solid #f3d8e4;
    border-radius: 12px;
    background: #fff4f8;
    cursor: pointer;
    padding: 10px;
}

.izin-toggle span {
    display: block;
    width: 100%;
    height: 2px;
    margin: 4px 0;
    border-radius: 5px;
    background: #d95791;
    transition: .25s;
}

@keyframes izinMuncul {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* TABLET */
@media (max-width: 1050px) {
    .izin-nav-container {
        padding: 0 20px;
    }

    .izin-nav-content {
        gap: 10px;
    }

    .izin-navbar .izin-menu a {
        padding: 10px 9px;
        font-size: 12px !important;
    }

    .izin-btn-login {
        padding: 11px 17px;
    }
}

/* HP */
@media (max-width: 850px) {
    .izin-nav-container {
        min-height: 72px;
        padding: 0 18px;
        flex-wrap: wrap;
    }

    .izin-logo-img {
        width: 46px;
        height: 46px;
    }

    .izin-toggle {
        display: block;
    }

    .izin-nav-content {
        display: none;
        flex-basis: 100%;
        width: 100%;
        padding: 8px 0 20px;
        flex-direction: column;
        align-items: stretch;
        gap: 17px;
    }

    .izin-nav-content.show {
        display: flex;
        animation: izinMuncul .25s ease;
    }

    .izin-menu {
        width: 100%;
        flex-direction: column;
        align-items: stretch;
        gap: 5px;
    }

    .izin-navbar .izin-menu a,
    .izin-navbar .izin-menu a.izin-menu-aktif {
        width: 100%;
        justify-content: flex-start;
        padding: 13px 15px;
        font-size: 13px !important;
    }

    .izin-navbar .izin-menu a.izin-menu-aktif::after {
        display: none;
    }

    .izin-nav-actions {
        width: 100%;
        flex-direction: column;
        align-items: stretch;
    }

    .izin-btn-login {
        width: 100%;
        padding: 13px;
    }
}

/* HP KECIL */
@media (max-width: 380px) {
    .izin-nav-container {
        padding: 0 13px;
    }

    .izin-logo-img {
        width: 42px;
        height: 42px;
    }

    .izin-brand-text {
        font-size: 22px;
    }

    .izin-brand-text small {
        font-size: 7px;
    }
}
</style>

<script>
(function () {
    const tombol = document.getElementById('izinToggle');
    const menu = document.getElementById('izinNavContent');

    /* MENU HP */
    if (tombol && menu) {
        tombol.addEventListener('click', function () {
            const terbuka = menu.classList.toggle('show');

            tombol.setAttribute(
                'aria-expanded',
                terbuka ? 'true' : 'false'
            );

            tombol.setAttribute(
                'aria-label',
                terbuka ? 'Tutup menu' : 'Buka menu'
            );
        });

        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                menu.classList.remove('show');
                tombol.setAttribute('aria-expanded', 'false');
                tombol.setAttribute('aria-label', 'Buka menu');
            });
        });
    }

    /* MENU AKTIF */
    function perbaruiMenuAktif() {
        const halaman = new URLSearchParams(
            window.location.search
        ).get('halaman') || 'home';

        const hash = window.location.hash;

        let menuAktif = halaman;

        if (halaman === 'home' && hash === '#fitur') {
            menuAktif = 'fitur';
        } else if (halaman !== 'tentang' && halaman !== 'kontak') {
            menuAktif = 'home';
        }

        document.querySelectorAll(
            '.izin-navbar .izin-menu a'
        ).forEach(function (link) {
            const aktif = link.dataset.menu === menuAktif;

            link.classList.toggle('izin-menu-aktif', aktif);

            if (aktif) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    }

    perbaruiMenuAktif();

    window.addEventListener('hashchange', perbaruiMenuAktif);
    window.addEventListener('pageshow', perbaruiMenuAktif);
})();
</script>