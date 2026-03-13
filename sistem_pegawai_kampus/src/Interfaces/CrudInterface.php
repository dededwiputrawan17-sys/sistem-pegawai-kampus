<?php
/**
 * @package    SimpegKampus\Interfaces
 * @author     Made Ryan Wiranatha
 * @version    1.0.0
 */

namespace SimpegKampus\Interfaces;

/**
 * Interface CrudInterface
 * Kontrak CRUD yang wajib diimplementasikan setiap model.
 */
interface CrudInterface
{
    public function getAll(): array;
    public function getById(int $id): ?array;
    public function save(array $data): bool;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function validate(array $data): array;
}
