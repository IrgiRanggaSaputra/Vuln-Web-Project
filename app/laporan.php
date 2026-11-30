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

// Akses Publik Ditolak: Wajib Login
if (!$isLoggedIn) {
  header('Location: login.php?msg=auth_required&ref=laporan.php');
  exit;
}

$myUserId = $_SESSION['id'] ?? 2;
$feedbackMsg = '';

// Tindakan Administrator: Update Status & Beri Tanggapan
if ($isAdmin && $_POST && isset($_POST['action']) && $_POST['action'] === 'update_laporan') {
  $targetId = (int)($_POST['laporan_id'] ?? 0);
  $newStatus = $_POST['status'] ?? 'Baru';
  $tanggapan = trim($_POST['tanggapan'] ?? '');
  if ($targetId > 0) {
    $stmt = $db->prepare("UPDATE laporan SET status = ?, tanggapan = ? WHERE id = ?");
    $stmt->execute([$newStatus, $tanggapan, $targetId]);
    $feedbackMsg = "Status laporan #$targetId berhasil diperbarui menjadi '$newStatus'.";
  }
}

// Filter Status untuk Administrator
$statusFilter = $_GET['filter'] ?? 'Semua';

include 'header.php';
$id = $_GET['id'] ?? null;
?>

<div class="gov-breadcrumb">
  <a href="index.php">Beranda</a> &rsaquo;
  <span><?= $isAdmin ? 'Panel Pengawasan & Rekap Aduan Warga' : 'Daftar Laporan Warga' ?></span>
</div>

