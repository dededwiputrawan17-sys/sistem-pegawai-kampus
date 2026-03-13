<?php
/**
 * @package    SimpegKampus\Models
 * @author     Made Ryan Wiranatha
 * @version    1.0.0
 */

namespace SimpegKampus\Models;

/**
 * Class Pegawai
 *
 * Model utama untuk data dosen & staf kampus.
 * Menerapkan: Inheritance, Overloading (__get/__set/__isset),
 *             Properties, Polymorphism, Access Modifier.
 */
class Pegawai extends BaseModel
{
    protected string $table    = 'pegawai';
    protected array  $fillable = [
        'nip', 'nama', 'jenis_kelamin', 'jabatan', 'unit_kerja',
        'status', 'pendidikan', 'no_hp', 'email', 'alamat', 'tgl_masuk'
    ];

    /** @var array<string, mixed> Properti dinamis (Overloading) */
    private array $props = [];

    /** @var array<string> Daftar jabatan (static property) */
    public static array $jabatan = [
        'Dosen Tetap', 'Dosen Tidak Tetap', 'Dosen Luar Biasa',
        'Staf Administrasi', 'Staf Keuangan', 'Staf IT',
        'Kepala Bagian', 'Sekretaris', 'Security', 'Cleaning Service'
    ];

    /** @var array<string> Daftar unit kerja */
    public static array $unitKerja = [
        'Fakultas Teknik', 'Fakultas Ekonomi', 'Fakultas Hukum',
        'Fakultas MIPA', 'Fakultas Kedokteran', 'Rektorat',
        'BAAK', 'BAUK', 'Perpustakaan', 'UPT IT'
    ];

    /** @var array<string> Status kepegawaian */
    public static array $status = ['Aktif', 'Cuti', 'Pensiun', 'Resign'];

    /** @var array<string> Jenjang pendidikan */
    public static array $pendidikan = ['SMA/SMK', 'D3', 'S1', 'S2', 'S3'];

    // ── Overloading (Magic Methods) ───────────────────────────────────

    /** Magic getter */
    public function __get(string $name): mixed
    {
        return $this->props[$name] ?? null;
    }

    /** Magic setter */
    public function __set(string $name, mixed $value): void
    {
        $this->props[$name] = $value;
    }

    /** Magic isset */
    public function __isset(string $name): bool
    {
        return isset($this->props[$name]);
    }

    // ── Polymorphism: override validate() ────────────────────────────

    /**
     * Validasi data pegawai.
     * Menerapkan percabangan if-else (persyaratan d).
     *
     * @param  array<string, mixed> $data
     * @return array<string>
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['nip'])) {
            $errors[] = 'NIP tidak boleh kosong.';
        }
        if (empty($data['nama'])) {
            $errors[] = 'Nama pegawai tidak boleh kosong.';
        }
        if (empty($data['jabatan'])) {
            $errors[] = 'Jabatan harus dipilih.';
        }
        if (empty($data['unit_kerja'])) {
            $errors[] = 'Unit kerja harus dipilih.';
        }
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }
        if (empty($data['tgl_masuk'])) {
            $errors[] = 'Tanggal masuk tidak boleh kosong.';
        }

        return $errors;
    }

    // ── Custom Methods ────────────────────────────────────────────────

    /**
     * Cek apakah NIP sudah terdaftar.
     *
     * @param  string   $nip
     * @param  int|null $excludeId
     * @return bool
     */
    public function isNipExist(string $nip, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM pegawai WHERE nip = ? AND id != ?");
            $stmt->execute([$nip, $excludeId]);
        } else {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM pegawai WHERE nip = ?");
            $stmt->execute([$nip]);
        }
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Cari pegawai berdasarkan kata kunci.
     *
     * @param  string $keyword
     * @return array<int, array<string, mixed>>
     */
    public function search(string $keyword): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM pegawai
              WHERE nama LIKE ? OR nip LIKE ? OR jabatan LIKE ? OR unit_kerja LIKE ?
              ORDER BY nama ASC"
        );
        $like = "%{$keyword}%";
        $stmt->execute([$like, $like, $like, $like]);
        return $stmt->fetchAll();
    }

    /**
     * Statistik jumlah pegawai per status.
     *
     * @return array<string, int>
     */
    public function getStatStatus(): array
    {
        $stat = ['Aktif' => 0, 'Cuti' => 0, 'Pensiun' => 0, 'Resign' => 0];
        foreach ($this->getAll() as $p) {
            if (isset($stat[$p['status']])) {
                $stat[$p['status']]++;
            }
        }
        return $stat;
    }

    /**
     * Statistik pegawai per unit kerja.
     *
     * @return array<string, int>
     */
    public function getStatUnitKerja(): array
    {
        $stmt = $this->db->query(
            "SELECT unit_kerja, COUNT(*) AS total
               FROM pegawai GROUP BY unit_kerja ORDER BY total DESC"
        );
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['unit_kerja']] = (int)$row['total'];
        }
        return $result;
    }

    /**
     * Ambil hanya pegawai aktif.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAktif(): array
    {
        $stmt = $this->db->query("SELECT * FROM pegawai WHERE status = 'Aktif' ORDER BY nama");
        return $stmt->fetchAll();
    }
}
