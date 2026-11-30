<?php
include 'header.php';
$q = $_GET['q'] ?? '';

// Hitung statistik aktual dari database SQLite
$totalLaporan = 0;
$totalBerita = 0;
$totalTamu = 0;
try {
  $totalLaporan = $db->query("SELECT COUNT(*) FROM laporan")->fetchColumn();
  $totalBerita = $db->query("SELECT COUNT(*) FROM berita")->fetchColumn();
  $totalTamu = $db->query("SELECT COUNT(*) FROM tamu")->fetchColumn();
} catch (Exception $e) {}
?>

<!-- Hero Banner Resmi & Pencarian -->
<section class="hero-wrapper">
  <span class="hero-pill">
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
    Portal Pelayanan Publik Kota Nusantara
  </span>
  <h2 class="hero-title">Mewujudkan Pelayanan Terpadu yang Cepat, Akuntabel, dan Bebas Pungli</h2>
  <p class="hero-subtitle">Satu pintu akses informasi program pemerintah daerah, pengurusan berkas persyaratan administrasi, pemantauan pengaduan masyarakat, serta penyampaian aspirasi warga.</p>
  
  <form method="get" action="index.php" class="hero-search-box">
    <input type="text" name="q" class="hero-search-input" placeholder="Cari warta kedinasan, surat edaran, atau pengumuman..." value="">
    <button type="submit" class="btn-hero-search">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
      Cari Informasi
    </button>
  </form>
</section>

<!-- Statistik Kinerja Layanan Publik -->
<div class="stats-strip">
  <div class="stat-card">
    <div class="stat-icon stat-icon-blue">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
    </div>
    <div>
      <div class="stat-number"><?= 1240 + (int)$totalLaporan ?></div>
      <div class="stat-title">Total Aduan Terproses</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon stat-icon-gold">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
    </div>
    <div>
      <div class="stat-number">98.4%</div>
      <div class="stat-title">Indeks Kepuasan (IKM)</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon stat-icon-green">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Z"/></svg>
    </div>
    <div>
      <div class="stat-number"><?= (int)$totalBerita ?></div>
      <div class="stat-title">Warta & Regulasi Aktif</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon stat-icon-purple">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
    </div>
    <div>
      <div class="stat-number">24 Jam</div>
      <div class="stat-title">Standar Respon Awal</div>
    </div>
  </div>
</div>

<!-- Layanan Unggulan (Quick Service Tiles) -->
<div style="margin-bottom: 30px;">
  <div class="section-header" style="margin-bottom: 16px;">
    <div>
      <h3 style="font-size: 18px; font-weight: 800; color: var(--gov-navy-deep);">Pusat Layanan Terpadu Warga</h3>
      <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Pilih kanal layanan elektronik sesuai kebutuhan permohonan atau pengaduan Anda.</p>
    </div>
  </div>

  <div class="services-grid">
    <a href="buat-laporan.php" class="service-tile">
      <div class="service-icon-box">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
      </div>
      <h4 class="service-title">Buat Pengaduan Baru</h4>
      <p class="service-desc">Laporkan kerusakan jalan, penerangan lampu mati, atau kendala fasilitas umum dengan nomor registrasi tiket resmi.</p>
      <span class="service-cta">Daftarkan Laporan &rarr;</span>
    </a>

    <a href="laporan.php?id=1" class="service-tile">
      <div class="service-icon-box">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </div>
      <h4 class="service-title">Pantau Status Laporan</h4>
      <p class="service-desc">Periksa tindak lanjut penanganan laporan pengaduan masyarakat secara berkala melalui sistem tiket.</p>
      <span class="service-cta">Cek Nomor Tiket &rarr;</span>
    </a>

    <a href="upload.php" class="service-tile">
      <div class="service-icon-box">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
      </div>
      <h4 class="service-title">Unggah Dokumen Syarat</h4>
      <p class="service-desc">Layanan berkas elektronik izin usaha mikro (IUMK), scan tanda pengenal, dan dokumen permohonan dinas.</p>
      <span class="service-cta">Unggah Sekarang &rarr;</span>
    </a>

    <a href="unduh.php" class="service-tile">
      <div class="service-icon-box">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      </div>
      <h4 class="service-title">Regulasi & Panduan</h4>
      <p class="service-desc">Unduh berkas standar operasional prosedur (SOP), maklumat pelayanan, dan panduan perizinan resmi daerah.</p>
      <span class="service-cta">Buka Dokumen &rarr;</span>
    </a>
  </div>
</div>

<!-- Sambutan Kepala Dinas -->
<div class="sambutan-card">
  <div class="sambutan-avatar-box">
    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
  </div>
  <div class="sambutan-text">
    <h4>Drs. H. Bambang Suryono, M.Si</h4>
    <span class="kadin-title">Kepala Dinas Layanan Publik Kota Nusantara</span>
    <p>&ldquo;Selamat datang di Portal DILAPOK. Transformasi digital ini kami persembahkan untuk memastikan setiap warga Kota Nusantara mendapatkan pelayanan birokrasi yang cepat, transparan, dan tanpa hambatan. Mari bersama mengawasi dan membangun kota kita menuju pelayanan publik berkelas dunia.&rdquo;</p>
  </div>
</div>

<!-- Hasil Pencarian Jika Ada Query -->
<?php
if ($q !== '') {
  // VULN: Reflected XSS (Variabel $q dicetak langsung tanpa htmlspecialchars)
  echo "<div class='gov-alert gov-alert-info'>
          <svg width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'><circle cx='12' cy='12' r='10'/><path d='M12 16v-4'/><path d='M12 8h.01'/></svg>
          <div>Hasil pencarian informasi publik untuk kata kunci: <b>$q</b></div>
        </div>";
}
?>

<!-- Warta & Pengumuman Kedinasan -->
<div class="page-card">
  <div class="section-header">
    <div>
      <h2 class="section-title">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
        Warta Kedinasan & Pengumuman Resmi
      </h2>
      <p class="section-subtitle">Pembaruan kebijakan pemerintah kota, jadwal pelayanan jemput bola, dan sosialisasi regulasi daerah.</p>
    </div>
  </div>

  <div class="news-grid">
    <?php
    try {
      // VULN: SQL Injection (Input $q digabungkan langsung ke dalam query string LIKE)
      $sql = "SELECT id,judul,isi FROM berita WHERE judul LIKE '%$q%'";
      $stmt = $db->query($sql);
      
      $adaBerita = false;
      foreach ($stmt as $r) {
        $adaBerita = true;
        echo "<article class='news-card'>
                <div class='news-header-meta'>
                  <span class='news-badge'>Warta Resmi</span>
                  <span class='news-date'>November 2026</span>
                </div>
                <div class='news-card-body'>
                  <h3 class='news-title'>{$r['judul']}</h3>
                  <p class='news-snippet'>{$r['isi']}</p>
                </div>
              </article>";
      }

      if (!$adaBerita) {
        echo "<p style='color: var(--text-muted); font-style: italic; padding: 12px 0;'>Tidak ada berita atau pengumuman yang sesuai dengan kata kunci pencarian Anda.</p>";
      }
    } catch (Exception $e) {
      // VULN: Verbose Error / Information Disclosure (Pesan error SQLite ditampilkan mentah ke pengguna)
      echo "<div class='error-debug-box'><strong>Kesalahan Database (Query Exception):</strong>\n" . $e->getMessage() . "</div>";
    }
    ?>
  </div>
</div>

<?php include 'footer.php'; ?>
