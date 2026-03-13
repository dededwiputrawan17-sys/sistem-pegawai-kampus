<?php
/**
 * @package    SimpegKampus
 * @author     Made Ryan Wiranatha
 * @version    1.0.0
 * Dashboard utama SIMPEG Kampus.
 */
require_once __DIR__ . '/bootstrap.php';
use SimpegKampus\Models\Pegawai;

$model      = new Pegawai();
$semua      = $model->getAll();
$total      = $model->count();
$statStatus = $model->getStatStatus();
$statUnit   = $model->getStatUnitKerja();

// 6 pegawai terbaru — array_slice (persyaratan f)
$terbaru = array_slice($semua, 0, 6);

// Hitung dosen & staf menggunakan foreach + if-else (persyaratan d)
$totalDosen = 0;
$totalStaf  = 0;
foreach ($semua as $p) {
    if (str_contains($p['jabatan'], 'Dosen')) {
        $totalDosen++;
    } else {
        $totalStaf++;
    }
}

$hal = 'dashboard';
require_once __DIR__ . '/layout_top.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title"><i class="fas fa-home me-2 text-primary"></i>Dashboard</h2>
        <p class="page-sub">Ringkasan data kepegawaian kampus</p>
    </div>
</div>

<?= flashMessage() ?>

<!-- Statistik -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="sc s-blue shadow-sm">
            <div class="sc-ico"><i class="fas fa-users"></i></div>
            <div><div class="sc-val"><?= $total ?></div><div class="sc-lbl">Total Pegawai</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sc s-green shadow-sm">
            <div class="sc-ico"><i class="fas fa-chalkboard-teacher"></i></div>
            <div><div class="sc-val"><?= $totalDosen ?></div><div class="sc-lbl">Dosen</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sc s-amber shadow-sm">
            <div class="sc-ico"><i class="fas fa-user-tie"></i></div>
            <div><div class="sc-val"><?= $totalStaf ?></div><div class="sc-lbl">Staf</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sc s-red shadow-sm">
            <div class="sc-ico"><i class="fas fa-user-check"></i></div>
            <div><div class="sc-val"><?= $statStatus['Aktif'] ?></div><div class="sc-lbl">Pegawai Aktif</div></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Pegawai Terbaru -->
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="ch-title"><i class="fas fa-clock me-2 text-primary"></i>Pegawai Terbaru</h6>
                <a href="pegawai.php" class="btn btn-sm btn-outline-primary no-print">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>#</th><th>Pegawai</th><th>Jabatan</th><th>Unit Kerja</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    <?php if (empty($terbaru)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data.</td></tr>
                    <?php else: ?>
                        <?php foreach ($terbaru as $i => $p): ?>
                        <tr>
                            <td class="text-muted"><?= $i+1 ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar"><?= strtoupper(substr($p['nama'], 0, 1)) ?></div>
                                    <div>
                                        <div class="fw-semibold small"><?= clean($p['nama']) ?></div>
                                        <div class="text-muted" style="font-size:.72rem"><?= clean($p['nip']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="small"><?= clean($p['jabatan']) ?></td>
                            <td class="small text-muted"><?= clean($p['unit_kerja']) ?></td>
                            <td><?= statusBadge($p['status']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Sidebar stats -->
    <div class="col-lg-4">
        <!-- Status -->
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h6 class="ch-title"><i class="fas fa-circle-dot me-2 text-success"></i>Status Kepegawaian</h6>
            </div>
            <ul class="list-group list-group-flush">
            <?php foreach ($statStatus as $s => $jml): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                    <?= statusBadge($s) ?>
                    <span class="fw-bold text-muted"><?= $jml ?> orang</span>
                </li>
            <?php endforeach; ?>
            </ul>
        </div>

        <!-- Top Unit Kerja -->
        <div class="card shadow-sm">
            <div class="card-header">
                <h6 class="ch-title"><i class="fas fa-building me-2 text-warning"></i>Unit Kerja Terbanyak</h6>
            </div>
            <ul class="list-group list-group-flush">
            <?php
            $topUnit = array_slice($statUnit, 0, 5, true);
            foreach ($topUnit as $unit => $jml):
            ?>
                <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-2">
                    <span class="small fw-semibold"><?= clean($unit) ?></span>
                    <span class="badge bg-primary rounded-pill"><?= $jml ?></span>
                </li>
            <?php endforeach; ?>
            <?php if (empty($topUnit)): ?>
                <li class="list-group-item text-center text-muted small">Belum ada data</li>
            <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layout_bot.php'; ?>
