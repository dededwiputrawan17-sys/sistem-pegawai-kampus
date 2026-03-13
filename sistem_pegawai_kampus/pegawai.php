<?php
/**
 * @package    SimpegKampus
 * @author     Made Ryan Wiranatha
 * @version    1.0.0
 * Halaman CRUD Data Pegawai.
 */
require_once __DIR__ . '/bootstrap.php';
use SimpegKampus\Models\Pegawai;

$model    = new Pegawai();
$errors   = [];
$editData = null;

// ── Proses Form ───────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah' || $aksi === 'edit') {
        $data = [
            'nip'           => clean($_POST['nip']           ?? ''),
            'nama'          => clean($_POST['nama']          ?? ''),
            'jenis_kelamin' => clean($_POST['jenis_kelamin'] ?? 'L'),
            'jabatan'       => clean($_POST['jabatan']       ?? ''),
            'unit_kerja'    => clean($_POST['unit_kerja']    ?? ''),
            'status'        => clean($_POST['status']        ?? 'Aktif'),
            'pendidikan'    => clean($_POST['pendidikan']    ?? ''),
            'no_hp'         => clean($_POST['no_hp']         ?? ''),
            'email'         => clean($_POST['email']         ?? ''),
            'alamat'        => clean($_POST['alamat']        ?? ''),
            'tgl_masuk'     => clean($_POST['tgl_masuk']     ?? ''),
        ];

        $errors    = $model->validate($data);
        $excludeId = ($aksi === 'edit') ? (int)$_POST['id'] : null;

        // Cek NIP duplikat (percabangan if — persyaratan d)
        if (empty($errors) && $model->isNipExist($data['nip'], $excludeId)) {
            $errors[] = 'NIP sudah terdaftar, gunakan NIP lain.';
        }

        if (empty($errors)) {
            if ($aksi === 'tambah') {
                $model->save($data);
                setFlash('Pegawai <strong>' . $data['nama'] . '</strong> berhasil ditambahkan.', 'success');
            } else {
                $model->update((int)$_POST['id'], $data);
                setFlash('Data <strong>' . $data['nama'] . '</strong> berhasil diperbarui.', 'success');
            }
            redirect('pegawai.php');
        } else {
            if ($aksi === 'edit') {
                $editData = array_merge(['id' => (int)$_POST['id']], $data);
            }
        }
    }

    if ($aksi === 'hapus') {
        $p = $model->getById((int)$_POST['id']);
        $model->delete((int)$_POST['id']);
        setFlash('Pegawai <strong>' . clean($p['nama'] ?? '') . '</strong> berhasil dihapus.', 'success');
        redirect('pegawai.php');
    }
}

if (isset($_GET['edit'])) {
    $editData = $model->getById((int)$_GET['edit']);
}

// Ambil data dengan filter (persyaratan f — array_filter)
$q        = clean($_GET['q']       ?? '');
$fStatus  = clean($_GET['status']  ?? '');
$fUnit    = clean($_GET['unit']    ?? '');

$list = $q ? $model->search($q) : $model->getAll();

if ($fStatus) {
    $list = array_values(array_filter($list, fn($p) => $p['status'] === $fStatus));
}
if ($fUnit) {
    $list = array_values(array_filter($list, fn($p) => $p['unit_kerja'] === $fUnit));
}

$hal = 'pegawai';
require_once __DIR__ . '/layout_top.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title"><i class="fas fa-users me-2 text-primary"></i>Data Pegawai</h2>
        <p class="page-sub">Kelola data dosen dan staf kampus</p>
    </div>
    <button class="btn btn-primary no-print" data-bs-toggle="modal" data-bs-target="#modal" onclick="resetForm()">
        <i class="fas fa-plus me-1"></i>Tambah Pegawai
    </button>
</div>

