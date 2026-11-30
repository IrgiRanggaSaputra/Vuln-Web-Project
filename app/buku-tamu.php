<?php
require_once 'db.php';

$rawRole = $_COOKIE['role'] ?? '';
$decodedRole = trim(base64_decode($rawRole) ?: $rawRole);
$isAdmin = (
  strtolower($decodedRole) === 'admin' ||
  strtolower($decodedRole) === 'admin7' ||
  $rawRole === 'YWRtaW4=' ||
  $rawRole === 'YWRtaW4' ||
  $rawRole === 'YWRtaW43' ||
  (isset($_SESSION['u']) && $_SESSION['u'] === 'admin')
);
$isLoggedIn = isset($_SESSION['u']);

// Pengguna belum login diarahkan ke login
if (!$isLoggedIn) {
  header('Location: login.php?msg=auth_required&ref=buku-tamu.php');
  exit;
}

// Warga biasa ditolak (Khusus Administrator Dinas)
if (!$isAdmin) {
  include 'header.php';
  echo '<div class="gov-breadcrumb">
          <a href="index.php">Beranda</a> &rsaquo; <span>Akses Terbatas</span>
        </div>
        <div class="page-card" style="max-width: 640px; margin: 40px auto; padding: 46px 20px; text-align: center;">
          <div style="width: 68px; height: 68px; background: #fee2e2; color: #dc2626; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 18px;">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
          </div>
          <h2 style="font-size: 23px; font-weight: 800; color: #991b1b; margin-bottom: 8px;">403 — Akses Ditolak (Khusus Administrator)</h2>
          <p style="color: var(--text-muted); max-width: 520px; margin: 0 auto 24px auto; font-size: 14.5px;">
            Daftar rekapitulasi buku tamu dan catatan kunjungan internal ini hanya dapat diakses oleh pejabat <strong>Administrator Dinas</strong>.
          </p>
          <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <a href="login.php" class="gov-btn-primary">Masuk sebagai Administrator</a>
            <a href="index.php" class="gov-btn-outline" style="border: 1px solid #cbd5e1; color: var(--gov-navy-deep); background: #ffffff;">Kembali ke Beranda</a>
          </div>
        </div>';
  include 'footer.php';
  exit;
}

// Ekspor data CSV untuk Administrator
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename=buku_tamu_dilapok_' . date('Ymd_His') . '.csv');
  $out = fopen('php://output', 'w');
  fputcsv($out, ['ID', 'Nama Tamu', 'Instansi', 'Jenis Kunjungan', 'Pesan / Catatan', 'Tanggal']);
  $rows = $db->query("SELECT * FROM tamu ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
  foreach ($rows as $r) {
    fputcsv($out, [$r['id'], $r['nama'], $r['instansi'] ?? '', $r['jenis'] ?? '', $r['pesan'], $r['tanggal'] ?? '']);
  }
  exit;
}

// Tambah entri tamu baru
$successMsg = '';
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'tambah_tamu') {
  $nama = $_POST['nama'] ?? '';
  $instansi = $_POST['instansi'] ?? 'Masyarakat Umum';
  $jenis = $_POST['jenis'] ?? 'Daring';
  $pesan = $_POST['pesan'] ?? '';
  $tanggal = date('Y-m-d H:i');

  $s = $db->prepare("INSERT INTO tamu(nama, instansi, jenis, pesan, tanggal) VALUES(?, ?, ?, ?, ?)");
  $s->execute([$nama, $instansi, $jenis, $pesan, $tanggal]);
  $successMsg = "Data kunjungan tamu baru berhasil dicatat ke sistem.";
}

// Filter dan pencarian data tamu
$filterJenis = $_GET['jenis'] ?? 'Semua';
$searchKeyword = trim($_GET['q_tamu'] ?? '');

