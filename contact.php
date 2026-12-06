
<?php
require_once "../koneksi.php";
require_once "../functions.php";

$profil = getProfil($conn);
$nama = $profil['nama'] ?? 'Nama Lengkap Kamu';

$status = "";
$jenis_status = "";

// Memproses formulir ketika tombol dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama_pengirim = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $isi_pesan = trim($_POST['pesan'] ?? '');

    // Validasi formulir
    if (
        empty($nama_pengirim) ||
        empty($email) ||
        empty($isi_pesan)
    ) {
        $status = "Semua kolom wajib diisi.";
        $jenis_status = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status = "Format email tidak valid.";
        $jenis_status = "error";

    } else {

        // Menyimpan pesan ke tabel kontak
        $query = mysqli_prepare(
            $conn,
            "INSERT INTO kontak (nama, email, pesan)
             VALUES (?, ?, ?)"
        );

        if ($query) {

            mysqli_stmt_bind_param(
                $query,
                "sss",
                $nama_pengirim,
                $email,
                $isi_pesan
            );

            if (mysqli_stmt_execute($query)) {
                $status = "Pesan berhasil dikirim. Terima kasih telah menghubungi saya!";
                $jenis_status = "success";
                
                // Mengosongkan formulir setelah berhasil
                $_POST = [];

            } else {
                $status = "Pesan gagal dikirim: " . mysqli_stmt_error($query);
                $jenis_status = "error";
            }

            mysqli_stmt_close($query);

        } else {
            $status = "Terjadi kesalahan: " . mysqli_error($conn);
            $jenis_status = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact | <?= e($nama); ?></title>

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
            <li><a href="projects.php">Projects</a></li>
            <li><a href="contact.php" class="active">Contact</a></li>
        </ul>

        <div class="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>

    </nav>
</header>

<main>

    <section class="contact-section">

        <div class="container">

            <div class="section-heading">
                <h1>Contact Me</h1>

                <p class="section-subtitle">
                    Silakan hubungi saya melalui formulir berikut
                    untuk mengirimkan pesan atau pertanyaan.
                </p>
            </div>

            <div class="contact-container">

                <div class="contact-info">

                    <h2>Let's Connect</h2>

                    <p>
                        Terima kasih telah mengunjungi website portofolio saya.
                        Saya terbuka untuk komunikasi, pertanyaan, dan kerja sama.
                    </p>

                    <div class="contact-info-item">
                        <span>Email</span>
                        <p><?= e($profil['email'] ?? '-'); ?></p>
                    </div>

                    <div class="contact-info-item">
                        <span>Telepon</span>
                        <p><?= e($profil['no_hp'] ?? '-'); ?></p>
                    </div>

                </div>

                <div class="contact-form-container">

                    <h2>Kirim Pesan</h2>

                    <?php if (!empty($status)): ?>

                        <div class="contact-alert <?= e($jenis_status); ?>">
                            <?= e($status); ?>
                        </div>

                    <?php endif; ?>

                    <form action="contact.php" method="POST"
                          class="contact-form">

                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>

                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                placeholder="Masukkan nama lengkap"
                                maxlength="100"
                                value="<?= e($_POST['nama'] ?? ''); ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Masukkan alamat email"
                                maxlength="100"
                                value="<?= e($_POST['email'] ?? ''); ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="pesan">Isi Pesan</label>

                            <textarea
                                id="pesan"
                                name="pesan"
                                rows="6"
                                placeholder="Tuliskan pesan kamu..."
                                required
                            ><?= e($_POST['pesan'] ?? ''); ?></textarea>
                        </div>

                        <button type="submit" class="contact-button">
                            Kirim Pesan
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>

</main>

<footer class="footer">
    <div class="container">
        <p>
            &copy; <?= date('Y'); ?>
            <?= e($nama); ?>. All Rights Reserved.
        </p>
    </div>
</footer>

<script src="../assets/js/script.js"></script>

</body>
</html>