<?= flashMessage() ?>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<!-- Filter & Cari -->
<div class="card mb-3 no-print">
    <div class="card-body py-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" class="form-control form-control-sm" style="max-width:220px"
                   placeholder="Cari nama, NIP, jabatan..." value="<?= $q ?>">
            <select name="status" class="form-select form-select-sm" style="max-width:150px">
                <option value="">Semua Status</option>
                <?php foreach (Pegawai::$status as $s): ?>
                    <option value="<?= $s ?>" <?= $fStatus===$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
            <select name="unit" class="form-select form-select-sm" style="max-width:200px">
                <option value="">Semua Unit</option>
                <?php foreach (Pegawai::$unitKerja as $u): ?>
                    <option value="<?= $u ?>" <?= $fUnit===$u?'selected':'' ?>><?= $u ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search me-1"></i>Cari</button>
            <?php if ($q || $fStatus || $fUnit): ?>
                <a href="pegawai.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-times me-1"></i>Reset</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Tabel Pegawai -->
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="ch-title">
            <i class="fas fa-table me-2 text-primary"></i>Daftar Pegawai
            <span class="badge bg-primary ms-1"><?= count($list) ?></span>
        </h6>
        <button class="btn btn-sm btn-outline-secondary no-print" onclick="window.print()">
            <i class="fas fa-print me-1"></i>Cetak
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover dt mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pegawai</th>
                        <th>Jabatan</th>
                        <th>Unit Kerja</th>
                        <th>Pendidikan</th>
                        <th>Tgl Masuk</th>
                        <th>Status</th>
                        <th class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($list)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data pegawai.</td></tr>
                <?php else: ?>
                    <?php
                    // For loop (persyaratan d — pengulangan)
                    for ($i = 0; $i < count($list); $i++):
                        $p = $list[$i];
                    ?>
                    <tr>
                        <td class="text-muted small"><?= $i+1 ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar"><?= strtoupper(substr($p['nama'], 0, 1)) ?></div>
                                <div>
                                    <div class="fw-semibold small"><?= clean($p['nama']) ?></div>
                                    <div class="text-muted" style="font-size:.72rem">
                                        <?= clean($p['nip']) ?> &bull;
                                        <?= $p['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="small"><?= clean($p['jabatan']) ?></td>
                        <td class="small text-muted"><?= clean($p['unit_kerja']) ?></td>
                        <td class="small text-center"><?= clean($p['pendidikan'] ?? '-') ?></td>
                        <td class="small"><?= tglIndo($p['tgl_masuk']) ?></td>
                        <td><?= statusBadge($p['status']) ?></td>
                        <td class="text-center no-print">
                            <a href="pegawai.php?edit=<?= $p['id'] ?>"
                               class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="hapus(<?= $p['id'] ?>, '<?= clean($p['nama']) ?>')"
                                    title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endfor; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ── Modal Form Pegawai ── -->
<div class="modal fade" id="modal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="mTitle">
                        <i class="fas fa-user-plus me-2 text-primary"></i>Tambah Pegawai
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="aksi" id="fAksi" value="tambah">
                    <input type="hidden" name="id"   id="fId"   value="">

                    <!-- Baris 1: NIP + Nama -->
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">NIP <span class="text-danger">*</span></label>
                            <input type="text" name="nip" id="fNip" class="form-control"
                                   placeholder="Contoh: 198501012010011001" maxlength="30" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="fNama" class="form-control"
                                   placeholder="Nama lengkap pegawai" required>
                        </div>

                        <!-- Baris 2: JK + Pendidikan + Status -->
                        <div class="col-md-4">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="fJK" class="form-select">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Pendidikan Terakhir</label>
                            <select name="pendidikan" id="fPend" class="form-select">
                                <option value="">-- Pilih --</option>
                                <?php foreach (Pegawai::$pendidikan as $p): ?>
                                    <option value="<?= $p ?>"><?= $p ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" id="fStatus" class="form-select">
                                <?php foreach (Pegawai::$status as $s): ?>
                                    <option value="<?= $s ?>"><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Baris 3: Jabatan + Unit Kerja -->
                        <div class="col-md-6">
                            <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                            <select name="jabatan" id="fJabatan" class="form-select" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <?php foreach (Pegawai::$jabatan as $j): ?>
                                    <option value="<?= $j ?>"><?= $j ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Unit Kerja <span class="text-danger">*</span></label>
                            <select name="unit_kerja" id="fUnit" class="form-select" required>
                                <option value="">-- Pilih Unit --</option>
                                <?php foreach (Pegawai::$unitKerja as $u): ?>
                                    <option value="<?= $u ?>"><?= $u ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Baris 4: Kontak -->
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_masuk" id="fTgl" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="no_hp" id="fHp" class="form-control"
                                   placeholder="08xxxxxxxxxx" maxlength="20">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="fEmail" class="form-control"
                                   placeholder="email@kampus.ac.id">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" id="fAlamat" class="form-control" rows="2"
                                      placeholder="Alamat lengkap (opsional)"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Form hapus -->
<form id="fHapus" method="POST" style="display:none">
    <input type="hidden" name="aksi" value="hapus">
    <input type="hidden" name="id"   id="hId">
</form>

<script>
const ed = <?= $editData ? json_encode($editData) : 'null' ?>;

function resetForm() {
    document.getElementById('mTitle').innerHTML = '<i class="fas fa-user-plus me-2 text-primary"></i>Tambah Pegawai';
    document.getElementById('fAksi').value    = 'tambah';
    document.getElementById('fId').value      = '';
    document.getElementById('fNip').value     = '';
    document.getElementById('fNama').value    = '';
    document.getElementById('fJK').value      = 'L';
    document.getElementById('fPend').value    = '';
    document.getElementById('fStatus').value  = 'Aktif';
    document.getElementById('fJabatan').value = '';
    document.getElementById('fUnit').value    = '';
    document.getElementById('fTgl').value     = '';
    document.getElementById('fHp').value      = '';
    document.getElementById('fEmail').value   = '';
    document.getElementById('fAlamat').value  = '';
}

function hapus(id, nama) {
    if (confirm('Hapus pegawai "' + nama + '"?\nData tidak dapat dikembalikan.')) {
        document.getElementById('hId').value = id;
        document.getElementById('fHapus').submit();
    }
}

if (ed) {
    document.getElementById('mTitle').innerHTML = '<i class="fas fa-user-edit me-2 text-primary"></i>Edit Pegawai';
    document.getElementById('fAksi').value    = 'edit';
    document.getElementById('fId').value      = ed.id;
    document.getElementById('fNip').value     = ed.nip;
    document.getElementById('fNama').value    = ed.nama;
    document.getElementById('fJK').value      = ed.jenis_kelamin;
    document.getElementById('fPend').value    = ed.pendidikan || '';
    document.getElementById('fStatus').value  = ed.status;
    document.getElementById('fJabatan').value = ed.jabatan;
    document.getElementById('fUnit').value    = ed.unit_kerja;
    document.getElementById('fTgl').value     = ed.tgl_masuk;
    document.getElementById('fHp').value      = ed.no_hp || '';
    document.getElementById('fEmail').value   = ed.email || '';
    document.getElementById('fAlamat').value  = ed.alamat || '';
    new bootstrap.Modal(document.getElementById('modal')).show();
}
</script>

<?php require_once __DIR__ . '/layout_bot.php'; ?>
