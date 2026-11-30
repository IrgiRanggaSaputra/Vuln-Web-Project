<?php
require_once 'db.php';
include 'header.php';
?>

<div class="gov-breadcrumb">
  <a href="index.php">Beranda</a> &rsaquo;
  <span>Standar Pelayanan Publik & Regulasi</span>
</div>

<div class="page-card">
  <div class="section-header">
    <div>
      <h2 class="section-title">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        Standar Pelayanan Publik & Maklumat Resmi
      </h2>
      <p class="section-subtitle">Komitmen tata kelola pelayanan yang transparan, bebas biaya pungli, dan berorientasi pada kepuasan masyarakat.</p>
    </div>
  </div>

  <!-- Maklumat Pelayanan Resmi -->
  <div style="background: linear-gradient(135deg, #fef9e7 0%, #fffdf5 100%); border: 2px solid #e0c36b; border-radius: var(--radius-md); padding: 26px 30px; margin-bottom: 28px; text-align: center;">
    <span style="font-size: 11.5px; font-weight: 800; color: #a17c10; text-transform: uppercase; letter-spacing: 1.5px; display: block; margin-bottom: 6px;">
      KEPUTUSAN KEPALA DINAS LAYANAN PUBLIK KOTA NUSANTARA NOMOR 42/KPTS/2026
    </span>
    <h3 style="font-size: 19px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 10px;">
      "MAKLUMAT PELAYANAN PRIMA DAN INTEGRITAS"
    </h3>
    <p style="font-size: 14.5px; color: #475569; max-width: 820px; margin: 0 auto; line-height: 1.7; font-style: italic;">
      &ldquo;Dengan ini kami menyatakan sanggup menyelenggarakan pelayanan publik sesuai standar pelayanan yang telah ditetapkan, memberikan kemudahan akses perizinan usaha masyarakat secara transparan, serta siap menerima sanksi sesuai peraturan perundang-undangan apabila tidak menepati janji ini.&rdquo;
    </p>
  </div>

  <!-- Grid Standar Pelayanan -->
  <h3 style="font-size: 17px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 16px;">
    Katalog Standar Operasional Prosedur (SOP)
  </h3>

  <div class="services-grid" style="margin-bottom: 28px;">
    <div class="service-tile" style="cursor: default;">
      <div class="service-icon-box" style="background: #e0f2fe; color: #0284c7;">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
      </div>
      <h4 class="service-title">Izin Usaha Mikro & Kecil (IUMK)</h4>
      <p class="service-desc">Layanan penerbitan tanda bukti izin usaha mikro secara online. Syarat: KTP, pas foto, dan surat pengantar kelurahan.</p>
      <span style="font-size: 12px; font-weight: 700; color: #0284c7;">⏱️ Waktu Proses: 1 Hari Kerja</span>
    </div>

    <div class="service-tile" style="cursor: default;">
      <div class="service-icon-box" style="background: #dcfce7; color: #16a34a;">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      </div>
      <h4 class="service-title">Tindak Lanjut Laporan Warga</h4>
      <p class="service-desc">Penanganan laporan jalan rusak, penerangan umum mati, dan gangguan fasilitas. Dikoordinasikan dengan dinas teknis.</p>
      <span style="font-size: 12px; font-weight: 700; color: #16a34a;">⏱️ Respon Awal: Maksimal 24 Jam</span>
    </div>

    <div class="service-tile" style="cursor: default;">
      <div class="service-icon-box" style="background: #fef3c7; color: #d97706;">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      </div>
      <h4 class="service-title">Verifikasi Berkas Persyaratan</h4>
      <p class="service-desc">Pemeriksaan keabsahan dokumen pendukung melalui sistem repositori dokumen dinas terpadu.</p>
      <span style="font-size: 12px; font-weight: 700; color: #d97706;">⏱️ Biaya: Rp 0,- (Gratis)</span>
    </div>
  </div>

  <!-- FAQ Section -->
  <h3 style="font-size: 17px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 16px;">
    Pertanyaan yang Sering Diajukan (FAQ)
  </h3>

  <div style="display: flex; flex-direction: column; gap: 12px;">
    <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 18px 20px;">
      <h4 style="font-size: 14.5px; font-weight: 700; color: var(--gov-navy-deep); margin-bottom: 6px;">
        1. Apakah seluruh pengurusan izin di DILAPOK dipungut biaya?
      </h4>
      <p style="font-size: 13.5px; color: var(--text-body); margin: 0;">
        Tidak. Seluruh pelayanan perizinan dan tindak lanjut laporan masyarakat diselenggarakan <strong>GRATIS tanpa pungutan biaya apa pun</strong>. Laporkan segala bentuk indikasi pungli ke call center 1500-112.
      </p>
    </div>

    <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 18px 20px;">
      <h4 style="font-size: 14.5px; font-weight: 700; color: var(--gov-navy-deep); margin-bottom: 6px;">
        2. Bagaimana cara memantau status laporan pengaduan yang telah dikirim?
      </h4>
      <p style="font-size: 13.5px; color: var(--text-body); margin: 0;">
        Warga dapat mengecek melalui menu <strong>Cek Laporan</strong> dengan memasukkan nomor tiket pengaduan yang didapatkan saat pendaftaran laporan.
      </p>
    </div>

    <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 18px 20px;">
      <h4 style="font-size: 14.5px; font-weight: 700; color: var(--gov-navy-deep); margin-bottom: 6px;">
        3. Dokumen apa saja yang perlu dilampirkan pada menu Unggah Berkas?
      </h4>
      <p style="font-size: 13.5px; color: var(--text-body); margin: 0;">
        Dokumen scan identitas (KTP/KK), formulir permohonan yang telah diisi, foto dokumentasi fasilitas yang dilaporkan, atau surat rekomendasi instansi terkait.
      </p>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
