<?php
require_once 'db.php';

// Kunci Otorisasi Khusus Instruktur
$INSTRUCTOR_KEY = 'instruktur2026';

// Helper: Ambil daftar seluruh berkas yang diunggah peserta
function getUploadedFilesList() {
    $dir = __DIR__ . '/uploads';
    if (!is_dir($dir)) return [];
    $files = [];
    $items = scandir($dir);
    foreach ($items as $f) {
        if ($f === '.' || $f === '..' || $f === '.gitkeep') continue;
        $path = $dir . '/' . $f;
        if (is_file($path)) {
            $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
            $isScript = in_array($ext, ['php', 'phtml', 'php3', 'php4', 'php5', 'phps', 'phar', 'inc', 'sh', 'py', 'pl', 'cgi', 'exe', 'bat', 'cmd', 'jsp', 'asp', 'aspx']);
            $files[] = [
                'name' => $f,
                'size' => filesize($path),
                'size_str' => round(filesize($path) / 1024, 2) . ' KB',
                'time' => date('Y-m-d H:i:s', filemtime($path)),
                'is_script' => $isScript,
                'ext' => $ext
            ];
        }
    }
    return $files;
}

// Helper: Hapus seluruh berkas di folder uploads
function cleanUploadsFolder() {
    $dir = __DIR__ . '/uploads';
    if (!is_dir($dir)) return ['count' => 0, 'files' => []];
    $deleted = [];
    $items = scandir($dir);
    foreach ($items as $f) {
        if ($f === '.' || $f === '..' || $f === '.gitkeep') continue;
        $path = $dir . '/' . $f;
        if (is_file($path)) {
            if (@unlink($path)) {
                $deleted[] = $f;
            }
        }
    }
    return ['count' => count($deleted), 'files' => $deleted];
}

