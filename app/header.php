<?php
require_once 'db.php';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dinas Layanan Publik Kota Nusantara — Portal Resmi Pemerintah Daerah</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Pita Merah Putih Kenegaraan -->
  <div class="gov-top-stripe"></div>

  <!-- Bar Informasi Kontak & Akses Cepat -->
  <div class="gov-top-bar">
    <div class="gov-container top-bar-flex">
      <div class="top-bar-info">
        <span class="top-badge-portal">PORTAL RESMI PEMDA</span>
        <span style="color: #cbd5e1; font-weight: 500;">Pemerintah Daerah Kota Nusantara</span>
      </div>
      <div class="top-bar-contacts">
        <div class="top-contact-item">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <span>Hotline Pengaduan: <strong>1500-112</strong></span>
        </div>
        <div class="top-contact-item">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          <span>Jam Kerja: <strong>08.00 - 16.00 WIB</strong></span>
        </div>
      </div>
    </div>
  </div>

  <!-- Ticker Pengumuman Resmi -->
  <div class="gov-ticker-bar">
    <div class="gov-container ticker-inner">
      <span class="ticker-label">Pengumuman</span>
      <div class="ticker-content">
        <?php
          $tickerText = '';
          if (isset($db)) {
            try {
              $tickerText = $db->query("SELECT isi FROM pengumuman WHERE aktif = 1 ORDER BY id DESC LIMIT 1")->fetchColumn();
            } catch (Exception $e) {}
          }
          echo $tickerText ?: '📢 Selamat Datang di Portal DILAPOK Kota Nusantara. Seluruh pengurusan izin usaha dan tindak lanjut laporan warga <strong>BEBAS BIAYA (Zero Pungli)</strong> dan berstandar ISO 9001:2015.';
        ?>
      </div>
    </div>
  </div>

  <!-- Identitas Instansi / Header Utama -->
  <header class="gov-header">
    <div class="gov-container header-inner">
      <a href="index.php" class="brand-link">
        <!-- Lambang Lambang Garuda & Bintang Emas Kedinasan -->
        <svg class="brand-emblem" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="50" cy="50" r="47" fill="#051A30" stroke="#C59B27" stroke-width="3"/>
          <circle cx="50" cy="50" r="42" fill="none" stroke="rgba(197, 155, 39, 0.4)" stroke-width="1" stroke-dasharray="3 3"/>
          <path d="M50 14 L82 32 L82 62 C82 77 50 87 50 87 C50 87 18 77 18 62 L18 32 Z" fill="#0B345F" stroke="#C59B27" stroke-width="2.5"/>
          <polygon points="50,26 54,38 66,38 56,45 60,57 50,50 40,57 44,45 34,38 46,38" fill="#FFD700" stroke="#C59B27" stroke-width="0.8"/>
          <path d="M28 64 Q50 75 72 64" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
          <rect x="35" y="70" width="30" height="5" rx="2.5" fill="#C59B27"/>
        </svg>

        <div class="brand-headings">
          <span class="brand-hierarchy">PEMERINTAH KOTA NUSANTARA</span>
          <h1 class="brand-main-title">DINAS LAYANAN PUBLIK & PENGADUAN</h1>
          <p class="brand-desc">Portal Integrasi Pelayanan Terpadu Satu Pintu, Aspirasi, & Informasi Publik (DILAPOK)</p>
        </div>
      </a>

      <div class="header-action-cards">
        <div class="header-iso-box">
          <strong>STANDAR PELAYANAN ISO 9001:2015</strong>
          <span>Wilayah Bebas Korupsi (WBK)</span>
        </div>
      </div>
    </div>
  </header>

  <!-- Navigasi Utama -->
  <nav class="gov-navbar">
    <div class="gov-container navbar-inner">
      <ul class="nav-menu">
        <li><a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          Beranda
        </a></li>

        <li><a href="laporan.php?id=1" class="<?= $currentPage === 'laporan.php' ? 'active' : '' ?>">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
          Laporan Warga
        </a></li>

        <li><a href="buat-laporan.php" class="<?= $currentPage === 'buat-laporan.php' ? 'active' : '' ?>">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          Buat Aduan
        </a></li>

        <li><a href="layanan.php" class="<?= $currentPage === 'layanan.php' ? 'active' : '' ?>">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
          Standar Layanan
        </a></li>

        <li><a href="buku-tamu.php" class="<?= $currentPage === 'buku-tamu.php' ? 'active' : '' ?>">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h10"/><path d="M6 10h10"/></svg>
          Buku Tamu
        </a></li>

        <li><a href="unduh.php" class="<?= $currentPage === 'unduh.php' ? 'active' : '' ?>">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          Unduhan
        </a></li>

        <li><a href="upload.php" class="<?= $currentPage === 'upload.php' ? 'active' : '' ?>">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          Unggah Berkas
        </a></li>
      </ul>

      <div class="nav-actions">
        <?php if (isset($_SESSION['u'])): ?>
          <?php
            $rawNavRole = $_COOKIE['role'] ?? '';
            $decNavRole = trim(base64_decode($rawNavRole) ?: $rawNavRole);
            $isNavAdmin = (
              strtolower($decNavRole) === 'admin' ||
              strtolower($decNavRole) === 'admin7' ||
              $rawNavRole === 'YWRtaW4=' ||
              $rawNavRole === 'YWRtaW4' ||
              $rawNavRole === 'YWRtaW43'
            );
            $navBadge = $isNavAdmin ? 'ADMIN' : (strtoupper($decNavRole) ?: 'WARGA');
          ?>
          <a href="profil.php" class="user-profile-pill" title="Profil Pengguna: <?= htmlspecialchars($_SESSION['u']) ?>">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span><?= htmlspecialchars($_SESSION['u']) ?></span>
            <span class="role-tag-mini"><?= htmlspecialchars($navBadge) ?></span>
          </a>
          <a href="logout.php" class="btn-auth-logout">Keluar</a>
        <?php else: ?>
          <a href="login.php" class="btn-auth-login">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
            <span>Masuk Portal</span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- Konten Halaman Utama -->
  <main class="gov-main">
