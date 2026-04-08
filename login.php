<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'simproyek');
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = MD5($_POST['password']);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login – SIMPROYEK</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      display: flex;
      background: #fff;
    }

    /* LEFT */
    .left-panel {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 60px 40px;
      background: #fff;
      position: relative;
    }
    .brand {
      position: absolute;
      top: 36px; left: 44px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .brand-icon {
      width: 38px; height: 38px;
      background: #1A73E8;
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 20px;
    }
    .brand-name { font-weight: 700; font-size: 18px; color: #1a1a2e; }
    .brand-sub  { font-size: 11px; color: #999; }

    .illustration-wrapper {
      display: flex; flex-direction: column;
      align-items: center; gap: 28px;
    }
    .illustration { width: 340px; max-width: 100%; }
    .left-text { text-align: center; }
    .left-text h2 { font-size: 22px; font-weight: 700; color: #1a1a2e; margin-bottom: 8px; }
    .left-text p  { font-size: 13.5px; color: #888; line-height: 1.6; max-width: 300px; margin: 0 auto; }

    /* RIGHT */
    .right-panel {
      width: 52%;
      background: #1A73E8;
      display: flex; align-items: center; justify-content: center;
      padding: 40px 32px;
      position: relative;
      overflow: hidden;
    }
    .right-panel::before {
      content: '';
      position: absolute;
      width: 420px; height: 420px;
      border-radius: 50%;
      border: 45px solid rgba(255,255,255,0.07);
      bottom: -170px; right: -110px;
    }
    .right-panel::after {
      content: '';
      position: absolute;
      width: 290px; height: 290px;
      border-radius: 50%;
      border: 32px solid rgba(255,255,255,0.05);
      bottom: -90px; right: 70px;
    }

    /* CARD */
    .card {
      background: #fff;
      border-radius: 20px;
      padding: 44px 40px;
      width: 100%; max-width: 440px;
      box-shadow: 0 24px 64px rgba(0,0,0,0.15);
      position: relative; z-index: 1;
    }
    .card h1 { font-size: 30px; font-weight: 800; color: #1a1a2e; margin-bottom: 6px; }
    .card .subtitle { font-size: 14px; color: #888; margin-bottom: 32px; }

    .error-box {
      background: #FEE2E2; border: 1px solid #FECACA; color: #DC2626;
      border-radius: 10px; padding: 12px 16px;
      font-size: 13px; margin-bottom: 20px;
      display: flex; align-items: center; gap: 8px;
    }

    .input-group { position: relative; margin-bottom: 18px; }
    .input-group .icon {
      position: absolute; left: 18px; top: 50%;
      transform: translateY(-50%);
      color: #bbb; font-size: 17px; pointer-events: none;
    }
    .input-group input {
      width: 100%;
      padding: 16px 18px 16px 50px;
      border: 1.5px solid #E8EBF0;
      border-radius: 12px;
      font-size: 14px; font-family: 'Inter', sans-serif;
      color: #1a1a2e; background: #F8FAFC;
      outline: none;
      transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .input-group input::placeholder { color: #bbb; }
    .input-group input:focus {
      border-color: #1A73E8; background: #fff;
      box-shadow: 0 0 0 4px rgba(26,115,232,0.1);
    }

    .btn-login {
      width: 100%; padding: 16px;
      background: #1A73E8; color: #fff;
      border: none; border-radius: 12px;
      font-size: 15px; font-weight: 600;
      font-family: 'Inter', sans-serif;
      cursor: pointer; margin-top: 8px;
      transition: background .2s, box-shadow .2s, transform .1s;
      letter-spacing: 0.3px;
    }
    .btn-login:hover {
      background: #1558c0;
      box-shadow: 0 8px 24px rgba(26,115,232,0.35);
    }
    .btn-login:active { transform: scale(0.98); }

    .forgot { text-align: center; margin-top: 20px; }
    .forgot a { font-size: 13px; color: #888; text-decoration: none; transition: color .2s; }
    .forgot a:hover { color: #1A73E8; }

    .demo-info {
      margin-top: 28px; padding: 14px 16px;
      background: #F0F7FF; border-radius: 10px;
      border-left: 3px solid #1A73E8;
    }
    .demo-info p { font-size: 12px; color: #555; line-height: 1.9; }
    .demo-info strong { color: #1A73E8; }

    @media (max-width: 768px) {
      .left-panel { display: none; }
      .right-panel { width: 100%; }
      .card { padding: 36px 24px; }
    }
  </style>
</head>
<body>

  <!-- LEFT PANEL -->
  <div class="left-panel">
    <div class="brand">
      <div class="brand-icon">⚙️</div>
      <div>
        <div class="brand-name">SIMPROYEK</div>
        <div class="brand-sub">PT. Ken Mandiri Teknik</div>
      </div>
    </div>

    <div class="illustration-wrapper">
      <!-- SVG Illustration -->
      <svg class="illustration" viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <filter id="sh"><feDropShadow dx="0" dy="4" stdDeviation="6" flood-color="#1A73E8" flood-opacity="0.12"/></filter>
        </defs>
        <!-- Desk -->
        <rect x="55" y="200" width="290" height="12" rx="5" fill="#E3EEFF"/>
        <rect x="75" y="212" width="10" height="42" rx="3" fill="#C5D8FF"/>
        <rect x="315" y="212" width="10" height="42" rx="3" fill="#C5D8FF"/>
        <!-- Monitor stand -->
        <rect x="188" y="174" width="12" height="27" rx="3" fill="#C5D8FF"/>
        <rect x="172" y="198" width="44" height="5" rx="2" fill="#B3CCFF"/>
        <!-- Monitor -->
        <rect x="118" y="78" width="152" height="100" rx="12" fill="#1A73E8"/>
        <rect x="126" y="86" width="136" height="84" rx="7" fill="#EEF4FF"/>
        <!-- Chart bars -->
        <rect x="140" y="140" width="15" height="22" rx="3" fill="#1A73E8" opacity="0.3"/>
        <rect x="161" y="126" width="15" height="36" rx="3" fill="#1A73E8" opacity="0.5"/>
        <rect x="182" y="114" width="15" height="48" rx="3" fill="#1A73E8" opacity="0.75"/>
        <rect x="203" y="104" width="15" height="58" rx="3" fill="#1A73E8"/>
        <rect x="224" y="128" width="15" height="34" rx="3" fill="#1A73E8" opacity="0.45"/>
        <!-- Line chart -->
        <polyline points="147,148 169,133 190,120 211,109 232,136" fill="none" stroke="#FF6B6B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        <!-- Keyboard -->
        <rect x="128" y="208" width="124" height="14" rx="4" fill="#D6E4FF"/>
        <rect x="134" y="212" width="8" height="4" rx="1" fill="#B3C8F0"/>
        <rect x="146" y="212" width="8" height="4" rx="1" fill="#B3C8F0"/>
        <rect x="158" y="212" width="8" height="4" rx="1" fill="#B3C8F0"/>
        <rect x="170" y="212" width="8" height="4" rx="1" fill="#B3C8F0"/>
        <rect x="182" y="212" width="8" height="4" rx="1" fill="#B3C8F0"/>
        <rect x="194" y="212" width="8" height="4" rx="1" fill="#B3C8F0"/>
        <rect x="206" y="212" width="8" height="4" rx="1" fill="#B3C8F0"/>
        <rect x="218" y="212" width="26" height="4" rx="1" fill="#B3C8F0"/>
        <!-- Mouse -->
        <rect x="264" y="207" width="20" height="15" rx="5" fill="#D6E4FF"/>
        <line x1="274" y1="207" x2="274" y2="222" stroke="#B3C8F0" stroke-width="1"/>
        <!-- Person -->
        <ellipse cx="86" cy="183" rx="21" ry="26" fill="#FFD6A5"/>
        <rect x="67" y="194" width="40" height="20" rx="7" fill="#1A73E8"/>
        <ellipse cx="86" cy="157" rx="17" ry="19" fill="#FDBF7B"/>
        <ellipse cx="86" cy="141" rx="17" ry="10" fill="#3D2B1F"/>
        <path d="M106,198 Q128,208 144,213" stroke="#FFD6A5" stroke-width="8" stroke-linecap="round" fill="none"/>
        <!-- Plant -->
        <rect x="332" y="184" width="18" height="18" rx="4" fill="#C5D8FF"/>
        <ellipse cx="341" cy="177" rx="10" ry="13" fill="#4CAF50" opacity="0.85"/>
        <ellipse cx="332" cy="181" rx="8" ry="10" fill="#66BB6A" opacity="0.7"/>
        <ellipse cx="351" cy="181" rx="8" ry="10" fill="#66BB6A" opacity="0.7"/>
        <!-- Floating card 1 -->
        <rect x="308" y="83" width="74" height="48" rx="9" fill="#fff" filter="url(#sh)"/>
        <rect x="317" y="93" width="28" height="4" rx="2" fill="#E3EEFF"/>
        <rect x="317" y="101" width="18" height="4" rx="2" fill="#1A73E8" opacity="0.4"/>
        <rect x="317" y="113" width="57" height="10" rx="3" fill="#1A73E8" opacity="0.12"/>
        <rect x="356" y="113" width="9" height="10" rx="3" fill="#1A73E8"/>
        <!-- Floating card 2 -->
        <rect x="26" y="98" width="66" height="38" rx="9" fill="#fff" filter="url(#sh)"/>
        <circle cx="41" cy="117" r="8" fill="#1A73E8" opacity="0.12"/>
        <circle cx="41" cy="117" r="4" fill="#1A73E8"/>
        <rect x="53" y="112" width="30" height="4" rx="2" fill="#E3EEFF"/>
        <rect x="53" y="120" width="20" height="3" rx="1" fill="#C5D8FF"/>
      </svg>

      <div class="left-text">
        <h2>Kelola Proyek Lebih Mudah</h2>
        <p>Sistem informasi terpadu untuk monitoring proyek Mechanical &amp; Electrical secara real-time.</p>
      </div>
    </div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="right-panel">
    <div class="card">
      <h1>Hello!</h1>
      <p class="subtitle">Sign In to Get Started</p>

      <?php if ($error): ?>
      <div class="error-box">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" autocomplete="off">
        <div class="input-group">
          <span class="icon">✉️</span>
          <input type="text" name="username" placeholder="Username"
                 value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" required/>
        </div>
        <div class="input-group">
          <span class="icon">🔒</span>
          <input type="password" name="password" placeholder="Password" required/>
        </div>
        <button type="submit" class="btn-login">Login</button>
      </form>

      <div class="forgot"><a href="#">Forgot Password?</a></div>

      <div class="demo-info">
    
      </div>
    </div>
  </div>

</body>
</html>