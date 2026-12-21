<?php
include 'includes/header.php';

$error = "";
$nama = "";
$komentar = "";
$terkirim = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_input = trim($_POST['nama'] ?? '');
    $komentar_input = trim($_POST['komentar'] ?? '');

    if (empty($nama_input) || empty($komentar_input)) {
        $error = "Nama dan komentar wajib diisi!";
    } else {
        $nama = htmlspecialchars($nama_input);
        $komentar = htmlspecialchars($komentar_input);
        $terkirim = true;
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <h2 class="mb-3 text-center">Hubungi Kami</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="contact.php" class="card p-4 shadow-sm mb-4">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Masukkan nama Anda"
                    value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                >
            </div>
            <div class="mb-3">
                <label class="form-label">Saran / Komentar Wisata</label>
                <textarea
                    name="komentar"
                    class="form-control"
                    rows="4"
                    placeholder="Tulis pesan Anda..."
                ><?= htmlspecialchars($_POST['komentar'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Kirim Pesan</button>
        </form>

        <?php if ($terkirim): ?>
            <div class="card border-success shadow-sm">
                <div class="card-header bg-success text-white">Pesan Berhasil Diterima</div>
                <div class="card-body">
                    <h5 class="card-title">Dari: <?= $nama ?></h5>
                    <p class="card-text mb-0"><?= nl2br($komentar) ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>