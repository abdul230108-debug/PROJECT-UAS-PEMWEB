<?php
$pageTitle = 'Destinasi - Jelajah Jakarta';

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/header.php';

// Ambil pilihan kategori dari URL ($_GET), jika tidak ada set ke 'Semua'
$kategori_dipilih = isset($_GET['kategori']) ? $_GET['kategori'] : 'Semua';
?>

<h2 class="mb-3">Daftar Destinasi Wisata Jakarta</h2>

<!-- Form Filter Kategori -->
<form method="GET" action="destinasi.php" class="row g-2 mb-4">
    <div class="col-auto">
        <select name="kategori" class="form-select">
            <option value="Semua" <?= $kategori_dipilih == 'Semua' ? 'selected' : '' ?>>Semua Kategori</option>
            <option value="Sejarah" <?= $kategori_dipilih == 'Sejarah' ? 'selected' : '' ?>>Sejarah</option>
            <option value="Hiburan" <?= $kategori_dipilih == 'Hiburan' ? 'selected' : '' ?>>Hiburan</option>
            <option value="Edukasi" <?= $kategori_dipilih == 'Edukasi' ? 'selected' : '' ?>>Edukasi</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Filter</button>
    </div>
</form>

<!-- Tampilkan Kartu Wisata -->
<div class="row">
    <?php foreach ($daftar_wisata as $index => $wisata): ?>
        <?php if ($kategori_dipilih == 'Semua' || $wisata['kategori'] == $kategori_dipilih): ?>
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <img
                    src="<?= htmlspecialchars($wisata['gambar']) ?>"
                    class="card-img-top img-fluid bg-light"
                    alt="Foto <?= htmlspecialchars($wisata['nama']) ?>"
                    style="height: auto; object-fit: contain;"
                >
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-info text-dark mb-2 align-self-start"><?= htmlspecialchars($wisata['kategori']) ?></span>
                    <h5 class="card-title"><?= htmlspecialchars($wisata['nama']) ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($wisata['lokasi']) ?></h6>
                    <p class="card-text flex-grow-1"><?= htmlspecialchars($wisata['deskripsi']) ?></p>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <p class="fw-bold text-success mb-0">
                            <?= $wisata['harga'] > 0 ? 'Tiket: Rp ' . number_format($wisata['harga'], 0, ',', '.') : 'Tiket: Gratis' ?>
                        </p>
                        <!-- Tombol Buka Modal Sejarah -->
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalSejarah<?= $index ?>"
                        >
                            Baca Sejarah
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Sejarah Lengkap -->
        <div class="modal fade" id="modalSejarah<?= $index ?>" tabindex="-1" aria-labelledby="labelSejarah<?= $index ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="labelSejarah<?= $index ?>">Sejarah <?= htmlspecialchars($wisata['nama']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <img
                            src="<?= htmlspecialchars($wisata['gambar']) ?>"
                            class="img-fluid rounded mb-3 w-100"
                            alt="Foto <?= htmlspecialchars($wisata['nama']) ?>"
                            style="max-height: 320px; object-fit: contain;"
                        >
                        <p style="text-align: justify;"><?= htmlspecialchars($wisata['sejarah']) ?></p>
                        <small class="text-muted">
                            Sumber:
                            <a href="<?= htmlspecialchars($wisata['sumber']) ?>" target="_blank" rel="noopener noreferrer">
                                <?= htmlspecialchars($wisata['sumber']) ?>
                            </a>
                        </small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>