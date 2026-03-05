<?php
session_start();
if (!empty($_SESSION['user_id'])) { header('Location: /todo-app/index.php'); exit(); }
require_once '../config/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';
    if (!$email || !$pass) {
        $error = 'Please enter your email and password.';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT id, name, email, password, avatar_color FROM users WHERE email = ?");
        $stmt->bind_param('s', $email); $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_color'] = $user['avatar_color'];
            header('Location: /todo-app/index.php'); exit();
        } else { $error = 'Invalid email or password.'; }
        $conn->close();
    }
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Sign In - TodoFlow</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{font-family:'Inter',sans-serif}
body{background:#0d0e17;margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:16px}
.glass{background:rgba(18,19,30,0.92);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.08)}
.gt{background:linear-gradient(135deg,#818cf8,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.inp{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);color:#fff;width:100%;border-radius:14px;padding:12px 16px 12px 44px;font-size:14px;box-sizing:border-box;transition:all 0.2s}
.inp:focus{outline:none;border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,0.2)}
.inp::placeholder{color:#475569}
.btn{background:linear-gradient(135deg,#6366f1,#a855f7);width:100%;padding:14px;border-radius:14px;font-size:14px;font-weight:600;color:#fff;border:none;cursor:pointer;transition:all 0.2s}
.btn:hover{opacity:0.9;transform:translateY(-1px)}
.orb{position:fixed;border-radius:50%;filter:blur(80px);pointer-events:none}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.float-anim{animation:float 4s ease-in-out infinite}
.fade-up{animation:fadeUp 0.5s ease-out}
@keyframes shake{0%,100%{transform:translateX(0)}25%{transform:translateX(-6px)}75%{transform:translateX(6px)}}
.shake{animation:shake 0.3s ease}
</style>
</head>
<body>
<div class="orb" style="width:350px;height:350px;background:#6366f1;opacity:0.15;top:-80px;right:-80px"></div>
<div class="orb" style="width:280px;height:280px;background:#ec4899;opacity:0.12;bottom:-60px;left:-60px"></div>
<div style="width:100%;max-width:420px;position:relative" class="fade-up">
  <div style="text-align:center;margin-bottom:28px">
    <div class="float-anim" style="display:inline-flex;width:60px;height:60px;border-radius:15px;align-items:center;justify-content:center;background:linear-gradient(135deg,#6366f1,#a855f7);margin-bottom:14px">
      <i class="fas fa-check-double" style="color:#fff;font-size:22px"></i>
    </div>
    <h1 style="margin:0;font-size:28px;font-weight:800" class="gt">TodoFlow</h1>
    <p style="color:#64748b;font-size:13px;margin-top:4px">Sign in to access your tasks</p>
  </div>
  <div class="glass" style="border-radius:22px;padding:28px">
    <h2 style="font-size:18px;font-weight:700;color:#fff;margin:0 0 20px">Welcome back</h2>
    <?php if($error): ?>
    <div class="shake" style="display:flex;align-items:center;gap:10px;background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.3);color:#f87171;border-radius:12px;padding:11px 14px;margin-bottom:16px;font-size:13px">
      <i class="fas fa-circle-exclamation"></i><span><?=htmlspecialchars($error)?></span>
    </div>
    <?php endif; ?>
    <form method="POST">
      <div style="margin-bottom:14px">
        <label style="display:block;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:7px">Email</label>
        <div style="position:relative">
          <i class="fas fa-envelope" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#475569;font-size:13px"></i>
          <input type="email" name="email" required autofocus placeholder="you@example.com" value="<?=htmlspecialchars($_POST['email']??'')?>" class="inp" style="padding-left:40px">
        </div>
      </div>
      <div style="margin-bottom:16px">
        <label style="display:block;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:7px">Password</label>
        <div style="position:relative">
          <i class="fas fa-lock" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#475569;font-size:13px"></i>
          <input type="password" name="password" id="pwd" required placeholder="Your password" class="inp" style="padding:12px 44px 12px 40px">
          <button type="button" onclick="var f=document.getElementById('pwd'),i=document.getElementById('ei');var s=f.type==='password';f.type=s?'text':'password';i.className=s?'fas fa-eye-slash':'fas fa-eye'" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:#475569;cursor:pointer">
            <i id="ei" class="fas fa-eye" style="font-size:13px"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn"><i class="fas fa-right-to-bracket" style="margin-right:7px"></i>Sign In</button>
    </form>
    <div style="display:flex;align-items:center;gap:10px;margin:20px 0">
      <div style="flex:1;height:1px;background:rgba(255,255,255,0.07)"></div>
      <span style="font-size:12px;color:#334155">or</span>
      <div style="flex:1;height:1px;background:rgba(255,255,255,0.07)"></div>
    </div>
    <p style="text-align:center;font-size:13px;color:#475569;margin:0">Don't have an account? <a href="register.php" style="color:#818cf8;font-weight:600;text-decoration:none">Create one free</a></p>
  </div>
  <p style="text-align:center;font-size:11px;color:#1e293b;margin-top:18px"><i class="fas fa-shield-halved" style="margin-right:4px"></i>Your data is encrypted and private</p>
</div>
</body></html>
