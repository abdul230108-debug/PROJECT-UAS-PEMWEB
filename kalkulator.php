<?php
include 'includes/data.php';
include 'includes/header.php';

$error = "";
$pesan_hasil = "";
$index_terpilih = 0;
$jumlah_orang = 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $index_input = $_POST['wisata'] ?? '';
    $jumlah_orang = (int) ($_POST['jumlah'] ?? 0);

    if ($index_input === '' || !isset($daftar_wisata[$index_input])) {
        $error = "Silakan pilih destinasi wisata yang valid!";
    } elseif ($jumlah_orang <= 0) {
        $error = "Jumlah pengunjung minimal 1 orang!";
    } else {
        $index_terpilih = (int) $index_input;
        $wisata_terpilih = $daftar_wisata[$index_terpilih];
        $total_biaya = $wisata_terpilih['harga'] * $jumlah_orang;

        $label_harga = $wisata_terpilih['harga'] > 0
            ? 'Rp ' . number_format($total_biaya, 0, ',', '.')
            : 'Gratis';

        $pesan_hasil = "Estimasi biaya untuk <strong>" . htmlspecialchars((string) $jumlah_orang) . " orang</strong> ke <strong>" . htmlspecialchars($wisata_terpilih['nama']) . "</strong> adalah <strong>" . $label_harga . "</strong>.";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <h2 class="mb-3 text-center">Kalkulator Estimasi Biaya Wisata</h2>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="kalkulator.php" class="card p-4 shadow-sm mb-4">
            <div class="mb-3">
                <label class="form-label">Pilih Destinasi Wisata</label>
                <select name="wisata" class="form-select" required>
                    <?php foreach ($daftar_wisata as $index => $wisata): ?>
                        <?php
                        $harga_teks = $wisata['harga'] > 0
                            ? 'Rp ' . number_format($wisata['harga'], 0, ',', '.')
                            : 'Gratis';
                        ?>
                        <option value="<?= $index ?>" <?= $index === $index_terpilih ? 'selected' : '' ?>>
                            <?= htmlspecialchars($wisata['nama']) ?> (<?= $harga_teks ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah Pengunjung</label>
                <input
                    type="number"
                    name="jumlah"
                    class="form-control"
                    min="1"
                    value="<?= htmlspecialchars((string) $jumlah_orang) ?>"
                    required
                >
            </div>
            <button type="submit" class="btn btn-primary w-100">Hitung Total</button>
        </form>

        <?php if ($pesan_hasil !== ""): ?>
            <div class="card border-success shadow-sm">
                <div class="card-header bg-success text-white">Hasil Estimasi Biaya</div>
                <div class="card-body">
                    <p class="card-text mb-0"><?= $pesan_hasil ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>