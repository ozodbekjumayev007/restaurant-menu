<?php
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: ../");
    exit;
}

include '../db.php';
$db = new DB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['name'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Ism kiritilmagan!'
        ]);
        exit;
    }

    if (empty($data['email'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Email kiritilmagan!'
        ]);
        exit;
    }

    if (empty($data['password'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Parol kiritilmagan!'
        ]);
        exit;
    }

    $name = $data['name'];
    $email = $data['email'];
    $password = $data['password'];

    $existingUser = $db->select('users', '*', [
        'email' => $email
    ]);

    if (!empty($existingUser)) {
        echo json_encode([
            'success' => false,
            'message' => 'Bunday foydalanuvchi mavjud!'
        ]);
        exit;
    }

    $userId = $db->insert('users', [
        'name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    if ($userId) {
        $_SESSION['loggedin'] = true;
        $_SESSION['user']['id'] = $userId;
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;

        echo json_encode([
            'success' => true,
            'message' => "Ro'yxatdan o'tish muvaffaqiyatli bajarildi"
        ]);
        exit;
    }

    echo json_encode([
        'success' => false,
        'message' => "Ro'yxatdan o'tishda xatolik yuz berdi!"
    ]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ro'yxatdan o'tish</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Inter:wght@400;500;600&display=swap');

:root{
  --bg:#0B0B1D;
  --card:rgba(18,17,32,0.55);
  --card-border:rgba(255,255,255,0.14);
  --text:#F3F1FA;
  --text-soft:rgba(243,241,250,0.6);
  --text-faint:rgba(243,241,250,0.35);
  --field:rgba(255,255,255,0.06);
  --field-border:rgba(255,255,255,0.14);
  --accent-a:#E23FD1;
  --accent-b:#4E7DFF;
}

*{margin:0;padding:0;box-sizing:border-box;}

body{
  font-family:'Inter',sans-serif;
  color:var(--text);
  min-height:100vh;
  background:var(--bg);
  position:relative;
  overflow-x:hidden;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:40px 20px;
}

.blob{position:fixed;border-radius:50%;z-index:0;}
.blob-1{
  width:640px;height:640px;top:-220px;left:-220px;
  background:radial-gradient(circle at 35% 30%, #FF8FB8, #C93FE8 45%, #4E7DFF 78%, transparent 82%);
  opacity:0.85;filter:blur(30px);
}
.blob-2{
  width:520px;height:520px;bottom:-200px;right:-160px;
  background:radial-gradient(circle at 55% 55%, #FFFFFF, #F04FD8 30%, #B92FE0 55%, transparent 75%);
  opacity:0.8;filter:blur(20px);
}
.blob-3{
  width:220px;height:220px;top:38%;right:6%;
  background:radial-gradient(circle at 40% 35%, #7C8CFF, #3A46C9 60%, transparent 80%);
  opacity:0.75;filter:blur(10px);
}
.chip{
  position:fixed;z-index:0;border-radius:20px;
  background:rgba(255,255,255,0.06);
  border:1px solid rgba(255,255,255,0.14);
  backdrop-filter:blur(6px);
}
.chip-1{width:96px;height:96px;top:8%;left:10%;transform:rotate(-6deg);}
.chip-2{width:80px;height:80px;bottom:10%;left:6%;transform:rotate(4deg);}

.wrap{
  position:relative;
  z-index:2;
  width:100%;
  max-width:400px;
}

.head{text-align:center;margin-bottom:26px;}
.head .mark{
  width:56px;height:56px;border-radius:18px;
  margin:0 auto 18px;
  display:flex;align-items:center;justify-content:center;
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  box-shadow:0 10px 30px -8px rgba(226,63,209,0.55);
}
.head .mark i{color:#fff;font-size:20px;}
.head h1{
  font-family:'Sora',sans-serif;
  font-weight:700;
  font-size:26px;
  letter-spacing:-0.01em;
}
.head p{color:var(--text-soft);font-size:14px;margin-top:6px;}

.card{
  background:var(--card);
  backdrop-filter:blur(22px) saturate(140%);
  -webkit-backdrop-filter:blur(22px) saturate(140%);
  border:1px solid var(--card-border);
  border-radius:28px;
  padding:30px 26px 26px;
  box-shadow:0 30px 60px -24px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.08);
}

.field{margin-bottom:16px;}
.field label{
  display:flex;align-items:center;gap:6px;
  font-size:12px;font-weight:600;color:var(--text-soft);
  margin-bottom:8px;text-transform:uppercase;letter-spacing:0.04em;
}
.field label i{
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  -webkit-background-clip:text;background-clip:text;color:transparent;
  font-size:13px;
}

.input-row{position:relative;}
input[type="text"], input[type="email"], input[type="password"]{
  width:100%;padding:13px 16px;border-radius:16px;
  border:1px solid var(--field-border);background:var(--field);
  font-family:'Inter',sans-serif;font-size:14.5px;color:var(--text);
  outline:none;
  transition:border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}
input::placeholder{color:var(--text-faint);}
input:focus{
  border-color:rgba(226,63,209,0.55);
  background:rgba(255,255,255,0.09);
  box-shadow:0 0 0 4px rgba(226,63,209,0.14);
}

.toggle-eye{
  position:absolute;right:14px;top:50%;transform:translateY(-50%);
  background:none;border:none;color:var(--text-faint);
  cursor:pointer;font-size:15px;padding:4px;
}
.toggle-eye:hover{color:var(--text);}

.submit-btn{
  width:100%;margin-top:6px;padding:14px;border:none;border-radius:18px;
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  color:#fff;font-family:'Inter',sans-serif;font-weight:600;font-size:15px;
  display:flex;align-items:center;justify-content:center;gap:8px;
  cursor:pointer;
  box-shadow:0 16px 30px -10px rgba(226,63,209,0.5);
  transition:transform 0.15s ease, box-shadow 0.15s ease;
}
.submit-btn:hover{transform:translateY(-1px);box-shadow:0 20px 34px -10px rgba(226,63,209,0.58);}
.submit-btn:active{transform:scale(0.98);}
.submit-btn:disabled{opacity:0.7;cursor:default;transform:none;}

.divider{
  display:flex;align-items:center;gap:12px;margin:22px 0 18px;
  color:var(--text-faint);font-size:12.5px;
}
.divider::before, .divider::after{content:'';flex:1;height:1px;background:rgba(255,255,255,0.12);}

.alt-row{text-align:center;font-size:13.5px;color:var(--text-soft);}
.alt-row a{
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  -webkit-background-clip:text;background-clip:text;color:transparent;
  font-weight:600;text-decoration:none;
}
.alt-row a:hover{text-decoration:underline;}

.back-row{text-align:center;margin-top:14px;}
.back-row a{
  font-size:13px;color:var(--text-faint);text-decoration:none;
  display:inline-flex;align-items:center;gap:6px;
}
.back-row a:hover{color:var(--text-soft);}

.footer-note{text-align:center;font-size:12px;color:var(--text-faint);margin-top:24px;}

.alert{
  position:fixed;top:20px;right:20px;z-index:50;
  max-width:340px;width:calc(100% - 40px);
  display:flex;align-items:center;gap:10px;padding:14px 16px;border-radius:16px;
  background:rgba(20,18,35,0.85);
  backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
  border:1px solid var(--card-border);
  box-shadow:0 16px 32px -14px rgba(0,0,0,0.5);
  transform:translateX(120%);transition:transform 0.3s ease;
}
.alert.show{transform:translateX(0);}
.alert.hidden{display:none;}
.alert-icon{font-size:18px;flex-shrink:0;}
.alert-msg{font-size:13.5px;font-weight:500;flex:1;color:var(--text);}
.alert-close{background:none;border:none;color:var(--text-faint);cursor:pointer;font-size:14px;}
.alert.success .alert-icon{color:#5FE0A6;}
.alert.error .alert-icon{color:#FF6B7A;}

@media (max-width:420px){
  .card{padding:26px 20px 22px;border-radius:24px;}
  .head h1{font-size:23px;}
  .chip-1,.chip-2{display:none;}
}
</style>
</head>

<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>
<div class="chip chip-1"></div>
<div class="chip chip-2"></div>

<div class="wrap">

  <div class="head">
    <div class="mark"><i class="fas fa-user-plus"></i></div>
    <h1>Ro'yxatdan o'tish</h1>
    <p>Yangi hisob yaratish uchun ma'lumotlarni kiriting</p>
  </div>

  <div class="card">
    <form id="registerForm">

      <div class="field">
        <label for="name"><i class="fas fa-user"></i>Ism</label>
        <input type="text" id="name" required placeholder="Ismingizni kiriting">
      </div>

      <div class="field">
        <label for="email"><i class="fas fa-envelope"></i>Email</label>
        <input type="email" id="email" required placeholder="Gmailingizni kiriting">
      </div>

      <div class="field">
        <label for="password"><i class="fas fa-lock"></i>Parol</label>
        <div class="input-row">
          <input type="password" id="password" required placeholder="••••••••">
          <button type="button" class="toggle-eye" onclick="togglePassword()">
            <i id="toggleIcon" class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" id="submitBtn" class="submit-btn">
        <i class="fas fa-user-plus"></i>
        Ro'yxatdan o'tish
      </button>

    </form>

    <div class="divider">yoki</div>

    <div class="alt-row">
      Hisobingiz bormi?
      <a href="../login/">Kirish</a>
    </div>

    <div class="back-row">
      <a href="../restaurant/"><i class="fas fa-arrow-left"></i>Menyuga qaytish</a>
    </div>
  </div>

  <p class="footer-note">&copy; <?= date('Y') ?> Restoran</p>

</div>

<div id="customAlert" class="alert hidden">
  <i id="alertIcon" class="fas fa-check-circle alert-icon"></i>
  <p id="alertMessage" class="alert-msg"></p>
  <button class="alert-close" onclick="document.getElementById('customAlert').classList.remove('show')"><i class="fas fa-times"></i></button>
</div>

<script>
const registerForm = document.getElementById('registerForm');
const submitBtn = document.getElementById('submitBtn');
const customAlert = document.getElementById('customAlert');
const alertIcon = document.getElementById('alertIcon');
const alertMessage = document.getElementById('alertMessage');

function showAlert(message, type){
  customAlert.classList.remove('hidden');
  customAlert.classList.remove('success','error');
  customAlert.classList.add(type);
  alertIcon.className = (type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle') + ' alert-icon';
  alertMessage.textContent = message;
  requestAnimationFrame(() => customAlert.classList.add('show'));

  setTimeout(() => {
    customAlert.classList.remove('show');
    setTimeout(() => customAlert.classList.add('hidden'), 300);
  }, 4000);
}

function togglePassword(){
  const passInput = document.getElementById('password');
  const icon = document.getElementById('toggleIcon');
  if(passInput.type === 'password'){
    passInput.type = 'text';
    icon.classList.replace('fa-eye','fa-eye-slash');
  } else {
    passInput.type = 'password';
    icon.classList.replace('fa-eye-slash','fa-eye');
  }
}

registerForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  const name = document.getElementById('name').value;
  const email = document.getElementById('email').value;
  const password = document.getElementById('password').value;

  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Kutilmoqda...';
  submitBtn.disabled = true;

  try{
    const response = await fetch('', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name, email, password })
    });
    const result = await response.json();

    if(result.success){
      showAlert('Ro\'yxatdan o\'tish muvaffaqiyatli! Yo\'naltirilmoqda...', 'success');
      setTimeout(() => window.location.href = '../', 1500);
    } else {
      showAlert(result.message, 'error');
    }
  } catch(err){
    showAlert('Server bilan bog\'lanishda xatolik!', 'error');
  } finally {
    submitBtn.innerHTML = '<i class="fas fa-user-plus"></i> Ro\'yxatdan o\'tish';
    submitBtn.disabled = false;
  }
});
</script>

</body>
</html>