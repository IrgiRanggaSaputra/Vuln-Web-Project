<?php
include 'header.php';

if (!isset($_SESSION['u'])) {
  echo "<div class='gov-breadcrumb'>
          <a href='index.php'>Beranda</a> &rsaquo; <span>Profil Pengguna</span>
        </div>
        <div class='page-card' style='text-align: center; padding: 40px 20px;'>
          <h2 style='font-size: 20px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 8px;'>Sesi Anda Belum Aktif</h2>
          <p style='color: var(--text-muted); margin-bottom: 20px;'>Silakan masuk terlebih dahulu untuk mengakses data profil Anda.</p>
          <a href='login.php' class='gov-btn-primary'>Masuk ke Akun</a>
        </div>";
  include 'footer.php';
  exit;
}

$u = $_SESSION['u'];
$user = $db->query("SELECT * FROM users WHERE username='$u'")->fetch(PDO::FETCH_ASSOC);
$userId = $_SESSION['id'] ?? ($user['id'] ?? 0);
$myReports = $db->query("SELECT * FROM laporan WHERE user_id=$userId ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="gov-breadcrumb">
  <a href="index.php">Beranda</a> &rsaquo;
  <span>Profil Akun Terdaftar</span>
</div>

<div class="page-card">
  <div class="section-header">
    <div>
      <h2 class="section-title">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Data Profil Pengguna Layanan DILAPOK
      </h2>
      <p class="section-subtitle">Informasi identitas akun terdaftar pada sistem informasi pelayanan publik Kota Nusantara.</p>
    </div>

    <a href="logout.php" class="gov-btn-secondary" style="color: #dc2626; border-color: #fca5a5;">
      Keluar dari Akun
    </a>
  </div>

  <div style="display: grid; grid-template-columns: 280px 1fr; gap: 26px; align-items: start;">
    <!-- Kartu Identitas Digital Warga -->
    <div style="background: linear-gradient(135deg, #0b345f 0%, #051a30 100%); color: #ffffff; border-radius: var(--radius-md); padding: 26px; text-align: center; box-shadow: var(--shadow-md);">
      <div style="width: 72px; height: 72px; background: rgba(255,255,255,0.1); border: 2px solid var(--gov-gold); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 14px;">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </div>
      <h3 style="font-size: 17px; font-weight: 800; margin-bottom: 4px;"><?= htmlspecialchars($user['nama'] ?? $u) ?></h3>
      <?php
        $rawProfRole = $_COOKIE['role'] ?? '';
        $decProfRole = trim(base64_decode($rawProfRole) ?: $rawProfRole);
        $isProfAdmin = (
          strtolower($decProfRole) === 'admin' ||
          strtolower($decProfRole) === 'admin7' ||
          $rawProfRole === 'YWRtaW4=' ||
          $rawProfRole === 'YWRtaW4' ||
          $rawProfRole === 'YWRtaW43'
        );
        $profBadge = $isProfAdmin ? 'ADMINISTRATOR' : (strtoupper($decProfRole) ?: ($user['role'] ?? 'WARGA'));
      ?>
      <span style="background: var(--gov-gold); color: #051a30; font-size: 11px; font-weight: 800; padding: 2px 10px; border-radius: 20px; text-transform: uppercase;">
        <?= htmlspecialchars($profBadge) ?>
      </span>

      <div style="border-top: 1px solid rgba(255,255,255,0.15); margin-top: 18px; padding-top: 14px; text-align: left; font-size: 12.5px;">
        <p style="margin-bottom: 6px; color: #cbd5e1;">Nama Pengguna: <strong><?= htmlspecialchars($u) ?></strong></p>
        <p style="margin-bottom: 6px; color: #cbd5e1;">ID Pengguna: <strong>#<?= htmlspecialchars((string)($user['id'] ?? '')) ?></strong></p>
        <p style="margin-bottom: 6px; color: #cbd5e1;">Hak Akses Akun: <strong style="color: <?= $isProfAdmin ? '#fef08a' : '#93c5fd' ?>;"><?= htmlspecialchars($isProfAdmin ? 'Pejabat Administrator Dinas' : 'Warga Masyarakat Terdaftar') ?></strong></p>
        <p style="color: #cbd5e1;">Status Akun: <strong style="color: #4ade80;">Aktif Terverifikasi</strong></p>
      </div>

      <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 8px;">
        <?php if ($isProfAdmin): ?>
          <a href="admin.php" class="gov-btn-primary" style="font-size: 12.5px; padding: 8px 12px; background: #fee2e2; color: #991b1b; border-color: #fca5a5;">
            🏛️ Kelola SIMPEG & Verifikasi
          </a>
        <?php endif; ?>
        <a href="unduh.php" class="gov-btn-primary" style="font-size: 12.5px; padding: 8px 12px; background: #e0f2fe; color: #0369a1; border-color: #bae6fd;">
          📥 Unduh Formulir Resmi
        </a>
        <a href="upload.php" class="gov-btn-primary" style="font-size: 12.5px; padding: 8px 12px; background: #fef3c7; color: #92400e; border-color: #fde68a;">
          📤 Unggah Berkas Persyaratan
        </a>
        <a href="buat-laporan.php" class="gov-btn-primary" style="font-size: 12.5px; padding: 8px 12px;">
          ✍️ Buat Aduan Baru
        </a>
      </div>
    </div>

    <!-- Riwayat Pengaduan & Berkas Pengguna -->
    <div>
      <h3 style="font-size: 16px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 14px;">
        Riwayat Pengaduan & Aspirasi yang Dikirimkan
      </h3>

      <?php if (!empty($myReports)): ?>
        <div style="display: flex; flex-direction: column; gap: 12px;">
          <?php foreach ($myReports as $rep): ?>
            <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 16px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
              <div>
                <span style="font-size: 11px; font-weight: 700; color: var(--gov-navy); background: var(--gov-blue-subtle); padding: 2px 8px; border-radius: 4px;">
                  Tiket #<?= htmlspecialchars((string)$rep['id']) ?>
                </span>
                <h4 style="font-size: 14px; font-weight: 700; color: var(--text-heading); margin-top: 4px;">
                  <?= htmlspecialchars(mb_strimwidth($rep['isi'], 0, 70, "...")) ?>
                </h4>
                <span style="font-size: 12px; color: var(--text-muted);">NIK Terdaftar: <?= htmlspecialchars($rep['nik']) ?></span>
              </div>
              <a href="laporan.php?id=<?= htmlspecialchars((string)$rep['id']) ?>" class="gov-btn-primary" style="font-size: 12.5px; padding: 7px 14px;">
                Lihat Detail
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: var(--radius-sm); padding: 24px; text-align: center; color: var(--text-muted);">
          <p style="margin-bottom: 12px;">Anda belum memiliki riwayat laporan pengaduan.</p>
          <a href="buat-laporan.php" class="gov-btn-primary" style="font-size: 13px;">Buat Laporan Baru Sekarang</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
