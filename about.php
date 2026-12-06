
<?php
require_once "../koneksi.php";
require_once "../functions.php";

// Mengambil data profil dari database
$profil = getProfil($conn);

// Menentukan foto profil
$foto = $profil['foto'] ?? '';
$fotoPath = "../assets/img/" . basename($foto);

$fotoAda = !empty($foto) &&
           is_file(__DIR__ . "/../assets/img/" . basename($foto));

// Format tanggal lahir
$tanggalLahir = "-";

if (!empty($profil['tanggal_lahir'])) {
    $tanggalLahir = date(
        "d F Y",
        strtotime($profil['tanggal_lahir'])
    );
}

// Menentukan data profil
$nama = $profil['nama'] ?? 'Nama Lengkap Kamu';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>About Me | <?= e($nama); ?></title>

    <link rel="stylesheet"
          href="../assets/css/style.css">
</head>

<body>

<!-- NAVBAR -->
<header class="header">

    <nav class="navbar container">

        <a href="../index.php" class="logo">
            My<span>Portfolio.</span>
        </a>

        <button class="menu-toggle"
                id="menuToggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false">
            ☰
        </button>

        <ul class="nav-menu" id="navMenu">

            <li>
                <a href="../index.php">Home</a>
            </li>

            <li>
                <a href="about.php" class="active">About</a>
            </li>

            <li>
                <a href="skills.php">Skills</a>
            </li>

            <li>
                <a href="education.php">Education</a>
            </li>

            <li>
                <a href="experience.php">Experience</a>
            </li>

            <li>
                <a href="projects.php">Projects</a>
            </li>

            <li>
                <a href="contact.php">Contact</a>
            </li>

        </ul>

    </nav>

</header>


<!-- ABOUT SECTION -->
<main class="about-section">

    <div class="container">

        <div class="section-heading">

            <p class="section-subtitle">
                GET TO KNOW ME
            </p>

            <h1>
                Tentang Diri <span>Saya</span>
            </h1>

            <p class="heading-description">
                Sebelum masuk ke detail lebih jauh, berikut gambaran ringkas
                tentang saya dan hal-hal yang membentuk cara kerja saya.
            </p>

        </div>


        <div class="about-container">

            <!-- FOTO PROFIL -->
            <div class="about-photo">

                <?php if ($fotoAda): ?>

                    <img
                        src="<?= e($fotoPath); ?>"
                        alt="Foto <?= e($nama); ?>"
                        class="about-profile-image">

                <?php else: ?>

                    <div class="about-placeholder">
                        FOTO PROFIL
                    </div>

                <?php endif; ?>

            </div>


            <!-- BIODATA -->
            <div class="about-content">

                <h2>
                    <?= e($nama); ?>
                </h2>

                <h3>
                    Mahasiswa Manajemen Informatika
                </h3>

                <p class="about-description">

                    <?= !empty($profil['deskripsi'])
                        ? nl2br(e($profil['deskripsi']))
                        : 'Belum ada deskripsi profil.'; ?>

                </p>


                <!-- INFORMASI PRIBADI -->
                <div class="biodata-grid">

                    <div class="biodata-item">
                        <span>Nama Lengkap</span>
                        <p><?= e($nama); ?></p>
                    </div>

                    <div class="biodata-item">
                        <span>Tempat Lahir</span>
                        <p>
                            <?= e($profil['tempat_lahir'] ?? '-'); ?>
                        </p>
                    </div>

                    <div class="biodata-item">
                        <span>Tanggal Lahir</span>
                        <p><?= e($tanggalLahir); ?></p>
                    </div>

                    <div class="biodata-item">
                        <span>Jenis Kelamin</span>
                        <p>
                            <?= e($profil['jenis_kelamin'] ?? '-'); ?>
                        </p>
                    </div>

                    <div class="biodata-item">
                        <span>Email</span>
                        <p>
                            <?= e($profil['email'] ?? '-'); ?>
                        </p>
                    </div>

                    <div class="biodata-item">
                        <span>Nomor Telepon</span>
                        <p>
                            <?= e($profil['no_hp'] ?? '-'); ?>
                        </p>
                    </div>

                    <div class="biodata-item full-width">
                        <span>Alamat</span>
                        <p>
                            <?= e($profil['alamat'] ?? '-'); ?>
                        </p>
                    </div>

                </div>


                <a href="contact.php" class="btn btn-primary about-button">
                    Hubungi Saya
                </a>

            </div>

        </div>

    </div>

</main>


<!-- FOOTER -->
<footer class="footer">

    <p>
        &copy; <?= date("Y"); ?>
        <?= e($nama); ?>.
        All Rights Reserved.
    </p>

</footer>


<script src="../assets/js/script.js"></script>

</body>
</html>
