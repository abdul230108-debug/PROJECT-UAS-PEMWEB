<?php
$pageTitle = 'Kuliner - Jelajah Jakarta';

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/header.php';

$jenis_dipilih = isset($_GET['jenis']) ? $_GET['jenis'] : 'Semua';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h2 class="mb-1">Kuliner Khas Jakarta</h2>
        <p class="text-muted mb-0">Rasa legendaris dan cerita singkat di balik tiap sajian.</p>
    </div>

    <form method="GET" action="kuliner.php" class="d-flex gap-2">
        <select name="jenis" class="form-select">
            <option value="Semua" <?= $jenis_dipilih === 'Semua' ? 'selected' : '' ?>>Semua Jenis</option>
            <option value="Makanan Khas" <?= $jenis_dipilih === 'Makanan Khas' ? 'selected' : '' ?>>Makanan Khas</option>
            <option value="Makanan Berkuah" <?= $jenis_dipilih === 'Makanan Berkuah' ? 'selected' : '' ?>>Makanan Berkuah</option>
            <option value="Segar & Pedas Asam" <?= $jenis_dipilih === 'Segar & Pedas Asam' ? 'selected' : '' ?>>Segar & Pedas Asam</option>
            <option value="Minuman Tradisional" <?= $jenis_dipilih === 'Minuman Tradisional' ? 'selected' : '' ?>>Minuman Tradisional</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>
</div>

<div class="row g-4">
    <?php foreach ($daftar_kuliner as $kuliner): ?>
        <?php if ($jenis_dipilih === 'Semua' || $kuliner['jenis'] === $jenis_dipilih): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <img
                    src="<?= htmlspecialchars($kuliner['gambar']) ?>"
                    class="card-img-top"
                    alt="Foto <?= htmlspecialchars($kuliner['nama']) ?>"
                    style="height: 200px; object-fit: cover;"
                    onerror="this.onerror=null;this.src='https://placehold.co/600x200?text=Kuliner+Jakarta';"
                >
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-warning text-dark mb-2 align-self-start"><?= htmlspecialchars($kuliner['jenis']) ?></span>
                    <h5 class="card-title"><?= htmlspecialchars($kuliner['nama']) ?></h5>
                    <small class="text-muted mb-2">Lokasi: <?= htmlspecialchars($kuliner['area']) ?></small>
                    <p class="card-text flex-grow-1"><?= htmlspecialchars($kuliner['cerita']) ?></p>
                    <p class="fw-semibold text-primary mb-0"><?= htmlspecialchars($kuliner['kisaran_harga']) ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>