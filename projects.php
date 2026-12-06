
<?php
require_once "../koneksi.php";
require_once "../functions.php";

$profil = getProfil($conn);
$nama = $profil['nama'] ?? 'Nama Lengkap Kamu';

// Mengambil data proyek dari database
$query = mysqli_query(
    $conn,
    "SELECT * FROM projects ORDER BY id DESC"
);

$projects = [];

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $projects[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects | <?= e($nama); ?></title>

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
            <li><a href="experience.php">Experience</a></li>
            <li><a href="projects.php" class="active">Projects</a></li>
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
    <section class="projects-section">
        <div class="container">

            <div class="section-heading">
                <h1>My Projects</h1>
                <p class="section-subtitle">
                    Beberapa proyek dan hasil pekerjaan yang pernah saya buat.
                </p>
            </div>

            <?php if (!empty($projects)): ?>

                <div class="projects-grid">

                    <?php foreach ($projects as $project): ?>

                        <div class="project-card">

                            <?php
                            // Mengambil nama gambar dari database
                            $gambar = trim($project['gambar'] ?? '');
                            $namaFile = basename($gambar);

                            // Lokasi gambar proyek
                            $gambarPath = "../assets/img/projects/" . $namaFile;

                            // Memeriksa apakah gambar tersedia
                            $gambarAda = !empty($gambar)
                                && is_file(
                                    __DIR__ . "/../assets/img/projects/" . $namaFile
                                );
                            ?>

                            <?php if ($gambarAda): ?>

                                <img
                                    src="<?= e($gambarPath); ?>"
                                    alt="<?= e($project['nama_proyek']); ?>"
                                    class="project-image"
                                >

                            <?php else: ?>

                                <div class="project-icon">
                                    &lt;/&gt;
                                </div>

                            <?php endif; ?>

                            <h3>
                                <?= e($project['nama_proyek']); ?>
                            </h3>

                            <p class="project-tech">
                                Teknologi:
                                <?= e($project['teknologi'] ?? '-'); ?>
                            </p>

                            <p class="project-description">
                                <?= nl2br(e($project['deskripsi'] ?? '')); ?>
                            </p>

                            <?php
                            // Memeriksa link proyek
                            $link = trim($project['link_proyek'] ?? '');

                            $validLink = filter_var(
                                $link,
                                FILTER_VALIDATE_URL
                            ) && in_array(
                                strtolower(parse_url($link, PHP_URL_SCHEME) ?? ''),
                                ['http', 'https']
                            );
                            ?>

                            <?php if ($validLink): ?>

                                <a
                                    href="<?= e($link); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="project-link"
                                >
                                    Lihat Proyek →
                                </a>

                            <?php endif; ?>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="projects-empty">
                    <h3>Belum Ada Proyek</h3>
                    <p>
                        Data proyek belum ditambahkan ke database.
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
