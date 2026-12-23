<?php
$pageTitle = 'Kuis - Jelajah Jakarta';

$soalKuis = [
    [
        'id'    => 'q1',
        'topik' => 'Budaya',
        'tanya' => 'Pakaian harian khas pria Betawi yang terdiri dari baju koko polos, celana batik, peci, dan sarung selempang disebut apa?',
        'opsi'  => [
            'A' => 'Baju Sadariah',
            'B' => 'Beskap Sunda',
            'C' => 'Teluk Belanga',
        ],
        'kunci' => 'A',
        'bahas' => 'Baju Sadariah identik dengan kesederhanaan dan pengaruh budaya Melayu-Islam di Betawi.',
    ],
    [
        'id'    => 'q2',
        'topik' => 'Budaya',
        'tanya' => 'Atasan kebaya berlengan panjang dengan bordir bunga khas perpaduan Betawi dan Tionghoa adalah...',
        'opsi'  => [
            'A' => 'Kebaya Kartini',
            'B' => 'Kebaya Encim',
            'C' => 'Kebaya Labuh',
        ],
        'kunci' => 'B',
        'bahas' => 'Kebaya Encim mencerminkan akulturasi budaya Betawi dan Peranakan Tionghoa.',
    ],
    [
        'id'    => 'q3',
        'topik' => 'Budaya',
        'tanya' => 'Hiasan kepala bertabur kembang goyang pada pengantin wanita adat Betawi (Care None) melambangkan...',
        'opsi'  => [
            'A' => 'Kemewahan dan kebahagiaan pernikahan',
            'B' => 'Tanda duka cita keluarga',
            'C' => 'Pakaian perang kerajaan',
        ],
        'kunci' => 'A',
        'bahas' => 'Dandanan Care None menggambarkan kemeriahan, kehormatan, dan akulturasi budaya.',
    ],
    [
        'id'    => 'q4',
        'topik' => 'Budaya',
        'tanya' => 'Pakaian adat pengantin pria Betawi yang identik dengan jubah panjang dan nuansa keagamaan adalah...',
        'opsi'  => [
            'A' => 'Dandanan Care Haji',
            'B' => 'Baju Kurung',
            'C' => 'Surjan Lurik',
        ],
        'kunci' => 'A',
        'bahas' => 'Dandanan Care Haji melambangkan kewibawaan dan doa keberkahan dalam pernikahan adat.',
    ],
    [
        'id'    => 'q5',
        'topik' => 'Kuliner',
        'tanya' => 'Minuman rempah khas Betawi berwarna kemerahan yang tidak mengandung alkohol adalah...',
        'opsi'  => [
            'A' => 'Es Doger',
            'B' => 'Bir Pletok',
            'C' => 'Sekoteng',
        ],
        'kunci' => 'B',
        'bahas' => 'Bir Pletok dibuat dari jahe, secang, dan rempah—aman dan halal.',
    ],
    [
        'id'    => 'q6',
        'topik' => 'Kuliner',
        'tanya' => 'Makanan khas Betawi berbahan dasar beras ketan, telur, dan ebi yang dipanggang di atas arang adalah...',
        'opsi'  => [
            'A' => 'Kerak Telor',
            'B' => 'Lontong Sayur',
            'C' => 'Nasi Uduk',
        ],
        'kunci' => 'A',
        'bahas' => 'Kerak Telor sering dijumpai saat acara budaya dan perayaan HUT Jakarta.',
    ],
    [
        'id'    => 'q7',
        'topik' => 'Kuliner',
        'tanya' => 'Hidangan berkuah santan atau susu khas Betawi yang biasanya berisi daging sapi dan jeroan adalah...',
        'opsi'  => [
            'A' => 'Soto Kudus',
            'B' => 'Soto Betawi',
            'C' => 'Coto Makassar',
        ],
        'kunci' => 'B',
        'bahas' => 'Soto Betawi punya ciri kuah gurih kaya rempah dengan tambahan emping dan tomat.',
    ],
    [
        'id'    => 'q8',
        'topik' => 'Destinasi',
        'tanya' => 'Kawasan wisata sejarah di Jakarta Barat yang terkenal dengan bangunan tua bergaya kolonial adalah...',
        'opsi'  => [
            'A' => 'Setu Babakan',
            'B' => 'Kota Tua',
            'C' => 'Pulau Tidung',
        ],
        'kunci' => 'B',
        'bahas' => 'Kota Tua menjadi pusat sejarah Batavia dan museum di Jakarta Barat.',
    ],
    [
        'id'    => 'q9',
        'topik' => 'Destinasi',
        'tanya' => 'Kawasan perkampungan budaya Betawi di Jakarta Selatan yang memiliki danau dan rumah adat adalah...',
        'opsi'  => [
            'A' => 'Setu Babakan',
            'B' => 'Ancol',
            'C' => 'Ragunan',
        ],
        'kunci' => 'A',
        'bahas' => 'Setu Babakan menjadi salah satu pusat pelestarian budaya Betawi di Jakarta.',
    ],
    [
        'id'    => 'q10',
        'topik' => 'Destinasi',
        'tanya' => 'Tugu peringatan di tengah Lapangan Medan Merdeka Jakarta Pusat yang berujung lidah api berlapis emas adalah...',
        'opsi'  => [
            'A' => 'Tugu Tani',
            'B' => 'Monas',
            'C' => 'Patung Dirgantara',
        ],
        'kunci' => 'B',
        'bahas' => 'Monumen Nasional (Monas) menjadi ikon utama sekaligus titik referensi wisata Jakarta.',
    ],
];

