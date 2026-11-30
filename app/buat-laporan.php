<?php
require_once 'db.php';
include 'header.php';

$successMsg = '';
$newTicketId = null;
$newTrackingCode = null;

// Lacak status aduan via kode tracking
$trackQuery = trim($_GET['track'] ?? '');
$trackResult = null;
$trackError = '';
if ($trackQuery !== '') {
  $stmt = $db->prepare("SELECT * FROM laporan WHERE kode_tracking = ? OR id = ?");
  $stmt->execute([$trackQuery, (int)$trackQuery]);
  $trackResult = $stmt->fetch(PDO::FETCH_ASSOC);
  if (!$trackResult) {
    $trackError = "Nomor tiket atau kode tracking '$trackQuery' tidak ditemukan pada pangkalan data dinas.";
  }
}

// Prefill data warga jika sudah login
$defaultNama = '';
$defaultNik = '';
if (isset($_SESSION['u'])) {
  $u = $_SESSION['u'];
  $uRow = $db->query("SELECT * FROM users WHERE username='$u'")->fetch(PDO::FETCH_ASSOC);
  if ($uRow) {
    $defaultNama = $uRow['nama'] ?? $u;
  }
}

if ($_POST && isset($_POST['action']) && $_POST['action'] === 'kirim_aduan') {
  $nama = trim($_POST['nama'] ?? '');
  $nik = trim($_POST['nik'] ?? '');
  $isi = trim($_POST['isi'] ?? '');
  $userId = $_SESSION['id'] ?? 2; // Default ID publik/warga
  $tanggal = date('Y-m-d H:i');
  $kodeTracking = 'DLP-2026-' . rand(1000, 9999);

  if ($nama !== '' && $nik !== '' && $isi !== '') {
    $stmt = $db->prepare("INSERT INTO laporan(user_id, nama, nik, isi, status, tanggal, kode_tracking) VALUES(?, ?, ?, ?, 'Baru', ?, ?)");
    $stmt->execute([$userId, $nama, $nik, $isi, $tanggal, $kodeTracking]);
    $newTicketId = $db->lastInsertId();
    $newTrackingCode = $kodeTracking;
    $successMsg = "Pengaduan warga berhasil diregistrasi dengan Kode Tracking: <strong>$kodeTracking</strong> (Tiket #$newTicketId).";
  }
}
?>

<div class="gov-breadcrumb">
  <a href="index.php">Beranda</a> &rsaquo;
  <span>Formulir Layanan Pengaduan Warga</span>
</div>

