
<?php
require_once "koneksi.php";
require_once "functions.php";

// Mengambil data profil dari database
$profil = getProfil($conn);

// Data default jika database belum diisi
$nama = $profil['nama'] ?? 'Nama Lengkap Kamu';
$deskripsi = $profil['deskripsi'] ??
    'Saya adalah mahasiswa Manajemen Informatika yang tertarik pada teknologi informasi dan pengembangan website.';

$foto = $profil['foto'] ?? '';

$fotoPath = "assets/img/" . basename($foto);
$fotoAda = !empty($foto) &&
           is_file(__DIR__ . "/" . $fotoPath);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portofolio | <?= e($nama); ?></title>

    <meta name="description"
          content="Website portofolio pribadi <?= e($nama); ?>">

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<header class="header">
    <nav class="navbar container">

        <a href="index.php" class="logo">
            My<span>Portfolio.</span>
        </a>

        <button class="menu-toggle"
                id="menuToggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false">
            ☰
        </button>

        <ul class="nav-menu" id="navMenu">
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="pages/about.php">About</a></li>
            <li><a href="pages/skills.php">Skills</a></li>
            <li><a href="pages/education.php">Education</a></li>
            <li><a href="pages/experience.php">Experience</a></li>
            <li><a href="pages/projects.php">Projects</a></li>
            <li><a href="pages/contact.php">Contact</a></li>
        </ul>

    </nav>
</header>


<!-- HERO SECTION -->
<main>

<section class="hero container">

    <div class="hero-content">

        <p class="welcome">
            SELAMAT DATANG DI WEBSITE PORTOFOLIO SAYA
        </p>

        <h1>
            Halo, Saya <br>
            <span><?= e($nama); ?></span>
        </h1>

        <h2>Mahasiswa Manajemen Informatika</h2>

        <p class="hero-description">
            <?= nl2br(e($deskripsi)); ?>
        </p>

        <div class="hero-buttons">

            <a href="pages/about.php" class="btn btn-primary">
                Tentang Saya
            </a>

            <a href="pages/contact.php" class="btn btn-outline">
                Hubungi Saya
            </a>

        </div>

        <div class="social-text">
            <span>PERSONAL PORTFOLIO</span>
            <span class="line"></span>
            <span>2026</span>
        </div>

    </div>


    <!-- FOTO PROFIL -->
    <div class="hero-image-wrapper">

        <div class="image-decoration"></div>

        <?php if ($fotoAda): ?>

            <img src="<?= e($fotoPath); ?>"
                 alt="Foto profil <?= e($nama); ?>"
                 class="profile-image">

        <?php else: ?>

            <div class="profile-placeholder">
                <span>FOTO PROFIL</span>
            </div>

        <?php endif; ?>

        <div class="image-caption">
            <span class="status-dot"></span>
            Welcome to my portfolio
        </div>

    </div>

</section>

</main>


<!-- FOOTER -->
<footer class="footer">

    <p>
        &copy; <?= date("Y"); ?>
        <?= e($nama); ?>.
        All Rights Reserved.
    </p>

</footer>


<script src="assets/js/script.js"></script>

</body>
</html>
