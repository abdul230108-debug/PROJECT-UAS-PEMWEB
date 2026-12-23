<?php
$pageTitle = 'Budaya Betawi - Jelajah Jakarta';

$bajuAdat = [
    [
        'nama'       => 'Baju Sadariah (Pria)',
        'gambar'     => 'gambar/baju-sadariah.jpg',
        'asal'       => 'Pakaian harian & santai khas pria Betawi',
        'ciri'       => 'Baju koko polos warna cerah atau putih, celana batik longgar, peci hitam, dan sarung batik yang diselempangkan di bahu.',
        'makna'      => 'Melambangkan kesederhanaan, kerendahan hati, serta pengaruh budaya Melayu dan Islam yang kuat di Jakarta.',
        'penggunaan' => 'Dipakai saat acara santai, silaturahmi, hingga perayaan hari besar.',
    ],
    [
        'nama'       => 'Kebaya Encim (Wanita)',
        'gambar'     => 'gambar/encim.jpg',
        'asal'       => 'Pakaian adat wanita Betawi hasil perpaduan budaya',
        'ciri'       => 'Atasan kebaya berlengan panjang dengan bordir bunga di tepi bawah, dipadukan kain batik Betawi warna cerah.',
        'makna'      => 'Mencerminkan keterbukaan, keanggunan, dan akulturasi budaya Betawi dengan Tionghoa (Peranakan) di masa lalu.',
        'penggunaan' => 'Dipakai pada acara resmi, pentas seni, hingga perayaan HUT DKI Jakarta.',
    ],
    [
        'nama'       => 'Dandanan Care Haji (Pengantin Pria)',
        'gambar'     => 'gambar/haji-cowo.jpg',
        'asal'       => 'Pakaian adat pengantin pria Betawi',
        'ciri'       => 'Jubah panjang warna merah atau hijau tua, selendang atau sorban di kepala, serta penutup kepala khas.',
        'makna'      => 'Melambangkan kewibawaan, kehormatan, dan harapan keberkahan bagi pengantin dalam memulai hidup baru.',
        'penggunaan' => 'Khusus upacara pernikahan adat Betawi.',
    ],
    [
        'nama'       => 'Dandanan Care None Pengantin Cine (Pengantin Wanita)',
        'gambar'     => 'gambar/haji-cewe.jpg',
        'asal'       => 'Pakaian adat pengantin wanita Betawi',
        'ciri'       => 'Atasan blus cerah (biasanya merah/emas), rok panjang, serta hiasan kepala besar bertabur kembang goyang.',
        'makna'      => 'Menggambarkan kemewahan, kebahagiaan, dan kekayaan akulturasi budaya Betawi, Tionghoa, dan Arab.',
        'penggunaan' => 'Khusus upacara pernikahan adat Betawi.',
    ],
];

require_once __DIR__ . '/includes/header.php';
?>

<main class="container py-4 flex-grow-1">
  <div class="p-4 mb-4 bg-light border rounded-4">
    <h1 class="h3 fw-bold mb-1"> Baju Adat Betawi</h1>
    <p class="text-muted mb-0">
      Mengenal pakaian adat khas Jakarta.
    </p>
  </div>

  <div class="row g-4">
    <?php foreach ($bajuAdat as $item): ?>
      <div class="col-md-6">
        <div class="card shadow-sm h-100 rounded-4 overflow-hidden">
          <img
            src="<?= htmlspecialchars($item['gambar'], ENT_QUOTES, 'UTF-8') ?>"
            alt="<?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?>"
            class="card-img-top bg-light"
            style="height: 240px; object-fit: contain;"
            loading="lazy"
          >
          <div class="card-body p-4">
            <span class="badge text-bg-dark mb-2">Baju Adat Betawi</span>
            <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-muted small mb-3"><?= htmlspecialchars($item['asal'], ENT_QUOTES, 'UTF-8') ?></p>

            <p class="small mb-2">
              <strong>Ciri Khas:</strong>
              <?= htmlspecialchars($item['ciri'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p class="small mb-2">
              <strong>Makna:</strong>
              <?= htmlspecialchars($item['makna'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <p class="small text-muted mb-0">
              <strong>Biasanya dipakai saat:</strong>
              <?= htmlspecialchars($item['penggunaan'], ENT_QUOTES, 'UTF-8') ?>
            </p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>