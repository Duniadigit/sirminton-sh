<?php require_once 'config.php'; ?>
<?php
if(isLoggedIn()) redirect('index.php');

$error = '';
$success = '';
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'login';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if($action === 'login') {
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            if($user['role'] === 'admin') redirect('admin/index.php');
            else redirect('index.php');
        } else {
            $error = 'Email atau password salah!';
        }

    } elseif($action === 'register') {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if(empty($name) || empty($email) || empty($password)) {
            $error = 'Semua kolom wajib diisi!';
        } elseif($password !== $confirm) {
            $error = 'Password tidak cocok!';
        } elseif(strlen($password) < 6) {
            $error = 'Password minimal 6 karakter!';
        } else {
            // Cek email sudah ada
            $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();
            if($check->get_result()->num_rows > 0) {
                $error = 'Email sudah terdaftar!';
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, 'booker')");
                $stmt->bind_param("ssss", $name, $email, $hashed, $phone);
                if($stmt->execute()) {
                    $success = 'Registrasi berhasil! Silakan login.';
                    $mode = 'login';
                } else {
                    $error = 'Gagal mendaftar. Coba lagi.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - SIRMINTON-SH</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --yellow: #FFD600; --navy: #0A0E1A; --navy2: #111827;
    --navy3: #1C2333; --card: #161D2E; --text: #F0F4FF;
    --muted: #8892A4; --green: #00E676; --red: #FF5252;
    --border: rgba(255,214,0,0.15);
}
* { margin:0; padding:0; box-sizing:border-box; }
body {
    font-family: 'Outfit', sans-serif;
    background: var(--navy); color: var(--text);
    min-height: 100vh; display: flex; align-items: center;
    background-image: 
        radial-gradient(ellipse 60% 60% at 80% 20%, rgba(255,214,0,0.07) 0%, transparent 60%),
        radial-gradient(ellipse 40% 40% at 10% 80%, rgba(0,230,118,0.04) 0%, transparent 50%);
}
.login-container {
    width: 100%; max-width: 460px; margin: 0 auto;
    padding: 24px;
}
.back-link {
    display: inline-flex; align-items: center; gap: 6px;
    color: var(--muted); text-decoration: none; font-size: 0.85rem;
    margin-bottom: 24px; transition: color 0.2s;
}
.back-link:hover { color: var(--yellow); }
.login-brand {
    font-family: 'Bebas Neue', cursive;
    font-size: 2.2rem; color: var(--yellow); letter-spacing: 2px;
    text-align: center; margin-bottom: 6px;
}
.login-brand span { color: var(--text); }
.login-sub { text-align: center; color: var(--muted); font-size: 0.9rem; margin-bottom: 32px; }
.login-card {
    background: var(--card); border-radius: 20px;
    border: 1px solid var(--border); padding: 32px;
}
/* Tabs */
.auth-tabs { display: flex; gap: 4px; background: var(--navy3); border-radius: 10px; padding: 4px; margin-bottom: 28px; }
.auth-tab {
    flex: 1; padding: 10px; border: none; border-radius: 8px;
    background: transparent; color: var(--muted);
    font-family: 'Outfit', sans-serif; font-size: 0.9rem; font-weight: 600;
    cursor: pointer; transition: all 0.2s;
}
.auth-tab.active { background: var(--yellow); color: var(--navy); }

.form-group { margin-bottom: 18px; }
label { display: block; font-size: 0.82rem; font-weight: 600; color: var(--muted); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
input[type="text"], input[type="email"], input[type="password"], input[type="tel"] {
    width: 100%; padding: 12px 16px;
    background: var(--navy3); border: 1px solid var(--border);
    border-radius: 10px; color: var(--text);
    font-family: 'Outfit', sans-serif; font-size: 0.95rem;
    transition: border-color 0.2s; outline: none;
}
input:focus { border-color: var(--yellow); }
input::placeholder { color: var(--muted); }
.btn-submit {
    width: 100%; padding: 14px;
    background: var(--yellow); color: var(--navy);
    border: none; border-radius: 10px;
    font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 700;
    cursor: pointer; transition: all 0.2s; margin-top: 8px;
}
.btn-submit:hover { background: #ffe033; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(255,214,0,0.3); }
.alert {
    padding: 12px 16px; border-radius: 10px;
    margin-bottom: 20px; font-size: 0.88rem; font-weight: 500;
}
.alert-error { background: rgba(255,82,82,0.1); border: 1px solid rgba(255,82,82,0.3); color: #ff8a80; }
.alert-success { background: rgba(0,230,118,0.1); border: 1px solid rgba(0,230,118,0.3); color: var(--green); }
.admin-hint {
    margin-top: 20px; padding: 14px;
    background: rgba(255,214,0,0.05);
    border: 1px dashed rgba(255,214,0,0.2);
    border-radius: 10px; font-size: 0.8rem; color: var(--muted);
    text-align: center;
}
.admin-hint strong { color: var(--yellow); }

/* Panel visibility */
#registerPanel { display: none; }
</style>
</head>
<body>
<div class="login-container">
    <a href="index.php" class="back-link">← Kembali ke Beranda</a>
    
    <div class="login-brand">SIRMINTON<span>-SH</span></div>
    <p class="login-sub">Masuk atau daftar untuk melakukan booking</p>

    <div class="login-card">
        <div class="auth-tabs">
            <button class="auth-tab <?= $mode === 'login' ? 'active' : '' ?>" onclick="switchTab('login')" id="tabLogin">Masuk</button>
            <button class="auth-tab <?= $mode === 'register' ? 'active' : '' ?>" onclick="switchTab('register')" id="tabRegister">Daftar</button>
        </div>

        <?php if($error): ?><div class="alert alert-error">⚠ <?= $error ?></div><?php endif; ?>
        <?php if($success): ?><div class="alert alert-success">✓ <?= $success ?></div><?php endif; ?>

        <!-- LOGIN PANEL -->
        <div id="loginPanel" <?= $mode === 'register' ? 'style="display:none"' : '' ?>>
            <form method="POST">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="contoh@email.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-submit">Masuk →</button>
            </form>
            <div class="admin-hint">
                🔐 Admin login: <strong>admin@sirminton.com</strong> / <strong>password</strong>
            </div>
        </div>

        <!-- REGISTER PANEL -->
        <div id="registerPanel" <?= $mode === 'register' ? 'style="display:block"' : '' ?>>
            <form method="POST">
                <input type="hidden" name="action" value="register">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Nama lengkap Anda" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="contoh@email.com" required>
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="tel" name="phone" placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" placeholder="Ulangi password" required>
                </div>
                <button type="submit" class="btn-submit">Daftar Sekarang →</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'bottom_nav.php'; ?>

<script>
function switchTab(tab) {
    if(tab === 'login') {
        document.getElementById('loginPanel').style.display = 'block';
        document.getElementById('registerPanel').style.display = 'none';
        document.getElementById('tabLogin').classList.add('active');
        document.getElementById('tabRegister').classList.remove('active');
    } else {
        document.getElementById('loginPanel').style.display = 'none';
        document.getElementById('registerPanel').style.display = 'block';
        document.getElementById('tabLogin').classList.remove('active');
        document.getElementById('tabRegister').classList.add('active');
    }
}
</script>
</body>
</html>
