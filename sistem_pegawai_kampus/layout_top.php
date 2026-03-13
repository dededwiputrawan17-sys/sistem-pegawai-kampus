<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIMPEG Kampus</title>
<!-- Bootstrap 5 (external library - persyaratan j) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<!-- Font Awesome 6 (external library - persyaratan j) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- DataTables (external library - persyaratan j) -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
    :root {
        --blue:  #1d4ed8;
        --dark:  #1e3a8a;
        --side:  #0f172a;
        --sw:    250px;
        --bg:    #f1f5f9;
    }
    body { background:var(--bg); font-family:'Segoe UI',sans-serif; margin:0; }

    /* ── Sidebar ── */
    #sidebar {
        position:fixed; top:0; left:0;
        width:var(--sw); height:100vh;
        background:var(--side);
        display:flex; flex-direction:column; z-index:999;
    }
    .sb-brand {
        padding:16px 18px; border-bottom:1px solid rgba(255,255,255,.08);
        display:flex; align-items:center; gap:10px;
    }
    .sb-ico  { width:36px;height:36px;border-radius:8px;background:var(--blue);
               display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem; }
    .sb-name { color:#fff;font-weight:700;font-size:.9rem; }
    .sb-sub  { color:rgba(255,255,255,.38);font-size:.67rem; }
    .sb-sec  { padding:12px 18px 4px;color:rgba(255,255,255,.28);
               font-size:.62rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em; }
    .sb-lnk  { display:flex;align-items:center;gap:10px;padding:9px 18px;
               color:rgba(255,255,255,.7);text-decoration:none;font-size:.84rem;
               border-left:3px solid transparent;transition:.15s; }
    .sb-lnk i { width:16px;text-align:center;font-size:.85rem; }
    .sb-lnk:hover  { background:rgba(255,255,255,.06);color:#fff; }
    .sb-lnk.active { background:rgba(255,255,255,.08);color:#fff;border-left-color:var(--blue); }
    .sb-foot { margin-top:auto;padding:12px 18px;
               border-top:1px solid rgba(255,255,255,.07);
               color:rgba(255,255,255,.25);font-size:.68rem; }

    /* ── Main ── */
    #wrap { margin-left:var(--sw); }
    #topbar {
        height:58px;background:#fff;border-bottom:1px solid #e2e8f0;
        display:flex;align-items:center;justify-content:space-between;
        padding:0 24px;position:sticky;top:0;z-index:900;
    }
    .tb-title { font-weight:600;color:#0f172a;font-size:.9rem; }
    #content  { padding:24px; }

    /* ── Stat Cards ── */
    .sc { border-radius:10px;padding:18px;display:flex;align-items:center;
          gap:14px;color:#fff;border:none; }
    .s-blue  { background:linear-gradient(135deg,#1d4ed8,#3b82f6); }
    .s-green { background:linear-gradient(135deg,#065f46,#10b981); }
    .s-amber { background:linear-gradient(135deg,#b45309,#f59e0b); }
    .s-red   { background:linear-gradient(135deg,#991b1b,#ef4444); }
    .sc-ico  { font-size:1.8rem;opacity:.85; }
    .sc-val  { font-size:1.45rem;font-weight:700;line-height:1; }
    .sc-lbl  { font-size:.72rem;opacity:.85;margin-top:3px; }

    /* ── General ── */
    .card        { border:1px solid #e2e8f0;border-radius:10px; }
    .card-header { background:#fff;border-bottom:1px solid #e2e8f0;padding:.8rem 1.1rem; }
    .ch-title    { font-size:.88rem;font-weight:600;color:#0f172a;margin:0; }
    .table th    { font-size:.72rem;font-weight:700;text-transform:uppercase;
                   letter-spacing:.04em;color:#64748b;background:#f8fafc; }
    .table td    { font-size:.84rem;vertical-align:middle; }
    .form-label  { font-weight:600;font-size:.82rem;color:#374151; }
    .btn-primary { background:var(--blue);border-color:var(--blue); }
    .btn-primary:hover { background:var(--dark);border-color:var(--dark); }
    .page-title  { font-size:1.3rem;font-weight:700;color:#0f172a;margin:0; }
    .page-sub    { color:#64748b;font-size:.82rem;margin:3px 0 0; }
    .avatar      { width:36px;height:36px;border-radius:50%;background:var(--blue);
                   display:inline-flex;align-items:center;justify-content:center;
                   color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0; }

    @media print {
        #sidebar,#topbar,.no-print { display:none !important; }
        #wrap { margin-left:0 !important; }
    }
</style>
</head>
<body>

<nav id="sidebar">
    <div class="sb-brand">
        <div class="sb-ico"><i class="fas fa-university"></i></div>
        <div>
            <div class="sb-name">SIMPEG Kampus</div>
            <div class="sb-sub">Sistem Informasi Kepegawaian</div>
        </div>
    </div>
    <div>
        <div class="sb-sec">Menu</div>
        <a href="index.php"   class="sb-lnk <?= $hal==='dashboard'?'active':'' ?>">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="pegawai.php" class="sb-lnk <?= $hal==='pegawai'  ?'active':'' ?>">
            <i class="fas fa-users"></i> Data Pegawai
        </a>
        <a href="laporan.php" class="sb-lnk <?= $hal==='laporan'  ?'active':'' ?>">
            <i class="fas fa-chart-bar"></i> Laporan
        </a>
    </div>
    <div class="sb-foot"><i class="fas fa-code me-1"></i>PHP 8 · MySQL · Bootstrap 5</div>
</nav>

<div id="wrap">
    <header id="topbar">
        <span class="tb-title">
            <?php $t=['dashboard'=>'Dashboard','pegawai'=>'Data Pegawai','laporan'=>'Laporan'];
                  echo $t[$hal]??''; ?>
        </span>
        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2" style="font-size:.75rem">
            <i class="fas fa-calendar me-1"></i><?= date('d M Y') ?>
        </span>
    </header>
    <main id="content">
