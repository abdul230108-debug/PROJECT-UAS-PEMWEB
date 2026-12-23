<?php
$pageTitle = 'Contact Us - Jelajah Jakarta';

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
        'github' => 'https://github.com/USERNAME_GH_NIKEN',
    ],
    [
        'nama'   => 'Sarah Qonita',
        'role'   => 'Ketua',
        'foto'   => 'gambar/foto4.jpeg',
        'ig'     => 'https://instagram.com/srahqnita',
        'github' => 'https://github.com/USERNAME_GH_SARAH',
    ],
    [
        'nama'   => 'Maudy Nurfadillah Adian',
        'role'   => 'Anggota',
        'foto'   => 'gambar/foto3.jpeg',
        'ig'     => 'https://instagram.com/nrfdil.aa',
        'github' => 'https://github.com/USERNAME_GH_MAUDY',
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

<main class="container py-4 flex-grow-1">
  <section class="contact-hero p-4 p-md-5 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
      <div>
        <span class="badge rounded-pill text-bg-dark mb-2">KELOMPOK 3</span>
        <h1 class="h2 fw-bold mb-1">Contact Us</h1>
        <p class="text-secondary mb-0">DM Instagram atau cek GitHub tim Jelajah Jakarta.</p>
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
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>