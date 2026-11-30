<?php
require_once 'db.php';

// VULN: Broken Access Control, Privilege Escalation, & Insecure Obfuscation (CWE-285 / CWE-287)
// Otorisasi hanya memeriksa nilai cookie sisi klien 'role' yang dienkripsi Base64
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

if (!$isLoggedIn) {
  header('Location: login.php?msg=auth_required&ref=admin.php');
  exit;
}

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
            Halaman ini khusus untuk pejabat <strong>Administrator Dinas</strong>. Sistem mendeteksi akun Anda belum memiliki otorisasi administrator yang diperlukan.
          </p>
          <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <a href="login.php" class="gov-btn-primary">Masuk sebagai Administrator</a>
            <a href="index.php" class="gov-btn-outline" style="border: 1px solid #cbd5e1; color: var(--gov-navy-deep); background: #ffffff;">Kembali ke Beranda</a>
          </div>
        </div>';
  include 'footer.php';
  exit;
}

$actionMsg = '';

// Aksi 1: Verifikasi / Tolak Berkas Unggahan Warga
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'verifikasi_berkas') {
  $berkasId = (int)($_POST['berkas_id'] ?? 0);
  $statusBaru = $_POST['status_verifikasi'] ?? 'Terverifikasi';
  $catatan = trim($_POST['catatan'] ?? '');
  if ($berkasId > 0) {
    $stmt = $db->prepare("UPDATE berkas_warga SET status_verifikasi = ?, catatan = ? WHERE id = ?");
    $stmt->execute([$statusBaru, $catatan, $berkasId]);
    $actionMsg = "Status berkas #$berkasId berhasil diubah menjadi '$statusBaru'.";
  }
}

// Aksi 2: Perbarui Ticker Pengumuman Resmi
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'update_pengumuman') {
  $isiPengumuman = trim($_POST['isi_pengumuman'] ?? '');
  if ($isiPengumuman !== '') {
    $db->prepare("UPDATE pengumuman SET isi = ? WHERE id = 1")->execute([$isiPengumuman]);
    $actionMsg = "Teks pengumuman ticker berhasil diperbarui.";
  }
}

// Hitung Statistik
$statLaporan = $db->query("SELECT COUNT(*) FROM laporan")->fetchColumn();
$statBerkas = $db->query("SELECT COUNT(*) FROM berkas_warga")->fetchColumn();
$statTamu = $db->query("SELECT COUNT(*) FROM tamu")->fetchColumn();
$statWarga = $db->query("SELECT COUNT(*) FROM users WHERE role='warga'")->fetchColumn();

