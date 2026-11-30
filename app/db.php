<?php
session_start();
$dbDir = is_dir('/var/www/data') ? '/var/www/data' : __DIR__ . '/data';
if (!is_dir($dbDir)) {
    mkdir($dbDir, 0777, true);
}
$db = new PDO('sqlite:' . $dbDir . '/app.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY, username TEXT, password TEXT, role TEXT, nama TEXT);
CREATE TABLE IF NOT EXISTS berita(id INTEGER PRIMARY KEY, judul TEXT, isi TEXT);
CREATE TABLE IF NOT EXISTS laporan(id INTEGER PRIMARY KEY, user_id INT, nama TEXT, nik TEXT, isi TEXT, status TEXT DEFAULT 'Baru', tanggapan TEXT DEFAULT '', tanggal TEXT, kode_tracking TEXT);
CREATE TABLE IF NOT EXISTS tamu(id INTEGER PRIMARY KEY, nama TEXT, instansi TEXT DEFAULT 'Warga Masyarakat', jenis TEXT DEFAULT 'Daring', pesan TEXT, tanggal TEXT);
CREATE TABLE IF NOT EXISTS berkas_warga(id INTEGER PRIMARY KEY, user_id INT, nama_file TEXT, tipe_berkas TEXT, ukuran TEXT, status_verifikasi TEXT DEFAULT 'Menunggu Verifikasi', catatan TEXT DEFAULT '', tanggal TEXT);
CREATE TABLE IF NOT EXISTS pengumuman(id INTEGER PRIMARY KEY, isi TEXT, aktif INT DEFAULT 1);");

// Migrasi kolom jika tabel lama sudah ada di SQLite
try { $db->exec("ALTER TABLE laporan ADD COLUMN status TEXT DEFAULT 'Baru'"); } catch (Exception $e) {}
try { $db->exec("ALTER TABLE laporan ADD COLUMN tanggapan TEXT DEFAULT ''"); } catch (Exception $e) {}
try { $db->exec("ALTER TABLE laporan ADD COLUMN kode_tracking TEXT"); } catch (Exception $e) {}
try { $db->exec("ALTER TABLE laporan ADD COLUMN tanggal TEXT"); } catch (Exception $e) {}
try { $db->exec("ALTER TABLE tamu ADD COLUMN instansi TEXT DEFAULT 'Warga Masyarakat'"); } catch (Exception $e) {}
try { $db->exec("ALTER TABLE tamu ADD COLUMN jenis TEXT DEFAULT 'Daring'"); } catch (Exception $e) {}
try { $db->exec("ALTER TABLE tamu ADD COLUMN tanggal TEXT"); } catch (Exception $e) {}

if ($db->query("SELECT COUNT(*) FROM users")->fetchColumn() == 0) {
  $db->exec("INSERT INTO users(username,password,role,nama) VALUES
   ('admin','admin123','admin','Administrator'),('budi','budi123','warga','Budi Santoso'),('sari','sari123','warga','Sari Wulandari');
  INSERT INTO berita(judul,isi) VALUES
   ('Pelayanan Izin Usaha Kini Online','Pengurusan izin usaha mikro dapat dilakukan secara daring.'),
   ('Jadwal Pasar Murah Desember','Pasar murah digelar di tiga kecamatan.'),
   ('Sosialisasi Retribusi Daerah','Dinas mengadakan sosialisasi retribusi bagi pelaku usaha.');
  INSERT INTO laporan(user_id,nama,nik,isi,status,tanggapan,tanggal,kode_tracking) VALUES
   (2,'Budi Santoso','3273010101900001','Jalan di depan pasar rusak parah.','Diproses','Telah dikoordinasikan dengan Dinas Bina Marga untuk perbaikan aspal.','2026-11-20','DLP-2026-001'),
   (3,'Sari Wulandari','3273015505920002','Lampu penerangan jalan mati sejak 2 minggu.','Selesai','Lampu penerangan umum telah diganti unit baru oleh petugas lapangan.','2026-11-22','DLP-2026-002'),
   (1,'Administrator','3273019999999999','CATATAN INTERNAL: kredensial server backup = backup:Nusantara2026!','Baru','','2026-11-25','DLP-2026-003');
  INSERT INTO tamu(nama,instansi,jenis,pesan,tanggal) VALUES
   ('Ahmad Fauzi','Komunitas UMKM Mandiri','Fisik','Apresiasi atas pelayanan perizinan satu pintu yang cepat dan tanpa calo.','2026-11-28 10:15'),
   ('Dr. Hendra Gunawan','Universitas Negeri','Fisik','Koordinasi kunjungan studi banding implementasi SPBE di Dinas Layanan Publik.','2026-11-29 13:40');
  INSERT INTO berkas_warga(user_id,nama_file,tipe_berkas,ukuran,status_verifikasi,catatan,tanggal) VALUES
   (2,'KTP_Budi_Santoso.pdf','Identitas (KTP)','1.2 MB','Terverifikasi','Berkas identitas sah dan sesuai data kependudukan.','2026-11-28 09:15'),
   (2,'Surat_Keterangan_Usaha.pdf','Surat Izin (IUMK)','840 KB','Menunggu Verifikasi','Menunggu verifikasi lapangan tim kelurahan.','2026-11-30 11:30'),
   (3,'Scan_NPWP_Sari.jpg','Dokumen Pajak','650 KB','Terverifikasi','NPWP aktif terdaftar.','2026-11-29 14:20');
  INSERT INTO pengumuman(isi,aktif) VALUES
   ('Selamat Datang di Portal DILAPOK Kota Nusantara. Seluruh pengurusan izin usaha dan tindak lanjut laporan warga BEBAS BIAYA (Zero Pungli) dan berstandar ISO 9001:2015.', 1);");
}

// Pastikan data kode tracking terisi pada data awal
$db->exec("UPDATE laporan SET status = 'Diproses', kode_tracking = 'DLP-2026-001', tanggal = '2026-11-20' WHERE id = 1 AND (kode_tracking IS NULL OR kode_tracking = '')");
$db->exec("UPDATE laporan SET status = 'Selesai', kode_tracking = 'DLP-2026-002', tanggal = '2026-11-22' WHERE id = 2 AND (kode_tracking IS NULL OR kode_tracking = '')");
$db->exec("UPDATE laporan SET status = 'Baru', kode_tracking = 'DLP-2026-003', tanggal = '2026-11-25' WHERE id = 3 AND (kode_tracking IS NULL OR kode_tracking = '')");
$db->exec("UPDATE tamu SET instansi = 'Komunitas UMKM Mandiri', jenis = 'Fisik', tanggal = '2026-11-28 10:15' WHERE id = 1 AND (instansi IS NULL OR instansi = '')");
$db->exec("UPDATE tamu SET instansi = 'Universitas Negeri', jenis = 'Fisik', tanggal = '2026-11-29 13:40' WHERE id = 2 AND (instansi IS NULL OR instansi = '')");

if ($db->query("SELECT COUNT(*) FROM berkas_warga")->fetchColumn() == 0) {
  $db->exec("INSERT INTO berkas_warga(user_id,nama_file,tipe_berkas,ukuran,status_verifikasi,catatan,tanggal) VALUES
   (2,'KTP_Budi_Santoso.pdf','Identitas (KTP)','1.2 MB','Terverifikasi','Berkas identitas sah dan sesuai data kependudukan.','2026-11-28 09:15'),
   (2,'Surat_Keterangan_Usaha.pdf','Surat Izin (IUMK)','840 KB','Menunggu Verifikasi','Menunggu verifikasi lapangan tim kelurahan.','2026-11-30 11:30'),
   (3,'Scan_NPWP_Sari.jpg','Dokumen Pajak','650 KB','Terverifikasi','NPWP aktif terdaftar.','2026-11-29 14:20');");
}

if ($db->query("SELECT COUNT(*) FROM pengumuman")->fetchColumn() == 0) {
  $db->exec("INSERT INTO pengumuman(isi,aktif) VALUES
   ('Selamat Datang di Portal DILAPOK Kota Nusantara. Seluruh pengurusan izin usaha dan tindak lanjut laporan warga BEBAS BIAYA (Zero Pungli) dan berstandar ISO 9001:2015.', 1);");
}
