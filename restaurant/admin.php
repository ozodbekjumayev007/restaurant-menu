<?php
session_start();
include '../db.php';
$db = new DB();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ../login/');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_meal'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = intval($_POST['price'] ?? 0);
    $number = intval($_POST['number'] ?? 0);
    
    if (empty($name) || empty($price)) {
        $error = 'Nomi va narxi to\'ldirilishi shart!';
    } else {
        $result = $db->insert('meals', [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'number' => $number
        ]);
        
        if ($result) {
            $message = 'Taom muvaffaqiyatli qo\'shildi!';
        } else {
            $error = 'Xatolik yuz berdi!';
        }
    }
}

if (isset($_GET['delete'])) {
    $db->delete('meals', ['id' => intval($_GET['delete'])]);
    header('Location: admin.php');
    exit;
}

if (isset($_POST['update_number'])) {
    $db->update(
        'meals', 
        ['number' => intval($_POST['new_number'])], 
        ['id' => intval($_POST['meal_id'])]
    );
    header('Location: admin.php');
    exit;
}

$meals = $db->select('meals', '*');
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap');

:root{
  --card:rgba(18,17,32,0.6);
  --card-soft:rgba(255,255,255,0.05);
  --card-border:rgba(255,255,255,0.14);
  --text:#F3F1FA;
  --text-soft:rgba(243,241,250,0.62);
  --text-faint:rgba(243,241,250,0.35);
  --field:rgba(255,255,255,0.06);
  --field-border:rgba(255,255,255,0.14);
  --accent-a:#E23FD1;
  --accent-b:#4E7DFF;
  --green:#4ADE80;
  --red:#F87171;
  --blue:#60A5FA;
}

*{margin:0;padding:0;box-sizing:border-box;}

body{
  font-family:'Inter',sans-serif;
  color:var(--text);
  min-height:100vh;
  background:
    linear-gradient(180deg, rgba(9,8,20,0.90), rgba(9,8,20,0.97)),
    url('https://images.unsplash.com/photo-1671048116810-6f885b2b35a5?auto=format&fit=crop&w=1800&q=80') center/cover fixed no-repeat;
  position:relative;
}

.wrap{max-width:1280px;margin:0 auto;padding:0 24px;}

/* Navbar */
.navbar{
  background:rgba(15,14,28,0.55);
  backdrop-filter:blur(20px);
  border-bottom:1px solid var(--card-border);
}
.navbar-inner{
  max-width:1280px;margin:0 auto;padding:0 24px;
  height:72px;display:flex;align-items:center;justify-content:space-between;
}
.back-link{
  color:var(--text-soft);text-decoration:none;font-size:14px;
  display:flex;align-items:center;gap:8px;transition:color 0.2s ease;
}
.back-link:hover{color:var(--text);}
.back-link i{transition:transform 0.2s ease;}
.back-link:hover i{transform:translateX(-3px);}