<div class="page-card">
  <div class="section-header">
    <div>
      <h2 class="section-title">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        Sampaikan Pengaduan atau Aspirasi Masyarakat
      </h2>
      <p class="section-subtitle">Layanan resmi penyampaian keluhan fasilitas publik, jalan rusak, lampu penerangan jalan, atau pelayanan kedinasan.</p>
    </div>

    <span style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; padding: 6px 14px; border-radius: var(--radius-sm); font-size: 12.5px; font-weight: 800;">
      Layanan Terbuka untuk Umum
    </span>
  </div>

  <!-- Form Pelacakan Status Laporan Berdasarkan Kode Tracking -->
  <div style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1px solid #86efac; border-radius: var(--radius-md); padding: 20px 24px; margin-bottom: 28px;">
    <h3 style="font-size: 15.5px; font-weight: 800; color: #166534; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
      Lacak Status Pengaduan Warga (Tracking Online)
    </h3>
    <p style="font-size: 13px; color: #15803d; margin-bottom: 14px;">Masukkan Kode Tracking (contoh: <code>DLP-2026-001</code>) atau nomor tiket untuk memantau progres penanganan aduan Anda.</p>
    
    <form method="get" action="buat-laporan.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
      <input type="text" name="track" class="gov-input" style="flex: 1; min-width: 240px; background: #ffffff;" placeholder="Contoh: DLP-2026-001" value="<?= htmlspecialchars($trackQuery) ?>" required>
      <button type="submit" class="gov-btn-primary" style="background: #15803d; border-color: #15803d;">
        Lacak Aduan
      </button>
      <?php if ($trackQuery !== ''): ?>
        <a href="buat-laporan.php" class="gov-btn-secondary" style="background: #ffffff;">Reset</a>
      <?php endif; ?>
    </form>

    <?php if ($trackError !== ''): ?>
      <div style="margin-top: 14px; padding: 10px 14px; background: #fee2e2; color: #991b1b; border-radius: var(--radius-sm); font-size: 13px;">
        ⚠️ <?= htmlspecialchars($trackError) ?>
      </div>
    <?php elseif ($trackResult): ?>
      <div style="margin-top: 16px; background: #ffffff; border: 1px solid #bbf7d0; border-radius: var(--radius-sm); padding: 18px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
          <div>
            <span style="font-size: 11.5px; color: var(--text-muted); display: block;">Kode Tracking Resmi:</span>
            <strong style="font-size: 16px; color: #166534; font-family: monospace;"><?= htmlspecialchars($trackResult['kode_tracking'] ?: 'DLP-2026-#'.$trackResult['id']) ?></strong>
          </div>
          <div>
            <?php
              $st = $trackResult['status'] ?? 'Baru';
              $badgeBg = '#fef3c7'; $badgeColor = '#92400e';
              if ($st === 'Selesai') { $badgeBg = '#dcfce7'; $badgeColor = '#166534'; }
              elseif ($st === 'Diproses') { $badgeBg = '#e0f2fe'; $badgeColor = '#0369a1'; }
              elseif ($st === 'Ditolak') { $badgeBg = '#fee2e2'; $badgeColor = '#991b1b'; }
            ?>
            <span style="background: <?= $badgeBg ?>; color: <?= $badgeColor ?>; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 800;">
              Status: <?= htmlspecialchars($st) ?>
            </span>
          </div>
        </div>

        <p style="font-size: 13.5px; margin-bottom: 8px; color: #1e293b;">
          <strong>Isi Aduan:</strong> <?= htmlspecialchars($trackResult['isi']) ?>
        </p>

        <?php if (!empty($trackResult['tanggapan'])): ?>
          <div style="background: #f8fafc; border-left: 3px solid #16a34a; padding: 10px 14px; margin-top: 10px; font-size: 13px; color: #334155;">
            <strong style="color: #166534;">Tanggapan Resmi Dinas:</strong><br>
            <?= htmlspecialchars($trackResult['tanggapan']) ?>
          </div>
        <?php else: ?>
          <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 8px; font-style: italic;">
            ⏳ Pengaduan ini sedang dalam antrean verifikasi oleh petugas teknis OPD terkait.
          </p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($successMsg !== ''): ?>
    <div class="gov-alert gov-alert-success" style="margin-bottom: 24px;">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
      <div>
        <strong>Pendaftaran Pengaduan Berhasil!</strong><br>
        <?= $successMsg ?><br>
        <span style="font-size: 12.5px; color: #166534; display: inline-block; margin-top: 4px;">
          Simpan kode tracking Anda <code><?= htmlspecialchars($newTrackingCode) ?></code> untuk mengecek progres tindak lanjut.
        </span>
      </div>
    </div>
  <?php endif; ?>

  <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 26px; max-width: 760px;">
    <h3 style="font-size: 16px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 14px;">
      Formulir Registrasi Pengaduan Baru
    </h3>

    <form method="post" action="buat-laporan.php">
      <input type="hidden" name="action" value="kirim_aduan">

      <div class="gov-form-group">
        <label class="gov-label">Nama Lengkap Pelapor (Sesuai KTP):</label>
        <input type="text" name="nama" class="gov-input" placeholder="Contoh: Budi Santoso" value="<?= htmlspecialchars($defaultNama) ?>" required>
      </div>

      <div class="gov-form-group">
        <label class="gov-label">Nomor Induk Kependudukan (NIK):</label>
        <input type="text" name="nik" class="gov-input" placeholder="Contoh: 3273010101900001" maxlength="16" value="<?= htmlspecialchars($defaultNik) ?>" required>
        <span style="font-size: 11.5px; color: var(--text-muted); display: block; margin-top: 4px;">NIK digunakan untuk verifikasi data kependudukan dinas.</span>
      </div>

      <div class="gov-form-group">
        <label class="gov-label">Rincian Laporan / Keluhan / Aspirasi:</label>
        <textarea name="isi" class="gov-textarea" placeholder="Jelaskan secara rinci lokasi fasilitas umum yang rusak, waktu kejadian, atau aspirasi perbaikan..." required></textarea>
      </div>

      <div style="display: flex; gap: 12px; margin-top: 14px;">
        <button type="submit" class="gov-btn-primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          Kirimkan Laporan Pengaduan
        </button>
        <a href="index.php" class="gov-btn-secondary">Batalkan</a>
      </div>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
