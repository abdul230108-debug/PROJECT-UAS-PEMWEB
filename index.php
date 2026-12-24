<?php
$pageTitle = 'Home - Jelajah Jakarta';

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/header.php';

date_default_timezone_set('Asia/Jakarta');
$jam = (int) date('H');
if ($jam < 12) {
    $sapaan = "Selamat Pagi";
} elseif ($jam < 15) {
    $sapaan = "Selamat Siang";
} elseif ($jam < 18) {
    $sapaan = "Selamat Sore";
} else {
    $sapaan = "Selamat Malam";
}

$destinasi_unggulan = $daftar_wisata[0] ?? null;
$kuliner_unggulan  = $daftar_kuliner[0] ?? null;
?>

<!-- Row 1 (12): Hero Banner -->
<div class="row mb-3">
    <div class="col-12">
        <div class="position-relative rounded-3 overflow-hidden shadow-sm bg-dark" style="min-height: 280px;">
            <img
                src="gambar/banner.jpg"
                alt="Panorama Wisata Jakarta"
                class="w-100 h-100 position-absolute top-0 start-0"
                style="object-fit: cover; filter: brightness(0.45);"
                onerror="this.onerror=null;this.src='gambar/monas.jpg';"
            >
            <div class="position-relative p-4 p-md-5 text-white d-flex flex-column justify-content-center" style="min-height: 280px;">
                <span class="badge bg-warning text-dark mb-2 align-self-start"><?= htmlspecialchars(date('l, d F Y')) ?></span>
                <h1 class="display-6 fw-bold mb-2"><?= htmlspecialchars($sapaan) ?>, Penjelajah Jakarta!</h1>
                <p class="col-lg-8 mb-0">
                    Gambaran singkat destinasi, budaya, dan kuliner khas ibu kota dalam satu portal.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Row 2 (12): Strip Sorotan Cepat -->
<div class="row mb-3">
    <div class="col-12">
        <div class="p-3 p-md-4 bg-white border rounded-3 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="badge bg-primary me-2">Sorotan Hari Ini</span>
                <strong><?= htmlspecialchars($destinasi_unggulan['nama'] ?? 'Monumen Nasional (Monas)') ?></strong>
                <span class="text-muted d-none d-md-inline"> — <?= htmlspecialchars($destinasi_unggulan['lokasi'] ?? 'Jakarta Pusat') ?></span>
            </div>
            <div class="d-flex gap-2">
                <a href="destinasi.php" class="btn btn-sm btn-primary">Buka Katalog Destinasi</a>
                <a href="kuis.php" class="btn btn-sm btn-outline-success">Coba Kuis Jakarta</a>
            </div>
        </div>
    </div>
</div>

<!-- Row 3 (9 & 3): Konten Utama & Panel Samping -->
<div class="row g-3 mb-3">
    <div class="col-lg-9">
        <div class="p-4 bg-white border rounded-3 shadow-sm h-100">
            <h2 class="h5 mb-3">Rekomendasi Destinasi &amp; Kuliner</h2>
            <div class="row g-3">
                <?php if ($destinasi_unggulan): ?>
                <div class="col-md-6">
                    <div class="card h-100 border">
                        <img
                            src="<?= htmlspecialchars($destinasi_unggulan['gambar']) ?>"
                            alt="<?= htmlspecialchars($destinasi_unggulan['nama']) ?>"
                            class="card-img-top img-fluid bg-light"
                            style="height: 190px; object-fit: cover;"
                        >
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-info text-dark mb-2 align-self-start"><?= htmlspecialchars($destinasi_unggulan['kategori']) ?></span>
                            <h3 class="h6 card-title"><?= htmlspecialchars($destinasi_unggulan['nama']) ?></h3>
                            <p class="card-text small text-muted flex-grow-1"><?= htmlspecialchars($destinasi_unggulan['deskripsi']) ?></p>
                            <a href="destinasi.php" class="btn btn-sm btn-outline-primary mt-2">Lihat Destinasi</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($kuliner_unggulan): ?>
                <div class="col-md-6">
                    <div class="card h-100 border">
                        <img
                            src="<?= htmlspecialchars($kuliner_unggulan['gambar']) ?>"
                            alt="<?= htmlspecialchars($kuliner_unggulan['nama']) ?>"
                            class="card-img-top img-fluid bg-light"
                            style="height: 190px; object-fit: cover;"
                        >
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-warning text-dark mb-2 align-self-start"><?= htmlspecialchars($kuliner_unggulan['jenis']) ?></span>
                            <h3 class="h6 card-title"><?= htmlspecialchars($kuliner_unggulan['nama']) ?></h3>
                            <p class="card-text small text-muted flex-grow-1"><?= htmlspecialchars($kuliner_unggulan['cerita']) ?></p>
                            <a href="kuliner.php" class="btn btn-sm btn-outline-warning text-dark mt-2">Lihat Kuliner</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="p-4 bg-white border rounded-3 shadow-sm h-100">
            <h2 class="h6 fw-bold mb-3">Navigasi Cepat</h2>
            <div class="list-group list-group-flush mb-3">
                <a href="destinasi.php" class="list-group-item list-group-item-action px-0">Destinasi &amp; Sejarah</a>
                <a href="kuliner.php" class="list-group-item list-group-item-action px-0">Kuliner Khas</a>
                <a href="budaya.php" class="list-group-item list-group-item-action px-0">Budaya Betawi</a>
                <a href="kuis.php" class="list-group-item list-group-item-action px-0">Kuis Interaktif</a>
                <a href="about.php" class="list-group-item list-group-item-action px-0">About Us</a>
                <a href="contact.php" class="list-group-item list-group-item-action px-0">Contact Us</a>
            </div>
            <div class="p-3 bg-light rounded-2 small text-muted">
                Tip: buka menu <strong>Destinasi</strong> lalu klik <em>Baca Sejarah</em> untuk melihat riwayat lengkap tiap lokasi.
            </div>
        </div>
    </div>
</div>

<!-- Row 4 (12): Ajakan Penutup Singkat -->
<div class="row">
    <div class="col-12">
        <div class="p-3 p-md-4 bg-white border rounded-3 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <strong>Siap menguji wawasan tentang Jakarta?</strong>
                <span class="text-muted">Coba kuis 10 soal atau kirim saran dan komentar untuk tim kami.</span>
            </div>
            <div class="d-flex gap-2">
                <a href="kuis.php" class="btn btn-sm btn-success">Mulai Kuis</a>
                <a href="contact.php" class="btn btn-sm btn-outline-secondary">Hubungi Kami</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>