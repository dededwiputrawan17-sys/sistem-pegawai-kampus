<?php
/**
 * @package    SimpegKampus
 * @author     Made Ryan Wiranatha
 * @version    1.0.0
 *
 * Bootstrap: PSR-4 Autoloader + helper functions global.
 *
 * Namespace (persyaratan i — 2+ namespace):
 *   1. SimpegKampus\Config
 *   2. SimpegKampus\Models
 *   3. SimpegKampus\Interfaces
 *
 * External Libraries (persyaratan j):
 *   - Bootstrap 5.3, Font Awesome 6, DataTables 1.13
 */

// ── PSR-4 Autoloader ──────────────────────────────────────────────────
spl_autoload_register(function (string $class): void {
    $prefix = 'SimpegKampus\\';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;

    $relative = substr($class, strlen($prefix));

    // SimpegKampus\Config\* → /config/*.php
    if (strncmp('Config\\', $relative, 7) === 0) {
        $file = __DIR__ . '/config/' . str_replace('\\', '/', substr($relative, 7)) . '.php';
    } else {
        // Models\* dan Interfaces\* → /src/*.php
        $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';
    }

    if (file_exists($file)) require_once $file;
});

// ── Global Config ─────────────────────────────────────────────────────
error_reporting(E_ALL);
ini_set('display_errors', '1');
date_default_timezone_set('Asia/Makassar');
session_start();

// ── Helper Functions ──────────────────────────────────────────────────

function redirect(string $url): never
{
    header("Location: {$url}");
    exit;
}

function clean(string $input): string
{
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function setFlash(string $msg, string $type = 'success'): void
{
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function flashMessage(): string
{
    if (empty($_SESSION['flash'])) return '';
    $type = $_SESSION['flash']['type'];
    $msg  = $_SESSION['flash']['msg'];
    unset($_SESSION['flash']);
    $icon = match($type) {
        'success' => 'check-circle',
        'danger'  => 'times-circle',
        'warning' => 'exclamation-triangle',
        default   => 'info-circle'
    };
    return "<div class=\"alert alert-{$type} alert-dismissible fade show d-flex align-items-center gap-2\">
                <i class=\"fas fa-{$icon}\"></i><span>{$msg}</span>
                <button type=\"button\" class=\"btn-close ms-auto\" data-bs-dismiss=\"alert\"></button>
            </div>";
}

function statusBadge(string $s): string
{
    $map = ['Aktif' => 'success', 'Cuti' => 'warning', 'Pensiun' => 'secondary', 'Resign' => 'danger'];
    $c   = $map[$s] ?? 'secondary';
    return "<span class=\"badge bg-{$c}\">{$s}</span>";
}

function tglIndo(string $tgl): string
{
    if (empty($tgl)) return '-';
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
              'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
    $d = explode('-', $tgl);
    return (count($d) === 3) ? "{$d[2]} {$bulan[(int)$d[1]]} {$d[0]}" : $tgl;
}
