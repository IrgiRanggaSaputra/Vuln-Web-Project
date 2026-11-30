<?php
require_once 'db.php';

// Otorisasi: Fitur khusus warga dan aparatur setelah login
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
  header('Location: login.php?msg=auth_required&ref=upload.php');
  exit;
}

$myUserId = $_SESSION['id'] ?? 2; // Default ID Budi/warga
$uploadSuccess = '';
$uploadError = '';

if (isset($_FILES['f']) && $_FILES['f']['error'] === UPLOAD_ERR_OK) {
  // VULN: Unrestricted File Upload (Tanpa verifikasi ekstensi berkas, MIME type, atau validasi isi)
  $n = basename($_FILES['f']['name']);
  $tipe = $_POST['tipe_dokumen'] ?? 'Dokumen Pendukung';
  $bytes = $_FILES['f']['size'];
  $ukuranStr = round($bytes / 1024, 1) . ' KB';
  if ($bytes > 1024 * 1024) {
    $ukuranStr = round($bytes / (1024 * 1024), 2) . ' MB';
  }
  $tanggal = date('Y-m-d H:i');

  if (!is_dir(__DIR__ . '/uploads')) {
    mkdir(__DIR__ . '/uploads', 0777, true);
  }

  if (move_uploaded_file($_FILES['f']['tmp_name'], "uploads/$n")) {
    $uploadSuccess = "uploads/$n";
    // Catat ke tabel riwayat berkas warga
    $stmt = $db->prepare("INSERT INTO berkas_warga(user_id, nama_file, tipe_berkas, ukuran, status_verifikasi, tanggal) VALUES(?, ?, ?, ?, 'Menunggu Verifikasi', ?)");
    $stmt->execute([$myUserId, $n, $tipe, $ukuranStr, $tanggal]);
  } else {
    $uploadError = "Gagal memindahkan berkas ke folder repositori sistem.";
  }
}

