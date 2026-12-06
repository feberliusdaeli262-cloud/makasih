
<?php
require_once "../koneksi.php";
require_once "../functions.php";

// Mengambil data profil
$profil = getProfil($conn);
$nama = $profil['nama'] ?? 'Nama Lengkap Kamu';

// Mengambil data pendidikan berdasarkan tahun mulai
$query = mysqli_query(
    $conn,
    "SELECT * FROM pendidikan ORDER BY tahun_mulai ASC"
);

$pendidikan = [];

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $pendidikan[] = $row;
    }
}

// Menghitung jumlah pendidikan
$totalPendidikan = count($pendidikan);
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Education | <?= e($nama); ?></title>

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

            <li><a href="../index.php">Home</a></li>

            <li><a href="about.php">About</a></li>

            <li><a href="skills.php">Skills</a></li>

            <li><a href="education.php" class="active">Education</a></li>

            <li><a href="experience.php">Experience</a></li>

            <li><a href="projects.php">Projects</a></li>

            <li><a href="contact.php">Contact</a></li>

        </ul>

    </nav>

</header>


<!-- EDUCATION SECTION -->
<main class="education-section">

    <div class="container">

        <!-- JUDUL HALAMAN -->
        <div class="section-heading">

            <p class="section-subtitle">
                MY EDUCATION
            </p>

            <h1>
                Riwayat <span>Pendidikan</span>
            </h1>

            <p class="heading-description">
                Berikut merupakan perjalanan pendidikan
                yang telah dan sedang saya tempuh.
            </p>

        </div>


        <!-- INFORMASI JUMLAH PENDIDIKAN -->
        <div class="education-summary">

            <div class="education-summary-card">

                <h2><?= $totalPendidikan; ?></h2>

                <p>Riwayat Pendidikan</p>

            </div>

        </div>


        <!-- TIMELINE PENDIDIKAN -->
        <div class="education-timeline">

            <?php if (!empty($pendidikan)): ?>

                <?php foreach ($pendidikan as $item): ?>

                    <div class="education-item">

                        <div class="timeline-dot"></div>

                        <div class="education-card">

                            <div class="education-year">

                                <?= e($item['tahun_mulai'] ?? '-'); ?>

                                -

                                <?= e($item['tahun_selesai'] ?? 'Sekarang'); ?>

                            </div>


                            <h2>
                                <?= e($item['nama_sekolah']); ?>
                            </h2>


                            <h3>
                                <?= e($item['jurusan'] ?: 'Belum dicantumkan'); ?>
                            </h3>


                            <p class="education-description">

                                <?= !empty($item['keterangan'])
                                    ? nl2br(e($item['keterangan']))
                                    : 'Tidak ada keterangan tambahan.'; ?>

                            </p>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="education-empty">

                    <h3>Belum Ada Riwayat Pendidikan</h3>

                    <p>
                        Silakan tambahkan data pendidikan
                        melalui database portofolio.
                    </p>

                </div>

            <?php endif; ?>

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
