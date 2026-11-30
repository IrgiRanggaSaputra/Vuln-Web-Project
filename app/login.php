<?php
require_once 'db.php';

$errorMsg = '';
$debugError = '';
$ref = $_GET['ref'] ?? '';
$authRequiredMsg = ($_GET['msg'] ?? '') === 'auth_required';

if ($_POST) {
  $u = $_POST['u'] ?? '';
  $p = $_POST['p'] ?? '';

  try {
    // VULN: SQL Injection Authentication Bypass (Input $u dan $p digabungkan langsung tanpa sanitasi/prepared statement)
    $sql = "SELECT * FROM users WHERE username='$u' AND password='$p'";
    $r = $db->query($sql)->fetch();

    if ($r) {
      $_SESSION['u'] = $r['username'];
      $_SESSION['id'] = $r['id'];
      // VULN: Broken Access Control & Obfuscation (Peran dienkripsi Base64 dan disimpan di cookie sisi klien)
      setcookie('role', base64_encode($r['role']));
      
      if (!empty($ref) && !preg_match('/[^\w\.\-\?=&]/', $ref)) {
        header("Location: $ref");
      } elseif ($r['role'] === 'admin') {
        header('Location: admin.php');
      } else {
        header('Location: profil.php');
      }
      exit;
    } else {
      $errorMsg = "Kombinasi nama pengguna (NIP/NIK) atau kata sandi tidak sesuai dengan pangkalan data.";
    }
  } catch (Exception $e) {
    // VULN: Verbose Error / Information Disclosure
    $debugError = $e->getMessage();
  }
}

include 'header.php';
?>

<div class="gov-breadcrumb">
  <a href="index.php">Beranda</a> &rsaquo;
  <span>Otentikasi Pengguna & Portal Masuk</span>
</div>

<div style="max-width: 490px; margin: 36px auto;">
  <div class="page-card" style="box-shadow: var(--shadow-lg); border-top: 4px solid var(--gov-gold); padding: 36px 32px;">
    
    <div style="text-align: center; margin-bottom: 26px;">
      <div style="width: 64px; height: 64px; background: var(--gov-blue-subtle); color: var(--gov-navy); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px; box-shadow: var(--shadow-sm);">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </div>
      <span style="font-size: 11px; font-weight: 800; color: var(--gov-gold); text-transform: uppercase; letter-spacing: 1.5px; display: block; margin-bottom: 4px;">
        PORTAL LAYANAN TERPADU SATU PINTU (PTSP)
      </span>
      <h2 style="font-size: 21px; font-weight: 800; color: var(--gov-navy-deep); margin-bottom: 4px;">
        Masuk Akun Pengguna
      </h2>
      <p style="font-size: 13px; color: var(--text-muted);">
        Akses Layanan Administrasi Aparatur Sipil & Warga Kota Nusantara
      </p>
    </div>

    <?php if ($authRequiredMsg): ?>
      <div class="gov-alert gov-alert-warning" style="margin-bottom: 20px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div><strong>Otentikasi Diperlukan:</strong> Silakan masuk ke akun Anda terlebih dahulu untuk mengakses layanan tersebut.</div>
      </div>
    <?php endif; ?>

    <?php if ($errorMsg !== ''): ?>
      <div class="gov-alert gov-alert-danger" style="margin-bottom: 20px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div><?= htmlspecialchars($errorMsg) ?></div>
      </div>
    <?php endif; ?>

    <?php if ($debugError !== ''): ?>
      <div class="error-debug-box" style="margin-bottom: 20px;">
        <strong>Kesalahan Database (Query Exception):</strong><br>
        <?= $debugError ?>
      </div>
    <?php endif; ?>

    <form method="post" action="login.php">
      <div class="gov-form-group">
        <label class="gov-label" style="display: flex; justify-content: space-between; align-items: center;">
          <span>Nama Pengguna / NIP / NIK:</span>
          <span style="font-size: 11.5px; color: var(--text-muted); font-weight: normal;">Wajib diisi</span>
        </label>
        <input type="text" name="u" class="gov-input" placeholder="Masukkan username atau NIP akun Anda..." required autofocus style="padding: 12px 14px;">
      </div>

      <div class="gov-form-group" style="margin-bottom: 24px;">
        <label class="gov-label" style="display: flex; justify-content: space-between; align-items: center;">
          <span>Kata Sandi (Password):</span>
          <span style="font-size: 11.5px; color: var(--text-muted); font-weight: normal;">Sensitif huruf besar/kecil</span>
        </label>
        <input type="password" name="p" class="gov-input" placeholder="Masukkan kata sandi..." required style="padding: 12px 14px;">
      </div>

      <button type="submit" class="gov-btn-primary" style="width: 100%; justify-content: center; padding: 13px; font-size: 14.5px; font-weight: 700; border-radius: var(--radius-sm);">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
        Masuk ke Portal DILAPOK
      </button>
    </form>

    <div style="margin-top: 26px; padding: 16px 18px; border: 1px solid var(--border-card); background: #f8fafc; border-radius: var(--radius-sm); font-size: 12.5px;">
      <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 8px; color: var(--gov-navy-deep); font-weight: 700;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <span>Akun Pengujian Laboratorium:</span>
      </div>
      <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
        <tr style="border-bottom: 1px solid #e2e8f0;">
          <td style="padding: 4px 0; color: var(--text-muted);">Administrator:</td>
          <td style="padding: 4px 0; text-align: right;"><code>admin</code> / <code>admin123</code></td>
        </tr>
        <tr style="border-bottom: 1px solid #e2e8f0;">
          <td style="padding: 4px 0; color: var(--text-muted);">Warga 1 (Budi):</td>
          <td style="padding: 4px 0; text-align: right;"><code>budi</code> / <code>budi123</code></td>
        </tr>
        <tr>
          <td style="padding: 4px 0; color: var(--text-muted);">Warga 2 (Sari):</td>
          <td style="padding: 4px 0; text-align: right;"><code>sari</code> / <code>sari123</code></td>
        </tr>
      </table>
    </div>

  </div>
</div>

<?php include 'footer.php'; ?>
