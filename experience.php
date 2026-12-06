
<?php
require_once "../koneksi.php";
require_once "../functions.php";

$profil = getProfil($conn);
$nama = $profil['nama'] ?? 'Nama Lengkap Kamu';

// Mengambil data pengalaman dari database
$query = mysqli_query(
    $conn,
    "SELECT * FROM pengalaman ORDER BY id DESC"
);

$pengalaman = [];

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $pengalaman[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experience | <?= e($nama); ?></title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="header">
    <nav class="navbar container">
        <a href="../index.php" class="logo">MyPortfolio</a>

        <ul class="nav-menu">
            <li><a href="../index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="skills.php">Skills</a></li>
            <li><a href="education.php">Education</a></li>
            <li><a href="experience.php" class="active">Experience</a></li>
            <li><a href="projects.php">Projects</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>

        <div class="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>
</header>

<main>
    <section class="experience-section">
        <div class="container">

            <div class="section-heading">
                <h1>My Experience</h1>
                <p class="section-subtitle">
                    Pengalaman dan kegiatan yang pernah saya ikuti.
                </p>
            </div>

            <?php if (!empty($pengalaman)): ?>

                <div class="experience-grid">

                    <?php foreach ($pengalaman as $item): ?>

                        <div class="experience-card">

                            <div class="experience-icon">
                                <span>✦</span>
                            </div>

                            <span class="experience-year">
                                <?= e($item['tahun']); ?>
                            </span>

                            <h3>
                                <?= e($item['nama_kegiatan']); ?>
                            </h3>

                            <?php if (!empty($item['posisi'])): ?>
                                <h4>
                                    <?= e($item['posisi']); ?>
                                </h4>
                            <?php endif; ?>

                            <p>
                                <?= nl2br(e($item['deskripsi'])); ?>
                            </p>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="experience-empty">
                    <h3>Belum Ada Pengalaman</h3>
                    <p>
                        Data pengalaman belum ditambahkan ke database.
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </section>
</main>

<footer class="footer">
    <div class="container">
        <p>&copy; <?= date('Y'); ?> <?= e($nama); ?>. All Rights Reserved.</p>
    </div>
</footer>

<script src="../assets/js/script.js"></script>

</body>
</html>
