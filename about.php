<?php
include 'includes/data.php';
include 'includes/header.php';
?>

<h2 class="mb-4">Tim Pengembang</h2>
<div class="row">
    <?php foreach ($anggota_tim as $anggota): ?>
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <img
                src="<?= htmlspecialchars($anggota['foto']) ?>"
                class="card-img-top bg-light p-2"
                alt="Foto <?= htmlspecialchars($anggota['nama']) ?>"
                style="height: 250px; object-fit: contain;"
            >
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($anggota['nama']) ?></h5>
                <p class="card-text text-muted mb-1">NIM: <?= htmlspecialchars($anggota['nim']) ?></p>
                <span class="badge bg-secondary"><?= htmlspecialchars($anggota['peran']) ?></span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>