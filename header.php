<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aray Yazılım | Lüks Araç Kiralama</title>
    <link rel="stylesheet" href="style.css">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">


</head>

<body>

    <!-- Masaüstü Header (PC) -->
    <header class="pc-header">
        <div class="container header-inner">
            <div class="logo">
                <a href="index.php">Aray Yazılım</a>
            </div>
            <nav class="main-nav">
                <ul class="nav-links">
                    <li><a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Ana Sayfa</a></li>
                    <li><a href="index.php#filo">Araçlar</a></li>
                    <li><a href="hakkimizda.php" class="<?php echo ($current_page == 'hakkimizda.php') ? 'active' : ''; ?>">Hakkımızda</a></li>
                    <li><a href="iletisim.php" class="<?php echo ($current_page == 'iletisim.php') ? 'active' : ''; ?>">İletişim</a></li>
                </ul>
            </nav>
            <div class="header-social">
                <a href="https://www.instagram.com/stylevip16_?igsh=MTJhZnozM3dlcmNoNQ=="
                    target="_blank"
                    rel="noopener noreferrer">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#"><i class="fab fa-facebook"></i></a>
            </div>
        </div>
    </header>

    <!-- Mobil Header UI -->
    <div class="mobile-header-bar">
        <div class="mobile-nav-wrapper">
            <!-- Sol: Hamburger -->
            <div class="hamburger" id="hamburgerBtn">
                <i class="fa fa-bars"></i>
            </div>

            <!-- Sağ: Sosyal İkonlar + Logo İsmi -->
            <div class="mobile-brand-area">
                <div class="mobile-social">
                    <a href="https://www.instagram.com/stylevip16_?igsh=MTJhZnozM3dlcmNoNQ=="
                        target="_blank"
                        rel="noopener noreferrer">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#"
                        target="_blank"
                        rel="noopener noreferrer">
                        <i class="fab fa-facebook"></i>
                    </a>
                </div>
                <a href="index.php" class="mobile-logo-text">Aray Yazılım</a>
            </div>
        </div>
    </div>

    <!-- Side Drawer Menu (Mobil) -->
    <div class="side-drawer" id="sideDrawer">
        <div class="drawer-header">
            <div class="logo">Aray Yazılım</div>
            <div class="hamburger" id="closeDrawerBtn">
                <i class="fa fa-times"></i>
            </div>
        </div>
        <ul class="drawer-links">
            <li><a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>"><i class="fa fa-home"></i> Ana Sayfa</a></li>
            <li><a href="index.php#filo" class="drawer-close-link"><i class="fa fa-car"></i> Araç Filomuz</a></li>
            <li><a href="hakkimizda.php" class="<?php echo ($current_page == 'hakkimizda.php') ? 'active' : ''; ?>"><i class="fa fa-info-circle"></i> Hakkımızda</a></li>
            <li><a href="iletisim.php" class="<?php echo ($current_page == 'iletisim.php') ? 'active' : ''; ?>"><i class="fa fa-envelope"></i> İletişim</a></li>
        </ul>
    </div>
    <div class="drawer-overlay" id="drawerOverlay"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hamburgerBtn = document.getElementById('hamburgerBtn');
            const closeDrawerBtn = document.getElementById('closeDrawerBtn');
            const sideDrawer = document.getElementById('sideDrawer');
            const drawerOverlay = document.getElementById('drawerOverlay');
            const drawerLinks = document.querySelectorAll('.drawer-close-link');

            function toggleDrawer() {
                sideDrawer.classList.toggle('open');
                drawerOverlay.classList.toggle('active');
                document.body.style.overflow = sideDrawer.classList.contains('open') ? 'hidden' : 'auto';
            }

            hamburgerBtn.addEventListener('click', toggleDrawer);
            closeDrawerBtn.addEventListener('click', toggleDrawer);
            drawerOverlay.addEventListener('click', toggleDrawer);

            drawerLinks.forEach(link => {
                link.addEventListener('click', () => {
                    sideDrawer.classList.remove('open');
                    drawerOverlay.classList.remove('active');
                    document.body.style.overflow = 'auto';
                });
            });
        });
    </script>