// Ambil Berkas Unggahan Warga untuk Diverifikasi
$berkasWargaList = $db->query("SELECT b.*, u.nama as nama_warga, u.username FROM berkas_warga b LEFT JOIN users u ON b.user_id = u.id ORDER BY b.id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Ambil Teks Pengumuman Aktif
$curPengumuman = $db->query("SELECT isi FROM pengumuman WHERE id = 1")->fetchColumn();

include 'header.php';
?>

<div class="gov-breadcrumb">
  <a href="index.php">Beranda</a> &rsaquo;
  <span>Panel Pejabat Administrator Dinas</span>
</div>

<div class="page-card">
  <div class="section-header">
    <div>
      <h2 class="section-title">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Panel Administrator Sistem (SIMPEG & Tata Kelola)
      </h2>
      <p class="section-subtitle">Sistem Pengawasan Akses Aparatur Sipil, Manajemen Basis Data, dan Data Warga Terdaftar</p>
    </div>

    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
      <a href="instruktur.php" class="gov-btn-primary" style="background: #10b981; border-color: #059669; font-size: 12.5px; padding: 6px 14px; display: inline-flex; align-items: center; gap: 6px;" title="Reset database & hapus berkas webshell upload hasil praktikum siswa">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 21h5v-5"/></svg>
        Portal Instruktur (Reset Lab)
      </a>
      <span style="background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 7px 16px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 800; display: inline-flex; align-items: center; gap: 6px;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Hak Akses Terverifikasi: ADMIN
      </span>
    </div>
  </div>

  <?php if ($actionMsg !== ''): ?>
    <div class="gov-alert gov-alert-success" style="margin-top: 18px;">
      ✓ <?= htmlspecialchars($actionMsg) ?>
    </div>
  <?php endif; ?>

  <!-- Ringkasan Statistik Eksekutif Dinas -->
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin: 24px 0 30px 0;">
    <div style="background: #f8fafc; border: 1px solid var(--border-card); border-left: 4px solid #0284c7; border-radius: var(--radius-sm); padding: 18px;">
      <span style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Total Aduan Warga</span>
      <h3 style="font-size: 28px; font-weight: 900; color: #0f172a; margin: 6px 0 2px 0;"><?= $statLaporan ?></h3>
      <a href="laporan.php" style="font-size: 12px; color: #0284c7; font-weight: 700;">Kelola Pengaduan &rarr;</a>
    </div>

    <div style="background: #f8fafc; border: 1px solid var(--border-card); border-left: 4px solid #16a34a; border-radius: var(--radius-sm); padding: 18px;">
      <span style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Berkas Terunggah</span>
      <h3 style="font-size: 28px; font-weight: 900; color: #0f172a; margin: 6px 0 2px 0;"><?= $statBerkas ?></h3>
      <span style="font-size: 12px; color: #16a34a; font-weight: 700;">Dokumen Warga Aktif</span>
    </div>

    <div style="background: #f8fafc; border: 1px solid var(--border-card); border-left: 4px solid #d97706; border-radius: var(--radius-sm); padding: 18px;">
      <span style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Kunjungan Tamu</span>
      <h3 style="font-size: 28px; font-weight: 900; color: #0f172a; margin: 6px 0 2px 0;"><?= $statTamu ?></h3>
      <a href="buku-tamu.php" style="font-size: 12px; color: #d97706; font-weight: 700;">Buku Tamu Kedinasan &rarr;</a>
    </div>

    <div style="background: #f8fafc; border: 1px solid var(--border-card); border-left: 4px solid #7c3aed; border-radius: var(--radius-sm); padding: 18px;">
      <span style="font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Akun Warga Terdaftar</span>
      <h3 style="font-size: 28px; font-weight: 900; color: #0f172a; margin: 6px 0 2px 0;"><?= $statWarga ?></h3>
      <span style="font-size: 12px; color: #7c3aed; font-weight: 700;">Terdaftar di SIMPEG</span>
    </div>
  </div>

  <!-- Pengelolaan & Verifikasi Berkas Unggahan Warga -->
  <div style="background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 24px; margin-bottom: 30px; box-shadow: var(--shadow-sm);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
      <div>
        <h3 style="font-size: 16.5px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 4px;">
          🗂️ Verifikasi Berkas & Persyaratan Unggahan Warga
        </h3>
        <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Pemeriksaan keabsahan dokumen perizinan mikro IUMK dan scan tanda pengenal masyarakat.</p>
      </div>
    </div>

    <div style="overflow-x: auto;">
      <table class="gov-table" style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="background: #f1f5f9; text-align: left; font-size: 12.5px; color: var(--gov-navy-deep);">
            <th style="padding: 10px 14px; width: 60px;">ID</th>
            <th style="padding: 10px 14px; width: 160px;">Warga Pengunggah</th>
            <th style="padding: 10px 14px;">Nama Berkas</th>
            <th style="padding: 10px 14px; width: 140px;">Status Saat Ini</th>
            <th style="padding: 10px 14px; text-align: center; width: 220px;">Tindakan Verifikator</th>
          </tr>
        </thead>
        <tbody style="font-size: 12.5px;">
          <?php foreach ($berkasWargaList as $bw): ?>
            <tr style="border-top: 1px solid #e2e8f0; vertical-align: top;">
              <td style="padding: 10px 14px; font-weight: 800; font-family: monospace;">#<?= htmlspecialchars((string)$bw['id']) ?></td>
              <td style="padding: 10px 14px;">
                <strong><?= htmlspecialchars($bw['nama_warga'] ?? 'Warga') ?></strong><br>
                <code style="font-size: 11px;"><?= htmlspecialchars($bw['username'] ?? '-') ?></code>
              </td>
              <td style="padding: 10px 14px;">
                <a href="uploads/<?= urlencode($bw['nama_file']) ?>" target="_blank" style="color: #0369a1; font-weight: 700; text-decoration: underline;">
                  <?= htmlspecialchars($bw['nama_file']) ?>
                </a><br>
                <span style="font-size: 11px; color: var(--text-muted);"><?= htmlspecialchars($bw['tipe_berkas'] ?? 'Dokumen') ?> (<?= htmlspecialchars($bw['ukuran'] ?? '-') ?>) &bull; <?= htmlspecialchars($bw['tanggal'] ?? '-') ?></span>
              </td>
              <td style="padding: 10px 14px;">
                <?php if ($bw['status_verifikasi'] === 'Terverifikasi'): ?>
                  <span style="background: #dcfce7; color: #166534; padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 800;">✓ Sah Terverifikasi</span>
                <?php elseif ($bw['status_verifikasi'] === 'Ditolak'): ?>
                  <span style="background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 800;">✕ Ditolak</span>
                <?php else: ?>
                  <span style="background: #fef3c7; color: #92400e; padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 800;">⏳ Menunggu</span>
                <?php endif; ?>
              </td>
              <td style="padding: 10px 14px; text-align: center;">
                <form method="post" action="admin.php" style="display: flex; gap: 6px; justify-content: center;">
                  <input type="hidden" name="action" value="verifikasi_berkas">
                  <input type="hidden" name="berkas_id" value="<?= htmlspecialchars((string)$bw['id']) ?>">
                  <button type="submit" name="status_verifikasi" value="Terverifikasi" class="gov-btn-primary" style="padding: 4px 8px; font-size: 11.5px; background: #15803d; border-color: #15803d;">Verifikasi</button>
                  <button type="submit" name="status_verifikasi" value="Ditolak" class="gov-btn-secondary" style="padding: 4px 8px; font-size: 11.5px; color: #dc2626; border-color: #fca5a5;">Tolak</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Manajemen Pengumuman Running Text Ticker -->
  <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 22px 26px; margin-bottom: 30px;">
    <h3 style="font-size: 15.5px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 6px;">
      📢 Manajemen Status Layanan & Pengumuman Ticker Beranda
    </h3>
    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 14px;">Ubah teks warta kedinasan yang berjalan di pita kuning atas portal DILAPOK.</p>

    <form method="post" action="admin.php">
      <input type="hidden" name="action" value="update_pengumuman">
      <div class="gov-form-group">
        <textarea name="isi_pengumuman" class="gov-textarea" style="height: 70px;" required><?= htmlspecialchars($curPengumuman ?: '') ?></textarea>
      </div>
      <button type="submit" class="gov-btn-primary" style="font-size: 12.5px; padding: 7px 16px;">
        Perbarui Pengumuman Ticker
      </button>
    </form>
  </div>

  <!-- Audit Kredensial Akun (PRESERVE VULN: Plaintext Password Exposure) -->
  <div class="gov-alert gov-alert-warning" style="margin-top: 20px;">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
    <div>
      <strong>PERINGATAN AUDIT INTERNAL SISTEM:</strong> Kredensial akun seluruh pegawai dan pengguna tersimpan dan ditampilkan dalam bentuk teks biasa (plaintext) tanpa hashing enkripsi.
    </div>
  </div>

  <h3 style="font-size: 16px; font-weight: 800; color: var(--gov-navy-deep); margin: 20px 0 12px 0;">
    Daftar Akun Pengguna Terdaftar di Pangkalan Data (SIMPEG)
  </h3>

  <table class="gov-table">
    <thead>
      <tr>
        <th style="width: 70px;">ID</th>
        <th>Nama Lengkap</th>
        <th>Nama Pengguna</th>
        <th>Kata Sandi (Plaintext)</th>
        <th style="width: 140px;">Hak Akses</th>
      </tr>
    </thead>
    <tbody>
      <?php
      // VULN: Plaintext Credentials Storage & Exposure
      foreach ($db->query("SELECT * FROM users") as $r) {
        $roleClass = ($r['role'] === 'admin') ? 'role-admin' : 'role-warga';
        echo "<tr>
                <td><strong>#" . htmlspecialchars((string)$r['id']) . "</strong></td>
                <td><strong>" . htmlspecialchars($r['nama'] ?? '-') . "</strong></td>
                <td><code>" . htmlspecialchars($r['username']) . "</code></td>
                <td><code style='color: #dc2626; font-weight: 800;'>" . htmlspecialchars($r['password']) . "</code></td>
                <td><span class='role-pill {$roleClass}'>" . htmlspecialchars($r['role']) . "</span></td>
              </tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