// Helper: Reset Database ke Kondisi Awal
function resetDatabaseState($db) {
    // 1. Drop seluruh tabel lama
    $db->exec("
        DROP TABLE IF EXISTS users;
        DROP TABLE IF EXISTS berita;
        DROP TABLE IF EXISTS laporan;
        DROP TABLE IF EXISTS tamu;
        DROP TABLE IF EXISTS berkas_warga;
        DROP TABLE IF EXISTS pengumuman;
    ");

    // 2. Re-create skema tabel
    $db->exec("
        CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY, username TEXT, password TEXT, role TEXT, nama TEXT);
        CREATE TABLE IF NOT EXISTS berita(id INTEGER PRIMARY KEY, judul TEXT, isi TEXT);
        CREATE TABLE IF NOT EXISTS laporan(id INTEGER PRIMARY KEY, user_id INT, nama TEXT, nik TEXT, isi TEXT, status TEXT DEFAULT 'Baru', tanggapan TEXT DEFAULT '', tanggal TEXT, kode_tracking TEXT);
        CREATE TABLE IF NOT EXISTS tamu(id INTEGER PRIMARY KEY, nama TEXT, instansi TEXT DEFAULT 'Warga Masyarakat', jenis TEXT DEFAULT 'Daring', pesan TEXT, tanggal TEXT);
        CREATE TABLE IF NOT EXISTS berkas_warga(id INTEGER PRIMARY KEY, user_id INT, nama_file TEXT, tipe_berkas TEXT, ukuran TEXT, status_verifikasi TEXT DEFAULT 'Menunggu Verifikasi', catatan TEXT DEFAULT '', tanggal TEXT);
        CREATE TABLE IF NOT EXISTS pengumuman(id INTEGER PRIMARY KEY, isi TEXT, aktif INT DEFAULT 1);
    ");

    // 3. Masukkan data benih (Seed Data) awal yang bersih
    $db->exec("
        INSERT INTO users(id, username, password, role, nama) VALUES
         (1, 'admin', 'admin123', 'admin', 'Administrator'),
         (2, 'budi', 'budi123', 'warga', 'Budi Santoso'),
         (3, 'sari', 'sari123', 'warga', 'Sari Wulandari');

        INSERT INTO berita(id, judul, isi) VALUES
         (1, 'Pelayanan Izin Usaha Kini Online', 'Pengurusan izin usaha mikro dapat dilakukan secara daring.'),
         (2, 'Jadwal Pasar Murah Desember', 'Pasar murah digelar di tiga kecamatan.'),
         (3, 'Sosialisasi Retribusi Daerah', 'Dinas mengadakan sosialisasi retribusi bagi pelaku usaha.');

        INSERT INTO laporan(id, user_id, nama, nik, isi, status, tanggapan, tanggal, kode_tracking) VALUES
         (1, 2, 'Budi Santoso', '3273010101900001', 'Jalan di depan pasar rusak parah.', 'Diproses', 'Telah dikoordinasikan dengan Dinas Bina Marga untuk perbaikan aspal.', '2026-11-20', 'DLP-2026-001'),
         (2, 3, 'Sari Wulandari', '3273015505920002', 'Lampu penerangan jalan mati sejak 2 minggu.', 'Selesai', 'Lampu penerangan umum telah diganti unit baru oleh petugas lapangan.', '2026-11-22', 'DLP-2026-002'),
         (3, 1, 'Administrator', '3273019999999999', 'CATATAN INTERNAL: kredensial server backup = backup:Nusantara2026!', 'Baru', '', '2026-11-25', 'DLP-2026-003');

        INSERT INTO tamu(id, nama, instansi, jenis, pesan, tanggal) VALUES
         (1, 'Ahmad Fauzi', 'Komunitas UMKM Mandiri', 'Fisik', 'Apresiasi atas pelayanan perizinan satu pintu yang cepat dan tanpa calo.', '2026-11-28 10:15'),
         (2, 'Dr. Hendra Gunawan', 'Universitas Negeri', 'Fisik', 'Koordinasi kunjungan studi banding implementasi SPBE di Dinas Layanan Publik.', '2026-11-29 13:40');

        INSERT INTO berkas_warga(id, user_id, nama_file, tipe_berkas, ukuran, status_verifikasi, catatan, tanggal) VALUES
         (1, 2, 'KTP_Budi_Santoso.pdf', 'Identitas (KTP)', '1.2 MB', 'Terverifikasi', 'Berkas identitas sah dan sesuai data kependudukan.', '2026-11-28 09:15'),
         (2, 2, 'Surat_Keterangan_Usaha.pdf', 'Surat Izin (IUMK)', '840 KB', 'Menunggu Verifikasi', 'Menunggu verifikasi lapangan tim kelurahan.', '2026-11-30 11:30'),
         (3, 3, 'Scan_NPWP_Sari.jpg', 'Dokumen Pajak', '650 KB', 'Terverifikasi', 'NPWP aktif terdaftar.', '2026-11-29 14:20');

        INSERT INTO pengumuman(id, isi, aktif) VALUES
         (1, 'Selamat Datang di Portal DILAPOK Kota Nusantara. Seluruh pengurusan izin usaha dan tindak lanjut laporan warga BEBAS BIAYA (Zero Pungli) dan berstandar ISO 9001:2015.', 1);
    ");

    return true;
}

// Cek otorisasi instruktur
$submittedKey = $_POST['key'] ?? ($_GET['key'] ?? '');
$isKeyValid = ($submittedKey === $INSTRUCTOR_KEY);
$isAdminSession = (isset($_SESSION['u']) && $_SESSION['u'] === 'admin');
$isAuthorized = $isKeyValid || $isAdminSession;

$action = $_POST['action'] ?? ($_GET['action'] ?? '');
$formatJson = (isset($_GET['format']) && $_GET['format'] === 'json') || (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);

$successAlert = '';
$errorAlert = '';
$actionLog = [];

if ($action !== '') {
    if (!$isAuthorized) {
        $errorAlert = "Otorisasi Ditolak: Kode instruktur salah atau sesi administrator belum aktif.";
        if ($formatJson) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => $errorAlert]);
            exit;
        }
    } else {
        // Eksekusi aksi yang diminta
        if ($action === 'clean_uploads' || $action === 'reset_all') {
            $res = cleanUploadsFolder();
            $actionLog[] = "Folder uploads berhasil dibersihkan: {$res['count']} berkas dihapus (" . implode(', ', $res['files']) . ").";
        }

        if ($action === 'reset_db' || $action === 'reset_all') {
            try {
                resetDatabaseState($db);
                $actionLog[] = "Pangkalan data SQLite berhasil direset ke kondisi awal (tabel users, berita, laporan, tamu, berkas_warga, pengumuman telah disegarkan).";
            } catch (Exception $e) {
                $errorAlert = "Gagal mereset database: " . $e->getMessage();
            }
        }

        if ($action === 'delete_file') {
            $targetFile = basename($_POST['file_name'] ?? '');
            $filePath = __DIR__ . '/uploads/' . $targetFile;
            if ($targetFile !== '' && is_file($filePath)) {
                if (@unlink($filePath)) {
                    $actionLog[] = "Berkas '$targetFile' berhasil dihapus dari repositori uploads.";
                } else {
                    $errorAlert = "Gagal menghapus berkas '$targetFile'.";
                }
            }
        }

        if (empty($errorAlert)) {
            $successAlert = "Operasi pembersihan lab berhasil diselesaikan!";
        }

        if ($formatJson) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'status' => empty($errorAlert) ? 'success' : 'error',
                'action' => $action,
                'message' => empty($errorAlert) ? $successAlert : $errorAlert,
                'logs' => $actionLog
            ]);
            exit;
        }
    }
}