.user-block{display:flex;align-items:center;gap:14px;}
.user-info{display:flex;align-items:center;gap:10px;font-size:14px;color:var(--text-soft);}
.user-avatar{
  width:32px;height:32px;border-radius:999px;
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  display:flex;align-items:center;justify-content:center;
}
.user-avatar i{color:#fff;font-size:13px;}
.tag-admin{
  font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.04em;
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  -webkit-background-clip:text;background-clip:text;color:transparent;
}
.btn-logout{
  background:rgba(248,113,113,0.14);
  border:1px solid rgba(248,113,113,0.25);
  color:var(--red);
  padding:10px 18px;border-radius:12px;
  font-size:13.5px;font-weight:500;text-decoration:none;
  display:inline-flex;align-items:center;gap:8px;
  transition:background 0.2s ease;
}
.btn-logout:hover{background:rgba(248,113,113,0.22);}

/* Header */
.page-header{margin:36px 0 24px;display:flex;align-items:center;gap:16px;}
.page-icon{
  width:52px;height:52px;border-radius:18px;
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  display:flex;align-items:center;justify-content:center;
  box-shadow:0 10px 24px -8px rgba(226,63,209,0.5);
}
.page-icon i{color:#fff;font-size:20px;}
.page-header h1{font-family:'Sora',sans-serif;font-weight:800;font-size:28px;}
.page-header p{color:var(--text-faint);font-size:13.5px;margin-top:4px;}

/* Alerts */
.alert-box{
  margin-bottom:20px;padding:16px;border-radius:18px;
  background:var(--card-soft);backdrop-filter:blur(16px);
  display:flex;align-items:center;gap:12px;
}
.alert-box.ok{border:1px solid rgba(74,222,128,0.25);}
.alert-box.err{border:1px solid rgba(248,113,113,0.25);}
.alert-box .dot{
  width:38px;height:38px;border-radius:999px;flex-shrink:0;
  display:flex;align-items:center;justify-content:center;
}
.alert-box.ok .dot{background:rgba(74,222,128,0.16);}
.alert-box.err .dot{background:rgba(248,113,113,0.16);}
.alert-box.ok .dot i{color:var(--green);}
.alert-box.err .dot i{color:var(--red);}
.alert-box p{flex:1;font-size:14px;}
.alert-box.ok p{color:var(--green);}
.alert-box.err p{color:var(--red);}
.alert-close{background:none;border:none;color:var(--text-faint);cursor:pointer;font-size:14px;}

/* Layout */
.grid{display:grid;grid-template-columns:340px 1fr;gap:28px;padding-bottom:56px;align-items:start;}

.panel{
  background:var(--card);
  backdrop-filter:blur(22px) saturate(140%);
  border:1px solid var(--card-border);
  border-radius:24px;
  padding:26px;
}
.panel-title{
  font-family:'Sora',sans-serif;font-weight:700;font-size:17px;
  display:flex;align-items:center;gap:10px;margin-bottom:22px;
}
.panel-title .icon-badge{
  width:32px;height:32px;border-radius:999px;flex-shrink:0;
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  display:flex;align-items:center;justify-content:center;
}
.panel-title .icon-badge i{color:#fff;font-size:13px;}
.panel-title .count{
  margin-left:auto;font-size:12.5px;font-weight:500;color:var(--text-faint);
}

/* Form */
.field{margin-bottom:16px;}
.field label{
  display:flex;align-items:center;gap:6px;
  font-size:12px;font-weight:600;color:var(--text-soft);
  margin-bottom:8px;text-transform:uppercase;letter-spacing:0.03em;
}
.field label i{
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  -webkit-background-clip:text;background-clip:text;color:transparent;font-size:12.5px;
}
input[type="text"], input[type="number"], textarea{
  width:100%;padding:12px 14px;border-radius:14px;
  border:1px solid var(--field-border);background:var(--field);
  font-family:'Inter',sans-serif;font-size:14px;color:var(--text);outline:none;
  transition:border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}
textarea{resize:none;}
input::placeholder, textarea::placeholder{color:var(--text-faint);}
input:focus, textarea:focus{
  border-color:rgba(226,63,209,0.5);
  background:rgba(255,255,255,0.09);
  box-shadow:0 0 0 4px rgba(226,63,209,0.13);
}

.btn-save{
  width:100%;padding:13px;border:none;border-radius:14px;
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  color:#fff;font-weight:600;font-size:14.5px;
  display:flex;align-items:center;justify-content:center;gap:8px;
  cursor:pointer;box-shadow:0 14px 28px -10px rgba(226,63,209,0.5);
  transition:transform 0.15s ease;
}
.btn-save:hover{transform:translateY(-1px);}

/* Table */
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;}
thead th{
  text-align:left;padding:10px 12px;font-size:11px;font-weight:600;
  color:var(--text-faint);text-transform:uppercase;letter-spacing:0.04em;
  border-bottom:1px solid var(--card-border);
}
tbody td{
  padding:14px 12px;font-size:13.5px;border-bottom:1px solid rgba(255,255,255,0.06);
}
tbody tr{transition:background 0.2s ease;}
tbody tr:hover{background:rgba(255,255,255,0.03);}
.id-cell{
  font-weight:700;font-size:13px;
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  -webkit-background-clip:text;background-clip:text;color:transparent;
}
.name-cell{font-weight:600;}
.desc-cell{color:var(--text-faint);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.price-cell{font-weight:700;color:#F4C9EE;white-space:nowrap;}

.badge{
  padding:4px 12px;border-radius:999px;font-size:11.5px;font-weight:600;display:inline-block;
}
.badge.available{background:rgba(74,222,128,0.15);border:1px solid rgba(74,222,128,0.3);color:var(--green);}
.badge.unavailable{background:rgba(248,113,113,0.15);border:1px solid rgba(248,113,113,0.3);color:var(--red);}

.actions{display:flex;align-items:center;gap:8px;}
.mini-input{
  width:56px;padding:7px 8px;border-radius:10px;font-size:13px;
  border:1px solid var(--field-border);background:var(--field);color:var(--text);outline:none;
}
.btn-icon{
  width:32px;height:32px;border-radius:10px;
  display:flex;align-items:center;justify-content:center;
  border:1px solid transparent;text-decoration:none;cursor:pointer;font-size:12.5px;
  transition:background 0.2s ease;
}
.btn-icon.blue{background:rgba(96,165,250,0.15);border-color:rgba(96,165,250,0.3);color:var(--blue);}
.btn-icon.blue:hover{background:rgba(96,165,250,0.25);}
.btn-icon.red{background:rgba(248,113,113,0.15);border-color:rgba(248,113,113,0.3);color:var(--red);}
.btn-icon.red:hover{background:rgba(248,113,113,0.25);}

.empty-state{text-align:center;padding:60px 20px;}
.empty-state .circle{
  width:88px;height:88px;border-radius:999px;
  background:var(--card-soft);border:1px solid var(--card-border);
  display:flex;align-items:center;justify-content:center;margin:0 auto 16px;
}
.empty-state .circle i{font-size:32px;color:var(--text-faint);}
.empty-state p{color:var(--text-faint);}
.empty-state p:first-of-type{font-size:16px;color:var(--text-soft);margin-bottom:4px;}

@media (max-width:900px){
  .grid{grid-template-columns:1fr;}
  .user-info span{display:none;}
}
</style>
</head>

<body>

<nav class="navbar">
  <div class="navbar-inner">
    <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i>Menyuga qaytish</a>
    <div class="user-block">
      <div class="user-info">
        <div class="user-avatar"><i class="fas fa-user"></i></div>
        <span><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
        <span class="tag-admin">Admin</span>
      </div>
      <a href="../logout/" class="btn-logout"><i class="fas fa-sign-out-alt"></i>Chiqish</a>
    </div>
  </div>
</nav>

<div class="wrap">

  <div class="page-header">
    <div class="page-icon"><i class="fas fa-cog"></i></div>
    <div>
      <h1>Admin Panel</h1>
      <p>Taomlarni boshqarish paneli</p>
    </div>
  </div>

  <?php if($message): ?>
    <div class="alert-box ok">
      <div class="dot"><i class="fas fa-check-circle"></i></div>
      <p><?= $message ?></p>
      <button class="alert-close" onclick="this.closest('.alert-box').remove()"><i class="fas fa-times"></i></button>
    </div>
  <?php endif; ?>

  <?php if($error): ?>
    <div class="alert-box err">
      <div class="dot"><i class="fas fa-exclamation-circle"></i></div>
      <p><?= $error ?></p>
      <button class="alert-close" onclick="this.closest('.alert-box').remove()"><i class="fas fa-times"></i></button>
    </div>
  <?php endif; ?>

  <div class="grid">

    <!-- Add Food Form -->
    <div class="panel">
      <h2 class="panel-title">
        <span class="icon-badge"><i class="fas fa-plus"></i></span>
        Yangi taom qo'shish
      </h2>

      <form method="POST">
        <div class="field">
          <label for="name"><i class="fas fa-utensils"></i>Taom nomi</label>
          <input type="text" id="name" name="name" required placeholder="Masalan: Palov">
        </div>

        <div class="field">
          <label for="description"><i class="fas fa-align-left"></i>Tavsif</label>
          <textarea id="description" name="description" rows="3" placeholder="Taom haqida qisqacha..."></textarea>
        </div>

        <div class="field">
          <label for="price"><i class="fas fa-tag"></i>Narxi (so'm)</label>
          <input type="number" id="price" name="price" required min="0" placeholder="35000">
        </div>

        <div class="field">
          <label for="number"><i class="fas fa-boxes"></i>Soni</label>
          <input type="number" id="number" name="number" value="0" min="0">
        </div>

        <button type="submit" name="add_meal" class="btn-save">
          <i class="fas fa-save"></i>
          Saqlash
        </button>
      </form>
    </div>

    <!-- Meals Table -->
    <div class="panel">
      <h2 class="panel-title">
        <span class="icon-badge"><i class="fas fa-list"></i></span>
        Barcha taomlar
        <span class="count"><i class="fas fa-utensils"></i> <?= count($meals) ?> taom</span>
      </h2>

      <?php if(!empty($meals)): ?>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Nomi</th>
                <th>Tavsif</th>
                <th>Narx</th>
                <th>Soni</th>
                <th>Holat</th>
                <th>Amallar</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($meals as $meal): ?>
                <tr>
                  <td class="id-cell">#<?= $meal['id'] ?></td>
                  <td class="name-cell"><?= htmlspecialchars($meal['name']) ?></td>
                  <td class="desc-cell"><?= htmlspecialchars($meal['description']) ?></td>
                  <td class="price-cell"><?= number_format($meal['price'], 0, ',', ' ') ?> so'm</td>
                  <td><?= $meal['number'] ?></td>
                  <td>
                    <?php if($meal['number'] > 0): ?>
                      <span class="badge available">Mavjud</span>
                    <?php else: ?>
                      <span class="badge unavailable">Tugagan</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="actions">
                      <form method="POST" style="display:flex;align-items:center;gap:8px;">
                        <input type="hidden" name="meal_id" value="<?= $meal['id'] ?>">
                        <input type="number" name="new_number" value="<?= $meal['number'] ?>" min="0" class="mini-input">
                        <button type="submit" name="update_number" class="btn-icon blue"><i class="fas fa-sync-alt"></i></button>
                      </form>
                      <a href="?delete=<?= $meal['id'] ?>" onclick="return confirm('Haqiqatan ham o\'chirmoqchimisiz?')" class="btn-icon red"><i class="fas fa-trash"></i></a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="empty-state">
          <div class="circle"><i class="fas fa-inbox"></i></div>
          <p>Hali taom qo'shilmagan</p>
          <p>Birinchi taomingizni qo'shing</p>
        </div>
      <?php endif; ?>
    </div>

  </div>

</div>

</body>
</html>