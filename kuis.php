<?php
include 'includes/header.php';

$soal_kuis = [
    [
        "pertanyaan" => "Siapa tokoh yang namanya diabadikan saat Kesultanan Demak merebut Sunda Kelapa pada 1526 dan menamainya Jayakarta?",
        "pilihan" => [
            "A" => "Fatahillah",
            "B" => "Ali Sadikin",
            "C" => "Jan Pieterszoon Coen"
        ],
        "jawaban" => "A",
        "pembahasan" => "Pada 1526, Fatahillah menyerang Sunda Kelapa dan menamainya Jayakarta."
    ],
    [
        "pertanyaan" => "Kawasan Setu Babakan diresmikan sebagai Pusat Perkampungan Betawi pada tahun berapa?",
        "pilihan" => [
            "A" => "1975",
            "B" => "1992",
            "C" => "2004"
        ],
        "jawaban" => "C",
        "pembahasan" => "Setu Babakan ditetapkan sebagai Pusat Perkampungan Betawi pada 2004 bersamaan dengan HUT DKI ke-474."
    ],
    [
        "pertanyaan" => "Siapa yang menggagas pendirian Taman Mini Indonesia Indah (TMII)?",
        "pilihan" => [
            "A" => "Siti Hartinah (Ibu Tien Soeharto)",
            "B" => "Sarwoko Martokoesoemo",
            "C" => "Adriaan Valckenier"
        ],
        "jawaban" => "A",
        "pembahasan" => "TMII digagas oleh Ibu Tien Soeharto dan diresmikan pada April 1975."
    ],
    [
        "pertanyaan" => "Kuliner khas Jakarta mana yang dimasak dari beras ketan, telur bebek, ebi, dan serundeng di atas bara arang?",
        "pilihan" => [
            "A" => "Asinan Betawi",
            "B" => "Kerak Telor",
            "C" => "Bir Pletok"
        ],
        "jawaban" => "B",
        "pembahasan" => "Kerak Telor diolah dari beras ketan, telur bebek, ebi, dan serundeng."
    ],
    [
        "pertanyaan" => "Minuman rempah tradisional Betawi tanpa alkohol yang terbuat dari jahe, kayu secang, dan serai adalah...",
        "pilihan" => [
            "A" => "Es Selendang Mayang",
            "B" => "Bir Pletok",
            "C" => "Es Doger"
        ],
        "jawaban" => "B",
        "pembahasan" => "Bir Pletok adalah minuman rempah hangat khas Betawi tanpa alkohol."
    ]
];

$sudah_submit = ($_SERVER['REQUEST_METHOD'] === 'POST');
$jawaban_user = $_POST['jawaban'] ?? [];
$skor = 0;
$total_soal = count($soal_kuis);

if ($sudah_submit) {
    foreach ($soal_kuis as $idx => $item) {
        if (isset($jawaban_user[$idx]) && $jawaban_user[$idx] === $item['jawaban']) {
            $skor++;
        }
    }
    $nilai = (int) round(($skor / $total_soal) * 100);
}
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <h2 class="mb-2 text-center">Kuis Jelajah Jakarta</h2>
        <p class="text-muted text-center mb-4">Uji pemahamanmu seputar sejarah, destinasi, dan kuliner khas Jakarta.</p>

        <?php if ($sudah_submit): ?>
            <?php
            $kelas_header = $nilai >= 80 ? 'bg-success' : ($nilai >= 60 ? 'bg-warning text-dark' : 'bg-danger');
            $catatan = $nilai >= 80
                ? "Keren! Kamu sudah menguasai cerita dan ikon Jakarta."
                : ($nilai >= 60 ? "Lumayan bagus, cek lagi bagian sejarah di menu Destinasi." : "Yuk baca ulang info Destinasi dan Kuliner lalu coba lagi!");
            ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header <?= $kelas_header ?> text-white fw-semibold">
                    Hasil Kuis: <?= $skor ?> / <?= $total_soal ?> benar (Nilai <?= $nilai ?>)
                </div>
                <div class="card-body">
                    <p class="mb-0"><?= htmlspecialchars($catatan) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="kuis.php" class="card p-4 shadow-sm mb-4">
            <?php foreach ($soal_kuis as $idx => $item): ?>
                <?php
                $pilihan_user = $jawaban_user[$idx] ?? null;
                $benar = $sudah_submit && ($pilihan_user === $item['jawaban']);
                ?>
                <div class="mb-4 pb-3 <?= $idx < $total_soal - 1 ? 'border-bottom' : '' ?>">
                    <p class="fw-semibold mb-2"><?= ($idx + 1) ?>. <?= htmlspecialchars($item['pertanyaan']) ?></p>

                    <?php foreach ($item['pilihan'] as $huruf => $teks): ?>
                        <div class="form-check mb-1">
                            <input
                                class="form-check-input"
                                type="radio"
                                name="jawaban[<?= $idx ?>]"
                                id="soal_<?= $idx ?>_<?= $huruf ?>"
                                value="<?= $huruf ?>"
                                <?= $pilihan_user === $huruf ? 'checked' : '' ?>
                                required
                            >
                            <label class="form-check-label" for="soal_<?= $idx ?>_<?= $huruf ?>">
                                <strong><?= $huruf ?>.</strong> <?= htmlspecialchars($teks) ?>
                            </label>
                        </div>
                    <?php endforeach; ?>

                    <?php if ($sudah_submit): ?>
                        <div class="mt-2 small <?= $benar ? 'text-success' : 'text-danger' ?>">
                            <?= $benar ? 'Jawaban kamu tepat!' : 'Jawaban benar: ' . htmlspecialchars($item['jawaban']) . '.' ?>
                            <span class="text-muted"> — <?= htmlspecialchars($item['pembahasan']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary w-100">Kirim Jawaban</button>
                <?php if ($sudah_submit): ?>
                    <a href="kuis.php" class="btn btn-outline-secondary w-100">Ulangi Kuis</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>