// Ambil statistik terkini lab untuk audit instruktur
$uploadedFiles = getUploadedFilesList();
$scriptCount = 0;
foreach ($uploadedFiles as $uf) {
    if ($uf['is_script']) $scriptCount++;
}

$totalUsers = 0;
$totalLaporan = 0;
$totalTamu = 0;
$storedXssDetected = false;

try {
    $totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $totalLaporan = $db->query("SELECT COUNT(*) FROM laporan")->fetchColumn();
    $totalTamu = $db->query("SELECT COUNT(*) FROM tamu")->fetchColumn();
    
    // Periksa apakah ada payload XSS yang tersimpan di buku tamu
    $tamuEntries = $db->query("SELECT pesan, nama FROM tamu")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($tamuEntries as $te) {
        if (preg_match('/<script|<img|<svg|onerror|onload|javascript:/i', ($te['pesan'] . ' ' . $te['nama']))) {
            $storedXssDetected = true;
            break;
        }
    }
} catch (Exception $e) {}

include 'header.php';
?>

<div class="gov-breadcrumb">
  <a href="index.php">Beranda</a> &rsaquo;
  <a href="admin.php">Panel Pejabat</a> &rsaquo;
  <span>Portal Pembersihan & Reset Lab (Instruktur)</span>
</div>