<div class="page-card">
  <div class="section-header">
    <div>
      <h2 class="section-title">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        <?= $isAdmin ? 'Rekapitulasi Seluruh Pengaduan & Tindak Lanjut Dinas' : 'Pemantauan Laporan & Aspirasi Anda' ?>
      </h2>
      <p class="section-subtitle">
        <?= $isAdmin ? 'Kelola seluruh laporan masuk dari masyarakat, filter status penanganan, perbarui progres, dan sampaikan tanggapan kedinasan.' : 'Pantau perkembangan penanganan pengaduan yang telah Anda kirimkan ke Dinas Layanan Publik.' ?>
      </p>
    </div>

    <span style="background: <?= $isAdmin ? '#fee2e2' : '#e0f2fe' ?>; color: <?= $isAdmin ? '#991b1b' : '#0369a1' ?>; border: 1px solid <?= $isAdmin ? '#fca5a5' : '#bae6fd' ?>; padding: 6px 14px; border-radius: var(--radius-sm); font-size: 12.5px; font-weight: 800;">
      Akses Terverifikasi: <?= $isAdmin ? 'ADMINISTRATOR' : 'WARGA TERDAFTAR' ?>
    </span>
  </div>

  <?php if ($feedbackMsg !== ''): ?>
    <div class="gov-alert gov-alert-success" style="margin-bottom: 20px;">
      ✓ <?= htmlspecialchars($feedbackMsg) ?>
    </div>
  <?php endif; ?>

  <?php if ($isAdmin): ?>
    <!-- ==================== TAMPILAN ADMIN: REKAP SELURUH LAPORAN ==================== -->
    <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 18px 22px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
      <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
        <span style="font-size: 13px; font-weight: 700; color: var(--gov-navy);">Filter Status:</span>
        <a href="laporan.php?filter=Semua" class="gov-btn-secondary" style="padding: 5px 12px; font-size: 12px; <?= $statusFilter === 'Semua' ? 'background: #0b345f; color: #fff;' : '' ?>">Semua</a>
        <a href="laporan.php?filter=Baru" class="gov-btn-secondary" style="padding: 5px 12px; font-size: 12px; <?= $statusFilter === 'Baru' ? 'background: #0b345f; color: #fff;' : '' ?>">Baru</a>
        <a href="laporan.php?filter=Diproses" class="gov-btn-secondary" style="padding: 5px 12px; font-size: 12px; <?= $statusFilter === 'Diproses' ? 'background: #0b345f; color: #fff;' : '' ?>">Diproses</a>
        <a href="laporan.php?filter=Selesai" class="gov-btn-secondary" style="padding: 5px 12px; font-size: 12px; <?= $statusFilter === 'Selesai' ? 'background: #0b345f; color: #fff;' : '' ?>">Selesai</a>
        <a href="laporan.php?filter=Ditolak" class="gov-btn-secondary" style="padding: 5px 12px; font-size: 12px; <?= $statusFilter === 'Ditolak' ? 'background: #0b345f; color: #fff;' : '' ?>">Ditolak</a>
      </div>

      <!-- Form Cek Detail / SQLi Test Box -->
      <form method="get" action="laporan.php" style="display: flex; gap: 6px;">
        <input type="text" name="id" class="gov-input" style="width: 150px; padding: 6px 10px; font-size: 12.5px;" placeholder="Cari ID Tiket..." value="<?= htmlspecialchars((string)($id ?? '')) ?>">
        <button type="submit" class="gov-btn-primary" style="padding: 6px 14px; font-size: 12.5px;">Buka Lembar</button>
      </form>
    </div>

    <?php
      $querySql = "SELECT * FROM laporan";
      if ($statusFilter !== 'Semua') {
        $querySql .= " WHERE status = " . $db->quote($statusFilter);
      }
      $querySql .= " ORDER BY id DESC";
      $allReports = $db->query($querySql)->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div style="overflow-x: auto; background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); margin-bottom: 28px;">
      <table class="gov-table" style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="background: #f1f5f9; text-align: left; font-size: 12.5px; color: var(--gov-navy-deep);">
            <th style="padding: 12px 14px; width: 80px;">No. Tiket</th>
            <th style="padding: 12px 14px; width: 180px;">Pelapor (NIK)</th>
            <th style="padding: 12px 14px;">Uraian Aduan Warga</th>
            <th style="padding: 12px 14px; width: 120px;">Status Progres</th>
            <th style="padding: 12px 14px; width: 220px;">Tanggapan Dinas & Tindak Lanjut</th>
            <th style="padding: 12px 14px; text-align: center; width: 110px;">Aksi</th>
          </tr>
        </thead>
        <tbody style="font-size: 13px;">
          <?php foreach ($allReports as $rep): ?>
            <tr style="border-top: 1px solid #e2e8f0; vertical-align: top;">
              <td style="padding: 12px 14px; font-weight: 800; font-family: monospace; color: #0b345f;">
                #<?= htmlspecialchars((string)$rep['id']) ?><br>
                <span style="font-size: 11px; color: var(--text-muted);"><?= htmlspecialchars($rep['kode_tracking'] ?? '-') ?></span>
              </td>
              <td style="padding: 12px 14px;">
                <strong><?= htmlspecialchars($rep['nama']) ?></strong><br>
                <code style="font-size: 11.5px; color: #991b1b;"><?= htmlspecialchars($rep['nik']) ?></code>
              </td>
              <td style="padding: 12px 14px; color: #334155;">
                <?= htmlspecialchars($rep['isi']) ?>
              </td>
              <td style="padding: 12px 14px;">
                <?php
                  $s = $rep['status'] ?? 'Baru';
                  $bg = '#fef3c7'; $col = '#92400e';
                  if ($s === 'Selesai') { $bg = '#dcfce7'; $col = '#166534'; }
                  elseif ($s === 'Diproses') { $bg = '#e0f2fe'; $col = '#0369a1'; }
                  elseif ($s === 'Ditolak') { $bg = '#fee2e2'; $col = '#991b1b'; }
                ?>
                <span style="background: <?= $bg ?>; color: <?= $col ?>; padding: 3px 8px; border-radius: 10px; font-size: 11.5px; font-weight: 800; display: inline-block;">
                  <?= htmlspecialchars($s) ?>
                </span>
              </td>
              <td style="padding: 12px 14px; font-size: 12.5px;">
                <form method="post" action="laporan.php" style="display: flex; flex-direction: column; gap: 6px;">
                  <input type="hidden" name="action" value="update_laporan">
                  <input type="hidden" name="laporan_id" value="<?= htmlspecialchars((string)$rep['id']) ?>">
                  <select name="status" class="gov-select" style="padding: 4px 8px; font-size: 12px; height: 30px;">
                    <option value="Baru" <?= ($rep['status'] ?? '') === 'Baru' ? 'selected' : '' ?>>Baru</option>
                    <option value="Diproses" <?= ($rep['status'] ?? '') === 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                    <option value="Selesai" <?= ($rep['status'] ?? '') === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                    <option value="Ditolak" <?= ($rep['status'] ?? '') === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                  </select>
                  <input type="text" name="tanggapan" class="gov-input" style="padding: 4px 8px; font-size: 12px;" placeholder="Ketik tanggapan resmi..." value="<?= htmlspecialchars($rep['tanggapan'] ?? '') ?>">
                  <button type="submit" class="gov-btn-primary" style="padding: 4px 10px; font-size: 11.5px; align-self: flex-start;">Simpan Respon</button>
                </form>
              </td>
              <td style="padding: 12px 14px; text-align: center;">
                <a href="laporan.php?id=<?= htmlspecialchars((string)$rep['id']) ?>" class="gov-btn-secondary" style="padding: 4px 10px; font-size: 11.5px;">
                  Buka Lembar
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  <?php else: ?>
    <!-- ==================== TAMPILAN WARGA: HANYA LAPORAN MILIK WARGA SENDIRI ==================== -->
    <div style="background: #f8fafc; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 18px 22px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
      <div>
        <h3 style="font-size: 15px; font-weight: 800; color: var(--gov-navy); margin-bottom: 2px;">
          Laporan Pengaduan yang Anda Kirimkan
        </h3>
        <p style="font-size: 12.5px; color: var(--text-muted); margin: 0;">Sesuai regulasi privasi publik, warga hanya dapat memantau lembar laporan milik sendiri.</p>
      </div>

      <!-- Form Cek ID Tiket Warga (Titik Uji Kerentanan IDOR) -->
      <form method="get" action="laporan.php" style="display: flex; gap: 6px;">
        <input type="text" name="id" class="gov-input" style="width: 140px; padding: 7px 12px; font-size: 13px;" placeholder="Cek No. Tiket..." value="<?= htmlspecialchars((string)($id ?? '')) ?>">
        <button type="submit" class="gov-btn-primary" style="padding: 7px 14px; font-size: 13px;">Buka Tiket</button>
      </form>
    </div>

    <?php
      // Rekap laporan milik warga sendiri
      $myReports = $db->query("SELECT * FROM laporan WHERE user_id = $myUserId ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <?php if (!empty($myReports)): ?>
      <div style="overflow-x: auto; background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); margin-bottom: 28px;">
        <table class="gov-table" style="width: 100%; border-collapse: collapse;">
          <thead>
            <tr style="background: #f1f5f9; text-align: left; font-size: 12.5px; color: var(--gov-navy-deep);">
              <th style="padding: 12px 14px;">Nomor Tiket</th>
              <th style="padding: 12px 14px;">Kode Tracking</th>
              <th style="padding: 12px 14px;">Uraian Keluhan</th>
              <th style="padding: 12px 14px;">Status Penanganan</th>
              <th style="padding: 12px 14px; text-align: center;">Aksi</th>
            </tr>
          </thead>
          <tbody style="font-size: 13px;">
            <?php foreach ($myReports as $rep): ?>
              <tr style="border-top: 1px solid #e2e8f0;">
                <td style="padding: 12px 14px; font-weight: 800; font-family: monospace; color: #0b345f;">#<?= htmlspecialchars((string)$rep['id']) ?></td>
                <td style="padding: 12px 14px; color: #0369a1; font-weight: 700;"><?= htmlspecialchars($rep['kode_tracking'] ?? '-') ?></td>
                <td style="padding: 12px 14px;"><?= htmlspecialchars(mb_strimwidth($rep['isi'], 0, 75, "...")) ?></td>
                <td style="padding: 12px 14px;">
                  <span style="background: #e0f2fe; color: #0369a1; padding: 3px 8px; border-radius: 10px; font-size: 11.5px; font-weight: 800;">
                    <?= htmlspecialchars($rep['status'] ?? 'Baru') ?>
                  </span>
                </td>
                <td style="padding: 12px 14px; text-align: center;">
                  <a href="laporan.php?id=<?= htmlspecialchars((string)$rep['id']) ?>" class="gov-btn-secondary" style="padding: 4px 10px; font-size: 11.5px;">
                    Lihat Lembar
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

  <?php endif; ?>

  <!-- ==================== LEMBAR DETAIL TIKET PENGADUAN ==================== -->
  <!-- VULN: IDOR (Insecure Direct Object Reference) + Numeric SQL Injection -->
  <?php if ($id !== null): ?>
    <div style="border-top: 2px solid var(--border-card); margin-top: 14px; padding-top: 24px;">
      <h3 style="font-size: 16.5px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 14px;">
        Lembar Pengaduan Resmi: Tiket #<?= htmlspecialchars((string)$id) ?>
      </h3>

      <?php
      try {
        // VULN: IDOR & SQL Injection Numerik (Input $id dimasukkan langsung ke klausa SQL WHERE id=$id)
        $sql = "SELECT * FROM laporan WHERE id=$id";
        $r = $db->query($sql)->fetch(PDO::FETCH_ASSOC);

        if ($r) {
          echo "<div style='background: #ffffff; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm);'>
                  <div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 18px; border-bottom: 1px solid var(--border-card); padding-bottom: 16px;'>
                    <div>
                      <span style='font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 2px;'>Nama Pelapor:</span>
                      <strong style='font-size: 15.5px; color: var(--text-heading);'>" . htmlspecialchars($r['nama'] ?? '') . "</strong>
                    </div>
                    <div>
                      <span style='font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 2px;'>Nomor Induk Kependudukan (NIK):</span>
                      <strong style='font-size: 15px; color: #b91c1c; font-family: monospace; letter-spacing: 0.5px;'>" . htmlspecialchars($r['nik'] ?? '') . "</strong>
                    </div>
                    <div>
                      <span style='font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 2px;'>Status Penanganan:</span>
                      <span style='background: #e0f2fe; color: #0284c7; padding: 3px 8px; border-radius: 4px; font-size: 11.5px; font-weight: 800;'>" . htmlspecialchars($r['status'] ?? 'Diproses') . "</span>
                    </div>
                  </div>
                  <div>
                    <span style='font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 6px;'>Uraian Pengaduan / Aspirasi Warga:</span>
                    <p style='font-size: 14.5px; color: var(--text-body); line-height: 1.7; background: #f8fafc; padding: 16px; border-radius: var(--radius-sm); border-left: 3px solid var(--gov-gold); margin-bottom: 14px;'>" . htmlspecialchars($r['isi'] ?? '') . "</p>
                  </div>";

          if (!empty($r['tanggapan'])) {
            echo "<div style='background: #f0fdf4; border-left: 3px solid #16a34a; padding: 14px 18px; border-radius: var(--radius-sm);'>
                    <strong style='color: #166534; font-size: 13px;'>Tanggapan Resmi Dinas:</strong>
                    <p style='font-size: 13.5px; color: #15803d; margin: 4px 0 0 0;'>" . htmlspecialchars($r['tanggapan']) . "</p>
                  </div>";
          }

          echo "</div>";
        } else {
          echo '<div class="gov-alert gov-alert-warning">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                  <div>Data laporan dengan nomor tiket tersebut tidak ditemukan dalam pangkalan data dinas.</div>
                </div>';
        }
      } catch (Exception $e) {
        // VULN: Verbose Error / Information Disclosure
        echo "<div class='error-debug-box'><strong>Kesalahan Database (Query Exception):</strong>\n" . $e->getMessage() . "</div>";
      }
      ?>
    </div>
  <?php endif; ?>

</div>

<?php include 'footer.php'; ?>
