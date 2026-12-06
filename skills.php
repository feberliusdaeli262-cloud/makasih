
<?php
require_once "../koneksi.php";
require_once "../functions.php";

// Mengambil data profil
$profil = getProfil($conn);
$nama = $profil['nama'] ?? 'Nama Lengkap Kamu';

// Mengambil data skills dari database
$skills = getData($conn, 'skills');

// Mengelompokkan keahlian berdasarkan kategori
$skillCount = count($skills);
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Skills | <?= e($nama); ?></title>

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

            <li><a href="skills.php" class="active">Skills</a></li>

            <li><a href="education.php">Education</a></li>

            <li><a href="experience.php">Experience</a></li>

            <li><a href="projects.php">Projects</a></li>

            <li><a href="contact.php">Contact</a></li>

        </ul>

    </nav>

</header>


<!-- SKILLS SECTION -->
<main class="skills-section">

    <div class="container">

        <!-- JUDUL -->
        <div class="section-heading">

            <p class="section-subtitle">
                MY ABILITIES
            </p>

            <h1>
                Keahlian <span>Saya</span>
            </h1>

            <p class="heading-description">
                Saya memiliki kemampuan dasar dalam bidang teknologi informasi, 
                khususnya pengembangan website, pengelolaan database, dan penggunaan aplikasi komputer.
                Saya juga mampu bekerja secara mandiri maupun dalam tim,
                memiliki kemauan untuk terus belajar, serta bertanggung jawab dalam menyelesaikan setiap pekerjaa
            </p>

        </div>


        <!-- JUMLAH SKILL -->
        <div class="skills-info">

            <div class="skills-info-card">

                <h2><?= $skillCount; ?></h2>

                <p>Total Keahlian</p>

            </div>

        </div>


        <!-- DAFTAR SKILLS -->
        <div class="skills-grid">

            <?php if (!empty($skills)): ?>

                <?php foreach ($skills as $skill): ?>

                    <?php
                    $tingkat = max(
                        0,
                        min(100, (int) $skill['tingkat'])
                    );
                    ?>

                    <div class="skill-card">

                        <div class="skill-header">

                            <div class="skill-icon">
                                <span>&lt;/&gt;</span>
                            </div>

                            <div class="skill-name">

                                <h3>
                                    <?= e($skill['nama_skill']); ?>
                                </h3>

                                <p>
                                    Tingkat Keahlian
                                </p>

                            </div>

                            <div class="skill-percent">
                                <?= $tingkat; ?>%
                            </div>

                        </div>


                        <!-- PROGRESS BAR -->
                        <div class="progress-container">

                            <div class="progress-bar">

                                <div class="progress-fill"
                                     style="width: <?= $tingkat; ?>%">
                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-skills">

                    <h3>Belum Ada Data Keahlian</h3>

                    <p>
                        Data keahlian belum ditambahkan
                        ke dalam database.
                    </p>

                </div>

            <?php endif; ?>

        </div>


        <!-- KETERANGAN -->
        <div class="skills-note">

            <h3>Pengembangan Kemampuan</h3>

            <p>
                Saya terus berusaha meningkatkan kemampuan
                dan pengetahuan dalam bidang teknologi informasi,
                khususnya pemrograman dan pengembangan website.
            </p>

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