$sqlTamu = "SELECT * FROM tamu WHERE 1=1";
$params = [];
if ($filterJenis !== 'Semua') {
  $sqlTamu .= " AND jenis = ?";
  $params[] = $filterJenis;
}
if ($searchKeyword !== '') {
  $sqlTamu .= " AND (nama LIKE ? OR instansi LIKE ? OR pesan LIKE ?)";
  $kw = "%$searchKeyword%";
  $params[] = $kw; $params[] = $kw; $params[] = $kw;
}
$sqlTamu .= " ORDER BY id DESC";
$stmtTamu = $db->prepare($sqlTamu);
$stmtTamu->execute($params);
$daftarTamu = $stmtTamu->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<div class="gov-breadcrumb">
  <a href="index.php">Beranda</a> &rsaquo;
  <span>Pengelolaan Buku Tamu Kedinasan</span>
</div>

<div class="page-card">
  <div class="section-header">
    <div>
      <h2 class="section-title">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h10"/><path d="M6 10h10"/></svg>
        Pengelolaan & Arsip Buku Tamu Kedinasan (Admin)
      </h2>
      <p class="section-subtitle">Pencatatan, pengawasan kunjungan tamu fisik di balai kota, masukan aspirasi daring, serta ekspor rekapitulasi data tamu dinas.</p>
    </div>

    <div style="display: flex; gap: 8px;">
      <a href="buku-tamu.php?export=csv" class="gov-btn-primary" style="background: #15803d; border-color: #15803d; font-size: 13px; padding: 8px 16px;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Ekspor Data (CSV)
      </a>
    </div>
  </div>

  <?php if ($successMsg !== ''): ?>
    <div class="gov-alert gov-alert-success" style="margin-bottom: 20px;">
      ✓ <?= htmlspecialchars($successMsg) ?>
    </div>
  <?php endif; ?>

  <!-- Toolbar Filter & Pencarian Tamu -->
  <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 18px 22px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
      <span style="font-size: 13px; font-weight: 700; color: var(--gov-navy);">Filter Kunjungan:</span>
      <a href="buku-tamu.php?jenis=Semua" class="gov-btn-secondary" style="padding: 5px 12px; font-size: 12px; <?= $filterJenis === 'Semua' ? 'background: #0b345f; color: #fff;' : '' ?>">Semua</a>
      <a href="buku-tamu.php?jenis=Fisik" class="gov-btn-secondary" style="padding: 5px 12px; font-size: 12px; <?= $filterJenis === 'Fisik' ? 'background: #0b345f; color: #fff;' : '' ?>">Kunjungan Fisik</a>
      <a href="buku-tamu.php?jenis=Daring" class="gov-btn-secondary" style="padding: 5px 12px; font-size: 12px; <?= $filterJenis === 'Daring' ? 'background: #0b345f; color: #fff;' : '' ?>">Aspirasi Daring</a>
    </div>

    <form method="get" action="buku-tamu.php" style="display: flex; gap: 6px;">
      <input type="text" name="q_tamu" class="gov-input" style="width: 220px; padding: 6px 12px; font-size: 12.5px;" placeholder="Cari nama / instansi..." value="<?= htmlspecialchars($searchKeyword) ?>">
      <button type="submit" class="gov-btn-primary" style="padding: 6px 14px; font-size: 12.5px;">Cari</button>
      <?php if ($searchKeyword !== '' || $filterJenis !== 'Semua'): ?>
        <a href="buku-tamu.php" class="gov-btn-secondary" style="padding: 6px 10px; font-size: 12.5px;">Reset</a>
      <?php endif; ?>
    </form>
  </div>

  <!-- Form Tambah Tamu Baru -->
  <div style="background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 22px 26px; max-width: 760px; margin-bottom: 30px; box-shadow: var(--shadow-sm);">
    <h3 style="font-size: 15.5px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 14px;">
      Registrasi Catatan Kunjungan Tamu Kedinasan Baru
    </h3>
    <form method="post" action="buku-tamu.php">
      <input type="hidden" name="action" value="tambah_tamu">

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
        <div class="gov-form-group">
          <label class="gov-label">Nama Lengkap Pengunjung:</label>
          <input type="text" name="nama" class="gov-input" placeholder="Contoh: Drs. H. Suryadi" required>
        </div>

        <div class="gov-form-group">
          <label class="gov-label">Asal Instansi / Organisasi:</label>
          <input type="text" name="instansi" class="gov-input" placeholder="Contoh: Balai Kota / Ombudsman RI" required>
        </div>
      </div>

      <div class="gov-form-group">
        <label class="gov-label">Jenis Kehadiran:</label>
        <select name="jenis" class="gov-select">
          <option value="Fisik">Kunjungan Langsung (Fisik di Balai Kota)</option>
          <option value="Daring">Penyampaian Masukan Daring (Portal Online)</option>
        </select>
      </div>

      <div class="gov-form-group">
        <label class="gov-label">Maksud Kunjungan / Pesan & Masukan:</label>
        <textarea name="pesan" class="gov-textarea" placeholder="Tuliskan maksud kunjungan, audiensi dinas, atau aspirasi masyarakat..." required></textarea>
      </div>

      <button type="submit" class="gov-btn-primary" style="margin-top: 6px;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        Simpan Entri Buku Tamu
      </button>
    </form>
  </div>

  <!-- Tabel Data Kunjungan Tamu (PRESERVE VULN: Stored XSS) -->
  <h3 style="font-size: 16px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 14px;">
    Daftar Rekapitulasi Tamu & Pesan Pengunjung Kedinasan
  </h3>

  <?php if (!empty($daftarTamu)): ?>
    <div style="overflow-x: auto; background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md);">
      <table class="gov-table" style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="background: #f1f5f9; text-align: left; font-size: 12.5px; color: var(--gov-navy-deep);">
            <th style="padding: 12px 14px; width: 60px;">ID</th>
            <th style="padding: 12px 14px; width: 200px;">Nama & Instansi</th>
            <th style="padding: 12px 14px; width: 120px;">Jenis Kehadiran</th>
            <th style="padding: 12px 14px;">Pesan / Maksud Kunjungan</th>
            <th style="padding: 12px 14px; width: 140px;">Waktu Kunjungan</th>
          </tr>
        </thead>
        <tbody style="font-size: 13px;">
          <?php foreach ($daftarTamu as $t): ?>
            <tr style="border-top: 1px solid #e2e8f0; vertical-align: top;">
              <td style="padding: 12px 14px; font-weight: 800; font-family: monospace; color: #0b345f;">#<?= htmlspecialchars((string)$t['id']) ?></td>
              <td style="padding: 12px 14px;">
                <!-- VULN: Stored XSS (Variabel $t['nama'] dan $t['pesan'] dicetak mentah tanpa htmlspecialchars) -->
                <strong><?= $t['nama'] ?></strong><br>
                <span style="font-size: 11.5px; color: var(--text-muted);"><?= htmlspecialchars($t['instansi'] ?? 'Masyarakat') ?></span>
              </td>
              <td style="padding: 12px 14px;">
                <span style="background: <?= ($t['jenis'] ?? '') === 'Fisik' ? '#fef3c7' : '#e0f2fe' ?>; color: <?= ($t['jenis'] ?? '') === 'Fisik' ? '#92400e' : '#0369a1' ?>; padding: 3px 8px; border-radius: 10px; font-size: 11.5px; font-weight: 700;">
                  <?= htmlspecialchars($t['jenis'] ?? 'Daring') ?>
                </span>
              </td>
              <td style="padding: 12px 14px; color: #1e293b;">
                <!-- VULN: Stored XSS -->
                <?= $t['pesan'] ?>
              </td>
              <td style="padding: 12px 14px; font-size: 12px; color: var(--text-muted);"><?= htmlspecialchars($t['tanggal'] ?? '-') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 30px; text-align: center; color: var(--text-muted);">
      Belum ada data kunjungan tamu yang sesuai dengan filter pencarian.
    </div>
  <?php endif; ?>

</div>

<?php include 'footer.php'; ?>
