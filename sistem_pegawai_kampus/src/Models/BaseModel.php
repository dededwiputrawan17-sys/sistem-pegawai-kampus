<?php
/**
 * @package    SimpegKampus\Models
 * @author     Made Ryan Wiranatha
 * @version    1.0.0
 */

namespace SimpegKampus\Models;

use SimpegKampus\Config\Database;
use SimpegKampus\Interfaces\CrudInterface;

/**
 * Class BaseModel
 *
 * Kelas abstrak induk untuk semua model.
 * Menerapkan: Inheritance, Polymorphism, Access Modifier, Properties.
 */
abstract class BaseModel implements CrudInterface
{
    /** @var \PDO Koneksi database (protected) */
    protected \PDO $db;

    /** @var string Nama tabel — diset di kelas anak */
    protected string $table;

    /** @var array<string> Field yang diizinkan */
    protected array $fillable = [];

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Ambil semua data — menggunakan for loop + array (persyaratan d & f).
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        $rows = $stmt->fetchAll();

        $result = [];
        for ($i = 0; $i < count($rows); $i++) {
            $result[] = $rows[$i];
        }
        return $result;
    }

    /**
     * Ambil data berdasarkan ID.
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /**
     * Simpan data baru — filter berdasarkan $fillable.
     */
    public function save(array $data): bool
    {
        $filtered = [];
        foreach ($data as $key => $value) {
            if (in_array($key, $this->fillable)) {
                $filtered[$key] = $value;
            }
        }
        if (empty($filtered)) return false;

        $cols  = implode(', ', array_keys($filtered));
        $marks = implode(', ', array_fill(0, count($filtered), '?'));
        $stmt  = $this->db->prepare("INSERT INTO {$this->table} ({$cols}) VALUES ({$marks})");
        return $stmt->execute(array_values($filtered));
    }

    /**
     * Update data berdasarkan ID.
     */
    public function update(int $id, array $data): bool
    {
        $filtered = [];
        foreach ($data as $key => $value) {
            if (in_array($key, $this->fillable)) {
                $filtered[$key] = $value;
            }
        }
        if (empty($filtered)) return false;

        $set    = implode(', ', array_map(fn($c) => "{$c} = ?", array_keys($filtered)));
        $values = array_values($filtered);
        $values[] = $id;
        $stmt   = $this->db->prepare("UPDATE {$this->table} SET {$set} WHERE id = ?");
        return $stmt->execute($values);
    }

    /**
     * Hapus data berdasarkan ID.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Hitung total record.
     */
    public function count(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }

    /**
     * Validasi — abstract, wajib di-override tiap kelas anak (Polymorphism).
     * @return array<string>
     */
    abstract public function validate(array $data): array;
}
