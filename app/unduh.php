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

// Wajib Login (Warga atau Admin)
if (!$isLoggedIn) {
  header('Location: login.php?msg=auth_required&ref=unduh.php');
  exit;
}

$f = $_GET['file'] ?? null;
$docDir = is_dir('/var/www/html/dokumen') ? '/var/www/html/dokumen/' : __DIR__ . '/dokumen/';

// VULN: Path Traversal / Local File Inclusion (LFI)
// Jika parameter 'file' ada, berkas dibaca langsung tanpa validasi direktori / basename
if ($f !== null) {
  header('Content-Type: text/plain; charset=utf-8');
  readfile($docDir . $f);
  exit;
}

include 'header.php';
?>

<div class="gov-breadcrumb">
  <a href="index.php">Beranda</a> &rsaquo;
  <span>Pusat Unduhan Formulir & Dokumen Resmi</span>
</div>

<div class="page-card">
  <div class="section-header">
    <div>
      <h2 class="section-title">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Pusat Unduhan Formulir & Regulasi Kedinasan
      </h2>
      <p class="section-subtitle">Unduh formulir permohonan resmi, template surat pengantar dinas, maklumat pelayanan, dan panduan perizinan Kota Nusantara.</p>
    </div>

    <span style="background: <?= $isAdmin ? '#fee2e2' : '#e0f2fe' ?>; color: <?= $isAdmin ? '#991b1b' : '#0369a1' ?>; border: 1px solid <?= $isAdmin ? '#fca5a5' : '#bae6fd' ?>; padding: 6px 14px; border-radius: var(--radius-sm); font-size: 12.5px; font-weight: 800;">
      Akses Terverifikasi: <?= $isAdmin ? 'ADMINISTRATOR' : 'WARGA TERDAFTAR' ?>
    </span>
  </div>

  <div style="display: flex; flex-direction: column; gap: 16px; margin-top: 18px;">
    
    <div style="background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; box-shadow: var(--shadow-sm);">
      <div>
        <span style="font-size: 11px; font-weight: 700; color: #15803d; background: #dcfce7; padding: 2px 8px; border-radius: 4px; text-transform: uppercase;">Formulir Perizinan</span>
        <h3 style="font-size: 16px; font-weight: 800; color: var(--gov-navy-deep); margin: 6px 0 4px 0;">
          📝 Formulir Permohonan Izin Usaha Mikro dan Kecil (IUMK)
        </h3>
        <p style="font-size: 13px; color: var(--text-muted); margin: 0;">
          Formulir baku pendaftaran izin usaha mikro/kecil, data profil usaha, dan lampiran verifikasi kelurahan.
        </p>
      </div>
      <a href="unduh.php?file=formulir-iumk.txt" class="gov-btn-primary" style="font-size: 13px; padding: 9px 18px;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Unduh Formulir IUMK
      </a>
    </div>

    <div style="background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; box-shadow: var(--shadow-sm);">
      <div>
        <span style="font-size: 11px; font-weight: 700; color: #4338ca; background: #e0e7ff; padding: 2px 8px; border-radius: 4px; text-transform: uppercase;">Template Surat</span>
        <h3 style="font-size: 16px; font-weight: 800; color: var(--gov-navy-deep); margin: 6px 0 4px 0;">
          ✉️ Template Surat Pengantar Rekomendasi Kedinasan
        </h3>
        <p style="font-size: 13px; color: var(--text-muted); margin: 0;">
          Format baku surat pengantar permohonan rekomendasi teknis perizinan dari pihak kelurahan/kecamatan.
        </p>
      </div>
      <a href="unduh.php?file=template-surat-pengantar.txt" class="gov-btn-primary" style="font-size: 13px; padding: 9px 18px;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Unduh Template Surat
      </a>
    </div>

    <div style="background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; box-shadow: var(--shadow-sm);">
      <div>
        <span style="font-size: 11px; font-weight: 700; color: #0284c7; background: #e0f2fe; padding: 2px 8px; border-radius: 4px; text-transform: uppercase;">Panduan Teknis</span>
        <h3 style="font-size: 16px; font-weight: 800; color: var(--gov-navy-deep); margin: 6px 0 4px 0;">
          📄 Panduan Standar Layanan Perizinan Terpadu
        </h3>
        <p style="font-size: 13px; color: var(--text-muted); margin: 0;">
          Petunjuk teknis permohonan izin usaha mikro dan syarat kelayakan administrasi warga.
        </p>
      </div>
      <a href="unduh.php?file=panduan.txt" class="gov-btn-primary" style="font-size: 13px; padding: 9px 18px;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Unduh Panduan TXT
      </a>
    </div>

    <div style="background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; box-shadow: var(--shadow-sm);">
      <div>
        <span style="font-size: 11px; font-weight: 700; color: #d97706; background: #fef3c7; padding: 2px 8px; border-radius: 4px; text-transform: uppercase;">SK Kepala Dinas</span>
        <h3 style="font-size: 16px; font-weight: 800; color: var(--gov-navy-deep); margin: 6px 0 4px 0;">
          📜 Maklumat Pelayanan Publik Kota Nusantara
        </h3>
        <p style="font-size: 13px; color: var(--text-muted); margin: 0;">
          Surat Keputusan Kepala Dinas No. 042/DILAPOK/2026 mengenai komitmen standar mutu layanan.
        </p>
      </div>
      <a href="unduh.php?file=maklumat.txt" class="gov-btn-primary" style="font-size: 13px; padding: 9px 18px;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Unduh Maklumat TXT
      </a>
    </div>

    <div style="background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; box-shadow: var(--shadow-sm);">
      <div>
        <span style="font-size: 11px; font-weight: 700; color: #16a34a; background: #dcfce7; padding: 2px 8px; border-radius: 4px; text-transform: uppercase;">Standar Mutu (SOP)</span>
        <h3 style="font-size: 16px; font-weight: 800; color: var(--gov-navy-deep); margin: 6px 0 4px 0;">
          📋 SOP Penanganan Aspirasi dan Keluhan Warga
        </h3>
        <p style="font-size: 13px; color: var(--text-muted); margin: 0;">
          Prosedur standar operasional tindak lanjut keluhan publik dari verifikasi hingga penyelesaian.
        </p>
      </div>
      <a href="unduh.php?file=sop-pengaduan.txt" class="gov-btn-primary" style="font-size: 13px; padding: 9px 18px;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Unduh SOP TXT
      </a>
    </div>

  </div>
</div>

<?php include 'footer.php'; ?>

  </div>
</div>

<?php include 'footer.php'; ?>