$jawabanUser = [];
$sudahSubmit = false;
$skor = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sudahSubmit = true;
    foreach ($soalKuis as $soal) {
        $id = $soal['id'];
        $pilih = $_POST[$id] ?? '';
        $jawabanUser[$id] = $pilih;
        if ($pilih === $soal['kunci']) {
            $skor++;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="container py-4 flex-grow-1">
  <div class="p-4 mb-4 bg-light border rounded-4">
    <h1 class="h3 fw-bold mb-1">Kuis Jelajah Jakarta</h1>
    <p class="text-muted mb-0">
      Tes singkat (10 soal) seputar budaya, kuliner, dan destinasi Jakarta.
    </p>
  </div>

  <?php if ($sudahSubmit): ?>
    <div class="alert alert-info rounded-4 mb-4" role="alert">
      <strong>Skor kamu: <?= $skor ?> / <?= count($soalKuis) ?></strong>
      <?php if ($skor >= 8): ?>
        — Mantap, sudah siap jadi pemandu wisata mini!
      <?php elseif ($skor >= 5): ?>
        — Lumayan, cek pembahasan di bawah biar makin pas.
      <?php else: ?>
        — Yuk baca lagi halaman Budaya, Kuliner, dan Destinasi.
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <form method="post" action="kuis.php">
    <div class="d-flex flex-column gap-3">
      <?php foreach ($soalKuis as $index => $soal): ?>
        <?php
        $id = $soal['id'];
        $pilih = $jawabanUser[$id] ?? '';
        $benar = $sudahSubmit && ($pilih === $soal['kunci']);
        ?>
        <div class="card shadow-sm rounded-4">
          <div class="card-body p-4">
            <span class="badge text-bg-secondary mb-2">
              <?= htmlspecialchars($soal['topik'], ENT_QUOTES, 'UTF-8') ?>
            </span>
            <h2 class="h6 fw-bold mb-3">
              <?= ($index + 1) . '. ' . htmlspecialchars($soal['tanya'], ENT_QUOTES, 'UTF-8') ?>
            </h2>

            <?php foreach ($soal['opsi'] as $huruf => $teks): ?>
              <?php $inputId = $id . '_' . $huruf; ?>
              <div class="form-check mb-2">
                <input
                  class="form-check-input"
                  type="radio"
                  name="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>"
                  id="<?= htmlspecialchars($inputId, ENT_QUOTES, 'UTF-8') ?>"
                  value="<?= htmlspecialchars($huruf, ENT_QUOTES, 'UTF-8') ?>"
                  <?= $pilih === $huruf ? 'checked' : '' ?>
                >
                <label class="form-check-label" for="<?= htmlspecialchars($inputId, ENT_QUOTES, 'UTF-8') ?>">
                  <strong><?= $huruf ?>.</strong> <?= htmlspecialchars($teks, ENT_QUOTES, 'UTF-8') ?>
                </label>
              </div>
            <?php endforeach; ?>

            <?php if ($sudahSubmit): ?>
              <div class="mt-3 p-3 rounded-3 <?= $benar ? 'bg-success-subtle text-success-emphasis' : 'bg-warning-subtle text-warning-emphasis' ?> small">
                <strong><?= $benar ? 'Benar!' : 'Kurang tepat.' ?></strong>
                Jawaban: <strong><?= $soal['kunci'] ?></strong>.
                <?= htmlspecialchars($soal['bahas'], ENT_QUOTES, 'UTF-8') ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="mt-4 d-flex gap-2">
      <button type="submit" class="btn btn-primary">Cek Jawaban</button>
      <?php if ($sudahSubmit): ?>
        <a href="kuis.php" class="btn btn-outline-secondary">Ulangi Kuis</a>
      <?php endif; ?>
    </div>
  </form>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>