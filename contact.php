<?php
$pageTitle = 'Contact Us - Jelajah Jakarta';

$namaInput = '';
$komentarInput = '';
$pesanError = '';
$sudahKirim = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaInput = trim($_POST['nama'] ?? '');
    $komentarInput = trim($_POST['komentar'] ?? '');

    if ($namaInput === '' || $komentarInput === '') {
        $pesanError = 'Nama dan komentar tidak boleh kosong.';
    } else {
        $sudahKirim = true;
    }
}

$timSosmed = [
    [
        'nama'   => 'Abdul Rahman',
        'role'   => 'Anggota',
        'foto'   => 'gambar/foto1.jpeg',
        'ig'     => 'https://instagram.com/_dulrhman',
        'github' => 'https://github.com/abdul230108-debug',
    ],
    [
        'nama'   => 'Maufal Rizki Maula',
        'role'   => 'Anggota',
        'foto'   => 'gambar/foto5.jpeg',
        'ig'     => 'https://instagram.com/mauuffalrzky_',
        'github' => 'https://github.com/maufalrizkim-bit',
    ],
    [
        'nama'   => 'Niken Ayu Lestari',
        'role'   => 'Anggota',
        'foto'   => 'gambar/foto2.jpeg',
        'ig'     => 'https://instagram.com/kennnn_ra',
        'github' => 'https://github.com/nikenayulestari272008-eng',
    ],
    [
        'nama'   => 'Sarah Qonita',
        'role'   => 'Ketua',
        'foto'   => 'gambar/foto4.jpeg',
        'ig'     => 'https://instagram.com/srahqnita',
        'github' => 'https://github.com/sarahqonita04',
    ],
    [
        'nama'   => 'Maudy Nurfadillah Adian',
        'role'   => 'Anggota',
        'foto'   => 'gambar/foto3.jpeg',
        'ig'     => 'https://instagram.com/nrfdil.aa',
        'github' => 'https://github.com/0110126008-glitch',
    ],
];

require_once __DIR__ . '/includes/header.php';
?>

<style>
  .contact-hero {
    background: linear-gradient(135deg, #eef2ff 0%, #fdf2f8 55%, #ecfeff 100%);
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 1.5rem;
  }
  .member-card {
    border: 1px solid rgba(15, 23, 42, 0.08);
    border-radius: 1.25rem;
  }
  .member-avatar {
    width: 56px;
    height: 56px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #f1f5f9;
    flex-shrink: 0;
  }
  .pill-btn {
    border-radius: 999px;
  }
</style>

<section class="contact-hero p-4 p-md-5 mb-4">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
      <span class="badge rounded-pill text-bg-dark mb-2">KELOMPOK 3</span>
      <h1 class="h2 fw-bold mb-1">Contact Us</h1>
      <p class="text-secondary mb-0">Kirim pesan/komentar untuk kami, atau hubungi tim lewat Instagram &amp; GitHub.</p>
    </div>
    <a
      href="https://github.com/abdul230108-debug/PROJECT-UAS-PEMWEB"
      target="_blank"
      rel="noopener"
      class="btn btn-dark pill-btn px-4"
    >
      Repo PROJECT-UAS-PEMWEB
    </a>
  </div>
</section>

<!-- Form Nama & Komentar (Wajib $_POST) -->
<section class="card shadow-sm rounded-4 mb-4">
  <div class="card-body p-4">
    <h2 class="h5 fw-bold mb-3">Kirim Pesan atau Komentar</h2>

    <?php if ($pesanError !== ''): ?>
      <div class="alert alert-danger rounded-3" role="alert">
        <?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <?php if ($sudahKirim): ?>
      <div class="alert alert-success rounded-3" role="alert">
        <div class="fw-bold mb-1">Terima kasih, pesan kamu berhasil diterima!</div>
        <div><strong>Nama:</strong> <?= htmlspecialchars($namaInput, ENT_QUOTES, 'UTF-8') ?></div>
        <div><strong>Komentar:</strong> <?= nl2br(htmlspecialchars($komentarInput, ENT_QUOTES, 'UTF-8')) ?></div>
      </div>
    <?php endif; ?>

    <form method="post" action="contact.php" novalidate>
      <div class="mb-3">
        <label for="nama" class="form-label fw-semibold">Nama</label>
        <input
          type="text"
          class="form-control"
          id="nama"
          name="nama"
          value="<?= htmlspecialchars($sudahKirim ? '' : $namaInput, ENT_QUOTES, 'UTF-8') ?>"
          placeholder="Masukkan nama lengkap kamu"
          required
        >
      </div>
      <div class="mb-3">
        <label for="komentar" class="form-label fw-semibold">Komentar</label>
        <textarea
          class="form-control"
          id="komentar"
          name="komentar"
          rows="3"
          placeholder="Tulis saran, pertanyaan, atau komentar kamu..."
          required
        ><?= htmlspecialchars($sudahKirim ? '' : $komentarInput, ENT_QUOTES, 'UTF-8') ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary pill-btn px-4">Kirim Pesan</button>
    </form>
  </div>
</section>

<!-- Daftar Tim Kelompok 3 -->
<h2 class="h5 fw-bold mb-3">Tim Kelompok 3</h2>
<div class="row g-3 row-cols-1 row-cols-md-2 row-cols-lg-3">
  <?php foreach ($timSosmed as $anggota): ?>
    <div class="col">
      <div class="card member-card shadow-sm h-100">
        <div class="card-body p-4 d-flex flex-column justify-content-between gap-3">
          <div class="d-flex align-items-center gap-3">
            <img
              src="<?= htmlspecialchars($anggota['foto'], ENT_QUOTES, 'UTF-8') ?>"
              alt="Foto <?= htmlspecialchars($anggota['nama'], ENT_QUOTES, 'UTF-8') ?>"
              class="member-avatar"
              loading="lazy"
              onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($anggota['nama']) ?>&background=0f172a&color=fff&size=128';"
            >
            <div>
              <div class="fw-bold text-dark">
                <?= htmlspecialchars($anggota['nama'], ENT_QUOTES, 'UTF-8') ?>
              </div>
              <div class="text-muted small">
                <?= htmlspecialchars($anggota['role'], ENT_QUOTES, 'UTF-8') ?>
              </div>
            </div>
          </div>
          <div class="d-flex gap-2">
            <a
              href="<?= htmlspecialchars($anggota['ig'], ENT_QUOTES, 'UTF-8') ?>"
              target="_blank"
              rel="noopener"
              class="btn btn-sm btn-outline-dark pill-btn px-3"
            >
              IG
            </a>
            <a
              href="<?= htmlspecialchars($anggota['github'], ENT_QUOTES, 'UTF-8') ?>"
              target="_blank"
              rel="noopener"
              class="btn btn-sm btn-dark pill-btn px-3"
            >
              GitHub
            </a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>