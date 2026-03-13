<?php
/**
 * @package    SimpegKampus
 * @author     Made Ryan Wiranatha
 * @version    1.0.0
 * Halaman Laporan Kepegawaian Kampus.
 */
require_once __DIR__ . '/bootstrap.php';
use SimpegKampus\Models\Pegawai;

$model      = new Pegawai();
$semua      = $model->getAll();
$statStatus = $model->getStatStatus();
$statUnit   = $model->getStatUnitKerja();

// Rekap per jabatan menggunakan foreach + array (persyaratan d & f)
$perJabatan = [];
foreach ($semua as $p) {
    $j = $p['jabatan'];
    if (!isset($perJabatan[$j])) $perJabatan[$j] = 0;
    $perJabatan[$j]++;
}
arsort($perJabatan);

// Rekap per pendidikan
$perPendidikan = [];
foreach ($semua as $p) {
    $pend = $p['pendidikan'] ?: 'Tidak Diisi';
    if (!isset($perPendidikan[$pend])) $perPendidikan[$pend] = 0;
    $perPendidikan[$pend]++;
}

// Hitung dosen vs staf menggunakan do-while (persyaratan d)
$totalDosen = 0; $totalStaf = 0;
$keys = array_keys($perJabatan);
if (!empty($keys)) {
    $i = 0;
    do {
        if (str_contains($keys[$i], 'Dosen')) {
            $totalDosen += $perJabatan[$keys[$i]];
        } else {
            $totalStaf  += $perJabatan[$keys[$i]];
        }
        $i++;
    } while ($i < count($keys));
}

$hal = 'laporan';
require_once __DIR__ . '/layout_top.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title"><i class="fas fa-chart-bar me-2 text-primary"></i>Laporan Kepegawaian</h2>
        <p class="page-sub">Rekap data pegawai kampus per <?= date('d F Y') ?></p>
    </div>
    <button class="btn btn-outline-secondary no-print" onclick="window.print()">
        <i class="fas fa-print me-1"></i>Cetak
    </button>
</div>

<!-- Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card shadow-sm text-center p-3">
            <div class="text-primary fs-3 mb-1"><i class="fas fa-users"></i></div>
            <div class="fw-bold fs-4"><?= count($semua) ?></div>
            <div class="text-muted small">Total Pegawai</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm text-center p-3">
            <div class="text-success fs-3 mb-1"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="fw-bold fs-4"><?= $totalDosen ?></div>
            <div class="text-muted small">Dosen</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm text-center p-3">
            <div class="text-warning fs-3 mb-1"><i class="fas fa-user-tie"></i></div>
            <div class="fw-bold fs-4"><?= $totalStaf ?></div>
            <div class="text-muted small">Staf</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm text-center p-3">
            <div class="text-success fs-3 mb-1"><i class="fas fa-user-check"></i></div>
            <div class="fw-bold fs-4"><?= $statStatus['Aktif'] ?></div>
            <div class="text-muted small">Aktif</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Status -->
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header">
                <h6 class="ch-title"><i class="fas fa-circle-dot me-2 text-success"></i>Rekap Status</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Status</th><th class="text-center">Jumlah</th><th class="text-end">%</th></tr></thead>
                    <tbody>
                    <?php
                    $tot = array_sum($statStatus);
                    foreach ($statStatus as $s => $jml):
                        $pct = $tot > 0 ? round($jml/$tot*100) : 0;
                    ?>
                    <tr>
                        <td><?= statusBadge($s) ?></td>
                        <td class="text-center fw-bold"><?= $jml ?></td>
                        <td class="text-end text-muted small"><?= $pct ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pendidikan -->
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header">
                <h6 class="ch-title"><i class="fas fa-graduation-cap me-2 text-info"></i>Rekap Pendidikan</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Pendidikan</th><th class="text-center">Jumlah</th></tr></thead>
                    <tbody>
                    <?php foreach ($perPendidikan as $pend => $jml): ?>
                    <tr>
                        <td class="fw-semibold small"><?= clean($pend) ?></td>
                        <td class="text-center"><span class="badge bg-info text-dark"><?= $jml ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Unit Kerja -->
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header">
                <h6 class="ch-title"><i class="fas fa-building me-2 text-warning"></i>Rekap Unit Kerja</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Unit Kerja</th><th class="text-center">Jumlah</th></tr></thead>
                    <tbody>
                    <?php foreach ($statUnit as $unit => $jml): ?>
                    <tr>
                        <td class="small fw-semibold"><?= clean($unit) ?></td>
                        <td class="text-center"><span class="badge bg-warning text-dark"><?= $jml ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Lengkap -->
<div class="card shadow-sm">
    <div class="card-header">
        <h6 class="ch-title"><i class="fas fa-list me-2 text-primary"></i>Daftar Seluruh Pegawai</h6>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover dt mb-0">
            <thead>
                <tr>
                    <th>#</th><th>NIP</th><th>Nama</th><th>Jabatan</th>
                    <th>Unit Kerja</th><th>Pendidikan</th><th>Tgl Masuk</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($semua as $i => $p): ?>
            <tr>
                <td class="text-muted small"><?= $i+1 ?></td>
                <td class="small"><code><?= clean($p['nip']) ?></code></td>
                <td class="fw-semibold small"><?= clean($p['nama']) ?></td>
                <td class="small"><?= clean($p['jabatan']) ?></td>
                <td class="small text-muted"><?= clean($p['unit_kerja']) ?></td>
                <td class="small text-center"><?= clean($p['pendidikan'] ?? '-') ?></td>
                <td class="small"><?= tglIndo($p['tgl_masuk']) ?></td>
                <td><?= statusBadge($p['status']) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/layout_bot.php'; ?>