// Ambil riwayat unggahan berkas warga
if ($isAdmin) {
  $myFiles = $db->query("SELECT b.*, u.nama as nama_pemilik, u.username FROM berkas_warga b LEFT JOIN users u ON b.user_id = u.id ORDER BY b.id DESC")->fetchAll(PDO::FETCH_ASSOC);
} else {
  $myFiles = $db->query("SELECT * FROM berkas_warga WHERE user_id = $myUserId ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
}

include 'header.php';
?>

<div class="gov-breadcrumb">
  <a href="index.php">Beranda</a> &rsaquo;
  <span>Layanan Unggah Berkas & Riwayat Dokumen</span>
</div>

<div class="page-card">
  <div class="section-header">
    <div>
      <h2 class="section-title">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        Layanan Unggah Berkas Persyaratan Administrasi
      </h2>
      <p class="section-subtitle">Kirimkan lampiran dokumen persyaratan izin usaha mikro (IUMK), scan tanda pengenal (KTP/NPWP), atau berkas keluhan masyarakat.</p>
    </div>

    <span style="background: <?= $isAdmin ? '#fee2e2' : '#e0f2fe' ?>; color: <?= $isAdmin ? '#991b1b' : '#0369a1' ?>; border: 1px solid <?= $isAdmin ? '#fca5a5' : '#bae6fd' ?>; padding: 6px 14px; border-radius: var(--radius-sm); font-size: 12.5px; font-weight: 800;">
      Akses Terverifikasi: <?= $isAdmin ? 'ADMINISTRATOR' : 'WARGA TERDAFTAR' ?>
    </span>
  </div>

  <?php if ($uploadSuccess !== ''): ?>
    <div class="gov-alert gov-alert-success" style="margin-bottom: 24px;">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
      <div>
        <strong>Dokumen Berhasil Terunggah ke Repositori Kedinasan!</strong><br>
        Berkas administrasi Anda telah tersimpan dan status verifikasinya tercatat dalam antrean:<br>
        <a href="<?= htmlspecialchars($uploadSuccess) ?>" target="_blank" style="color: #15803d; font-weight: 800; text-decoration: underline; display: inline-block; margin-top: 4px;">
          <?= htmlspecialchars($uploadSuccess) ?> &rarr; (Buka Dokumen)
        </a>
      </div>
    </div>
  <?php endif; ?>

  <?php if ($uploadError !== ''): ?>
    <div class="gov-alert gov-alert-danger" style="margin-bottom: 24px;">
      ⚠️ <?= htmlspecialchars($uploadError) ?>
    </div>
  <?php endif; ?>

  <!-- Formulir Unggah Berkas Baru -->
  <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 26px; max-width: 720px; margin-bottom: 34px;">
    <h3 style="font-size: 16px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
      Unggah Dokumen Persyaratan Baru
    </h3>

    <form method="post" enctype="multipart/form-data" action="upload.php">
      <div class="gov-form-group">
        <label class="gov-label">Kategori / Jenis Dokumen:</label>
        <select name="tipe_dokumen" class="gov-select">
          <option value="Surat Izin Usaha Mikro (IUMK)">Surat Izin Usaha Mikro & Kecil (IUMK)</option>
          <option value="Identitas Kependudukan (KTP)">Salinan e-KTP Pemohon</option>
          <option value="Nomor Pokok Wajib Pajak (NPWP)">Salinan Kartu NPWP Usaha</option>
          <option value="Foto Tempat Usaha / Fasilitas">Foto Tempat Usaha / Dokumentasi Fisik</option>
          <option value="Surat Pengantar Rekomendasi">Surat Pengantar RT/RW/Kelurahan</option>
          <option value="Dokumen Pendukung Lainnya">Dokumen Pendukung Lainnya</option>
        </select>
      </div>

      <div class="gov-form-group">
        <label class="gov-label">Pilih Berkas Lampiran:</label>
        <p style="font-size: 12.5px; color: var(--text-muted); margin-bottom: 10px;">
          Persyaratan: Format berkas <strong>PDF, JPG, PNG, atau DOC</strong> (Batas ukuran maksimal berkas: <strong>5 MB</strong>).
        </p>

        <div style="border: 2px dashed #cbd5e1; border-radius: var(--radius-sm); padding: 24px; text-align: center; background: #ffffff;">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="color: var(--gov-navy); margin-bottom: 8px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          <input type="file" name="f" class="gov-input" style="border: 0; background: transparent; padding: 6px; text-align: center;" required>
        </div>
      </div>

      <button type="submit" class="gov-btn-primary" style="margin-top: 10px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        Unggah Berkas ke Sistem Arsip
      </button>
    </form>
  </div>

  <!-- Tabel Riwayat & Status Verifikasi Berkas -->
  <div class="section-header" style="margin-bottom: 14px; border-bottom: 1px solid var(--border-card); padding-bottom: 10px;">
    <div>
      <h3 style="font-size: 17px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 4px;">
        📋 Riwayat Berkas Persyaratan & Status Verifikasi <?= $isAdmin ? '(Seluruh Warga)' : 'Milik Anda' ?>
      </h3>
      <p style="font-size: 13px; color: var(--text-muted); margin: 0;">
        Pantau status pemeriksaan dokumen administratif Anda oleh petugas verifikator dinas perizinan.
      </p>
    </div>
  </div>

  <?php if (!empty($myFiles)): ?>
    <div style="overflow-x: auto; background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md);">
      <table class="gov-table" style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="background: #f1f5f9; text-align: left; font-size: 12.5px; color: var(--gov-navy-deep);">
            <th style="padding: 12px 16px;">Nama Berkas</th>
            <th style="padding: 12px 16px;">Kategori Dokumen</th>
            <th style="padding: 12px 16px;">Ukuran File</th>
            <th style="padding: 12px 16px;">Waktu Unggah</th>
            <th style="padding: 12px 16px;">Status Verifikasi</th>
            <th style="padding: 12px 16px; text-align: center;">Aksi</th>
          </tr>
        </thead>
        <tbody style="font-size: 13px;">
          <?php foreach ($myFiles as $fRow): ?>
            <tr style="border-top: 1px solid #e2e8f0;">
              <td style="padding: 12px 16px; font-weight: 700; color: #0f172a;">
                <?= htmlspecialchars($fRow['nama_file']) ?>
                <?php if ($isAdmin && !empty($fRow['nama_pemilik'])): ?>
                  <span style="font-size: 11px; color: var(--text-muted); display: block; font-weight: normal;">Oleh: <?= htmlspecialchars($fRow['nama_pemilik']) ?> (<?= htmlspecialchars($fRow['username']) ?>)</span>
                <?php endif; ?>
              </td>
              <td style="padding: 12px 16px; color: #475569;"><?= htmlspecialchars($fRow['tipe_berkas'] ?? 'Lampiran') ?></td>
              <td style="padding: 12px 16px; color: var(--text-muted); font-family: monospace;"><?= htmlspecialchars($fRow['ukuran'] ?? '-') ?></td>
              <td style="padding: 12px 16px; color: var(--text-muted); font-size: 12px;"><?= htmlspecialchars($fRow['tanggal'] ?? '-') ?></td>
              <td style="padding: 12px 16px;">
                <?php if ($fRow['status_verifikasi'] === 'Terverifikasi'): ?>
                  <span style="background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 12px; font-size: 11.5px; font-weight: 800; display: inline-flex; align-items: center; gap: 4px;">
                    ✓ Terverifikasi
                  </span>
                <?php elseif ($fRow['status_verifikasi'] === 'Ditolak'): ?>
                  <span style="background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 12px; font-size: 11.5px; font-weight: 800;">
                    ✕ Ditolak
                  </span>
                <?php else: ?>
                  <span style="background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 12px; font-size: 11.5px; font-weight: 800; display: inline-flex; align-items: center; gap: 4px;">
                    ⏳ Menunggu Verifikasi
                  </span>
                <?php endif; ?>
              </td>
              <td style="padding: 12px 16px; text-align: center;">
                <a href="uploads/<?= urlencode($fRow['nama_file']) ?>" target="_blank" class="gov-btn-secondary" style="padding: 5px 12px; font-size: 12px;">
                  Lihat Berkas
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 30px; text-align: center; color: var(--text-muted);">
      Belum ada berkas persyaratan yang diunggah pada akun Anda.
    </div>
  <?php endif; ?>

</div>

<?php include 'footer.php'; ?>