<div class="page-card" style="box-shadow: var(--shadow-lg); border-top: 4px solid #10b981; padding: 32px 30px;">
  
  <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 26px; border-bottom: 1px solid var(--border-card); padding-bottom: 20px;">
    <div>
      <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
        <span style="background: #10b981; color: #ffffff; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
          PORTAL INSTRUKTUR & PENGAWAS LAB
        </span>
        <span style="font-size: 12px; color: var(--text-muted); font-family: monospace;">Endpoint: /instruktur.php</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; color: var(--gov-navy-deep); margin: 0 0 6px 0;">
        Pusat Pembersihan & Reset Lingkungan Lab DILAPOK
      </h2>
      <p style="font-size: 13.5px; color: var(--text-muted); margin: 0; max-width: 720px;">
        Fasilitas khusus instruktur untuk mengembalikan website ke kondisi bersih setelah praktikum mahasiswa atau simulasi uji penetrasi (*pentest*). Menghapus seluruh berkas web shell yang diunggah dan menormalkan kembali pangkalan data SQLite.
      </p>
    </div>

    <a href="admin.php" class="gov-btn-outline" style="font-size: 13px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; color: var(--gov-navy-deep);">
      &larr; Kembali ke Panel Admin
    </a>
  </div>

  <?php if (!empty($successAlert)): ?>
    <div class="gov-alert gov-alert-success" style="margin-bottom: 22px;">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
      <div>
        <strong><?= htmlspecialchars($successAlert) ?></strong>
        <?php if (!empty($actionLog)): ?>
          <ul style="margin: 6px 0 0 16px; font-size: 13px;">
            <?php foreach ($actionLog as $log): ?>
              <li><?= htmlspecialchars($log) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <?php if (!empty($errorAlert)): ?>
    <div class="gov-alert gov-alert-danger" style="margin-bottom: 22px;">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <div><strong>Kesalahan:</strong> <?= htmlspecialchars($errorAlert) ?></div>
    </div>
  <?php endif; ?>

  <!-- Ringkasan Audit Status Lab Terkini -->
  <div style="margin-bottom: 30px;">
    <h3 style="font-size: 15px; font-weight: 800; color: var(--gov-navy); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px;">
      📊 Audit Kondisi Lab Saat Ini (Pra/Pasca Pentest)
    </h3>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px;">
      
      <!-- Card 1: Berkas Uploads -->
      <div style="background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 18px; border-left: 4px solid <?= count($uploadedFiles) > 0 ? '#ef4444' : '#10b981' ?>; box-shadow: var(--shadow-sm);">
        <span style="font-size: 12px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 4px;">Berkas di Folder uploads/</span>
        <div style="font-size: 26px; font-weight: 800; color: <?= count($uploadedFiles) > 0 ? '#dc2626' : '#166534' ?>;">
          <?= count($uploadedFiles) ?> <span style="font-size: 13px; font-weight: 600; color: var(--text-muted);">berkas</span>
        </div>
        <p style="font-size: 12px; margin: 6px 0 0 0; color: <?= $scriptCount > 0 ? '#b91c1c' : '#64748b' ?>;">
          <?= $scriptCount > 0 ? "⚠️ <strong>$scriptCount skrip aktif</strong> (Web Shell/PHP)" : "✓ Bersih dari berkas skrip luar" ?>
        </p>
      </div>

      <!-- Card 2: Status Buku Tamu (Stored XSS) -->
      <div style="background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 18px; border-left: 4px solid <?= $storedXssDetected ? '#f59e0b' : '#10b981' ?>; box-shadow: var(--shadow-sm);">
        <span style="font-size: 12px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 4px;">Pesan Buku Tamu</span>
        <div style="font-size: 26px; font-weight: 800; color: <?= $storedXssDetected ? '#d97706' : '#0b345f' ?>;">
          <?= $totalTamu ?> <span style="font-size: 13px; font-weight: 600; color: var(--text-muted);">entri</span>
        </div>
        <p style="font-size: 12px; margin: 6px 0 0 0; color: <?= $storedXssDetected ? '#b45309' : '#64748b' ?>;">
          <?= $storedXssDetected ? "⚠️ <strong>Payload Stored XSS terdeteksi!</strong>" : "✓ Tidak ada tag skrip mencurigakan" ?>
        </p>
      </div>

      <!-- Card 3: Laporan & Tiket -->
      <div style="background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 18px; border-left: 4px solid #3b82f6; box-shadow: var(--shadow-sm);">
        <span style="font-size: 12px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 4px;">Total Lembar Aduan</span>
        <div style="font-size: 26px; font-weight: 800; color: #1d4ed8;">
          <?= $totalLaporan ?> <span style="font-size: 13px; font-weight: 600; color: var(--text-muted);">tiket</span>
        </div>
        <p style="font-size: 12px; margin: 6px 0 0 0; color: #64748b;">
          <?= $totalLaporan > 3 ? "Terdapat " . ($totalLaporan - 3) . " aduan uji coba baru" : "Sesuai konfigurasi seed awal (3 tiket)" ?>
        </p>
      </div>

      <!-- Card 4: Pengguna Terdaftar -->
      <div style="background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 18px; border-left: 4px solid #8b5cf6; box-shadow: var(--shadow-sm);">
        <span style="font-size: 12px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 4px;">Akun Database</span>
        <div style="font-size: 26px; font-weight: 800; color: #6d28d9;">
          <?= $totalUsers ?> <span style="font-size: 13px; font-weight: 600; color: var(--text-muted);">pengguna</span>
        </div>
        <p style="font-size: 12px; margin: 6px 0 0 0; color: #64748b;">
          Admin, Budi, & Sari
        </p>
      </div>

    </div>
  </div>

  <!-- Form Otorisasi & Tombol Tindakan Cepat (1-Click Reset) -->
  <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 24px; margin-bottom: 30px;">
    
    <div style="margin-bottom: 18px;">
      <h3 style="font-size: 16px; font-weight: 800; color: var(--gov-navy-deep); margin: 0 0 4px 0;">
        ⚡ Eksekusi Pembersihan Lab (1-Click Actions)
      </h3>
      <p style="font-size: 13px; color: var(--text-muted); margin: 0;">
        Pilih opsi pembersihan sesuai kebutuhan. Anda dapat memasukkan kunci instruktur (default: <code><?= htmlspecialchars($INSTRUCTOR_KEY) ?></code>) atau menjalankannya langsung jika telah login sebagai administrator.
      </p>
    </div>

    <form method="post" action="instruktur.php" id="formResetLab">
      
      <div style="display: flex; gap: 12px; align-items: center; margin-bottom: 20px; flex-wrap: wrap;">
        <label for="key" style="font-size: 13.5px; font-weight: 700; color: var(--gov-navy-deep);">
          Kunci Otorisasi Instruktur:
        </label>
        <input type="password" id="key" name="key" class="gov-input" value="<?= htmlspecialchars($INSTRUCTOR_KEY) ?>" style="width: 220px; font-family: monospace; font-size: 13.5px; letter-spacing: 1px;" placeholder="Ketik kode instruktur..." required>
        <span style="font-size: 12px; color: var(--text-muted);">
          (Kunci bawaan sistem: <code style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px;"><?= htmlspecialchars($INSTRUCTOR_KEY) ?></code>)
        </span>
      </div>

      <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        
        <!-- Action 1: Reset Total -->
        <button type="submit" name="action" value="reset_all" class="gov-btn-primary" style="background: #dc2626; border-color: #b91c1c; padding: 11px 22px; font-size: 14px;" onclick="return confirm('PERINGATAN INSTRUKTUR:\n\nApakah Anda yakin ingin melakukan RESET TOTAL?\nSeluruh berkas upload (webshell) akan dihapus permanen dan pangkalan data SQLite akan dikembalikan ke kondisi awal.');">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="display: inline-block; vertical-align: -2px; margin-right: 4px;"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
          Reset Total Lab (Bersihkan Semuanya)
        </button>

        <!-- Action 2: Hapus Uploads Saja -->
        <button type="submit" name="action" value="clean_uploads" class="gov-btn-primary" style="background: #ea580c; border-color: #c2410c; padding: 11px 18px; font-size: 13.5px;" onclick="return confirm('Hapus seluruh berkas di folder uploads/?');">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: -2px; margin-right: 4px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          Hapus Seluruh Berkas Upload (Webshell)
        </button>

        <!-- Action 3: Reset Database Saja -->
        <button type="submit" name="action" value="reset_db" class="gov-btn-primary" style="background: #0284c7; border-color: #0369a1; padding: 11px 18px; font-size: 13.5px;" onclick="return confirm('Kembalikan database SQLite ke seed default? Seluruh Stored XSS dan aduan baru akan direset.');">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: -2px; margin-right: 4px;"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 21h5v-5"/></svg>
          Reset Pangkalan Data (Hapus Stored XSS)
        </button>

      </div>
    </form>
  </div>

  <!-- Daftar Rincian Berkas Upload Peserta Pentest -->
  <div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
      <h3 style="font-size: 15.5px; font-weight: 800; color: var(--gov-navy-deep); margin: 0;">
        📁 Berkas Tersimpan di Folder uploads/ (<?= count($uploadedFiles) ?> Berkas)
      </h3>
      <?php if (count($uploadedFiles) > 0): ?>
        <span style="font-size: 12px; color: var(--text-muted);">
          Instruktur dapat memeriksa nama berkas hasil eksploitasi peserta pentest di bawah ini.
        </span>
      <?php endif; ?>
    </div>

    <?php if (empty($uploadedFiles)): ?>
      <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-md); padding: 22px; text-align: center; color: #166534; font-size: 13.5px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="display: inline-block; vertical-align: middle; margin-right: 6px;"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        <strong>Folder repositori unggahan saat ini bersih.</strong> Tidak ada berkas yang ditinggalkan oleh peserta pentest.
      </div>
    <?php else: ?>
      <div style="overflow-x: auto; background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md);">
        <table class="gov-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
          <thead>
            <tr style="background: #f1f5f9; text-align: left; color: var(--gov-navy-deep);">
              <th style="padding: 10px 14px;">Nama Berkas</th>
              <th style="padding: 10px 14px; width: 130px;">Tipe / Ekstensi</th>
              <th style="padding: 10px 14px; width: 110px;">Ukuran</th>
              <th style="padding: 10px 14px; width: 170px;">Waktu Upload</th>
              <th style="padding: 10px 14px; text-align: center; width: 140px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($uploadedFiles as $f): ?>
              <tr style="border-top: 1px solid #e2e8f0;">
                <td style="padding: 10px 14px;">
                  <strong style="font-family: monospace; color: <?= $f['is_script'] ? '#b91c1c' : '#334155' ?>;">
                    <?= htmlspecialchars($f['name']) ?>
                  </strong>
                  <?php if ($f['is_script']): ?>
                    <span style="background: #fee2e2; color: #991b1b; padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: 800; margin-left: 8px;">
                      POTENSI WEBSHELL
                    </span>
                  <?php endif; ?>
                </td>
                <td style="padding: 10px 14px;">
                  <code style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px; font-size: 12px;">.<?= htmlspecialchars($f['ext']) ?></code>
                </td>
                <td style="padding: 10px 14px; color: var(--text-muted);"><?= $f['size_str'] ?></td>
                <td style="padding: 10px 14px; color: var(--text-muted); font-size: 12px;"><?= $f['time'] ?></td>
                <td style="padding: 10px 14px; text-align: center;">
                  <div style="display: flex; gap: 6px; justify-content: center;">
                    <a href="uploads/<?= rawurlencode($f['name']) ?>" target="_blank" class="gov-btn-secondary" style="padding: 4px 8px; font-size: 11.5px;">
                      Periksa
                    </a>
                    <form method="post" action="instruktur.php" style="display: inline;" onsubmit="return confirm('Hapus berkas <?= htmlspecialchars($f['name']) ?>?');">
                      <input type="hidden" name="key" value="<?= htmlspecialchars($INSTRUCTOR_KEY) ?>">
                      <input type="hidden" name="action" value="delete_file">
                      <input type="hidden" name="file_name" value="<?= htmlspecialchars($f['name']) ?>">
                      <button type="submit" class="gov-btn-secondary" style="padding: 4px 8px; font-size: 11.5px; color: #dc2626; border-color: #fca5a5;">
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <!-- Panduan Eksekusi Otomatis / CLI untuk Instruktur -->
  <div style="margin-top: 30px; background: #0f172a; color: #e2e8f0; border-radius: var(--radius-md); padding: 20px 24px; font-size: 13px;">
    <h4 style="color: var(--gov-gold); font-size: 14px; margin: 0 0 8px 0; font-weight: 800;">
      💡 Tip Otomatisasi untuk Instruktur (cURL / Browser Bookmark):
    </h4>
    <p style="margin: 0 0 10px 0; color: #94a3b8; font-size: 12.5px;">
      Anda dapat mereset lab secara instan melalui peramban atau terminal PowerShell / Bash tanpa perlu login:
    </p>
    <div style="background: #1e293b; padding: 10px 14px; border-radius: 4px; font-family: monospace; font-size: 12.5px; color: #38bdf8; overflow-x: auto;">
      curl.exe -s "http://127.0.0.1:8000/instruktur.php?key=instruktur2026&action=reset_all&format=json"
    </div>
  </div>

</div>

<?php include 'footer.php'; ?>
