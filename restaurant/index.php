<?php
include '../db.php';
$db = new DB();

$meals = $db->select('meals', '*');
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Restoran Menyusi</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap');

:root{
  --bg:#0B0B1D;
  --card:rgba(18,17,32,0.55);
  --card-soft:rgba(255,255,255,0.05);
  --card-border:rgba(255,255,255,0.14);
  --text:#F3F1FA;
  --text-soft:rgba(243,241,250,0.6);
  --text-faint:rgba(243,241,250,0.35);
  --accent-a:#E23FD1;
  --accent-b:#4E7DFF;
  --green:#4ADE80;
  --red:#F87171;
}

*{margin:0;padding:0;box-sizing:border-box;}

body{
  font-family:'Inter',sans-serif;
  color:var(--text);
  min-height:100vh;
  background:var(--bg);
  position:relative;
  overflow-x:hidden;
}

.blob{position:fixed;border-radius:50%;z-index:0;pointer-events:none;}
.blob-1{
  width:600px;height:600px;top:-260px;left:-200px;
  background:radial-gradient(circle at 35% 30%, #FF8FB8, #C93FE8 45%, #4E7DFF 78%, transparent 82%);
  opacity:0.5;filter:blur(40px);
}
.blob-2{
  width:520px;height:520px;bottom:-240px;right:-180px;
  background:radial-gradient(circle at 55% 55%, #FFFFFF, #F04FD8 30%, #B92FE0 55%, transparent 75%);
  opacity:0.35;filter:blur(30px);
}

.wrap{position:relative;z-index:2;max-width:1220px;margin:0 auto;padding:0 24px;}

/* Navbar */
.navbar{
  background:var(--card-soft);
  backdrop-filter:blur(20px);
  border-bottom:1px solid var(--card-border);
  position:relative;z-index:3;
}
.navbar-inner{
  max-width:1220px;margin:0 auto;padding:0 24px;
  height:76px;display:flex;align-items:center;justify-content:space-between;
}
.brand{display:flex;align-items:center;gap:12px;text-decoration:none;}
.brand-mark{
  width:44px;height:44px;border-radius:14px;
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  display:flex;align-items:center;justify-content:center;
  box-shadow:0 8px 20px -8px rgba(226,63,209,0.5);
}
.brand-mark i{color:#fff;font-size:18px;}
.brand span{font-family:'Sora',sans-serif;font-weight:700;font-size:21px;color:var(--text);}

.nav-actions{display:flex;align-items:center;gap:10px;}
.link-ghost{
  color:var(--text-soft);text-decoration:none;font-size:14px;font-weight:500;
  padding:10px 16px;border-radius:12px;transition:color 0.2s ease, background 0.2s ease;
  display:inline-flex;align-items:center;gap:8px;
}
.link-ghost:hover{color:var(--text);background:rgba(255,255,255,0.06);}
.btn-solid{
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  color:#fff;text-decoration:none;font-size:14px;font-weight:600;
  padding:10px 20px;border-radius:12px;
  display:inline-flex;align-items:center;gap:8px;
  box-shadow:0 10px 22px -8px rgba(226,63,209,0.5);
  transition:transform 0.15s ease;
}
.btn-solid:hover{transform:translateY(-1px);}

/* Header */
.page-title{margin:44px 0 32px;text-align:center;}
.page-title h1{font-family:'Sora',sans-serif;font-weight:800;font-size:38px;}
.page-title p{color:var(--text-faint);font-size:14.5px;margin-top:8px;}

/* Meal grid */
.meal-grid{
  display:grid;grid-template-columns:repeat(4,1fr);gap:22px;padding-bottom:60px;
}
.meal-card{
  background:var(--card-soft);
  border:1px solid var(--card-border);
  border-radius:22px;overflow:hidden;
  display:flex;flex-direction:column;
  transition:transform 0.25s ease, border-color 0.25s ease;
}
.meal-card:hover{transform:translateY(-4px);border-color:rgba(226,63,209,0.3);}

.meal-image{
  position:relative;height:170px;
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  display:flex;align-items:center;justify-content:center;
}
.meal-image i{font-size:48px;color:rgba(255,255,255,0.35);}

.tag-chip{
  position:absolute;top:12px;left:12px;
  background:rgba(0,0,0,0.45);backdrop-filter:blur(6px);
  padding:5px 12px;border-radius:999px;
  font-size:11px;font-weight:600;color:#fff;
  display:flex;align-items:center;gap:6px;
}
.status-chip{
  position:absolute;top:12px;right:12px;
  padding:5px 12px;border-radius:999px;
  font-size:11px;font-weight:700;color:#fff;
  display:flex;align-items:center;gap:5px;
}
.status-chip.on{background:rgba(74,222,128,0.9);}
.status-chip.off{background:rgba(248,113,113,0.9);}

.price-chip{
  position:absolute;bottom:12px;right:12px;
  background:rgba(0,0,0,0.5);backdrop-filter:blur(6px);
  padding:7px 14px;border-radius:12px;
}
.price-chip .num{font-weight:800;color:#F4C9EE;font-size:15px;}
.price-chip .unit{font-size:12px;color:rgba(255,255,255,0.55);}

.meal-body{padding:18px 20px;flex:1;display:flex;flex-direction:column;}
.meal-body h3{
  font-family:'Sora',sans-serif;font-weight:700;font-size:17px;
  margin-bottom:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.meal-body p{
  font-size:13px;color:var(--text-faint);line-height:1.5;margin-bottom:14px;
  display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;flex:1;
}
.meal-footer{
  display:flex;align-items:center;justify-content:space-between;
  padding-top:14px;border-top:1px solid var(--card-border);
}
.meal-stock{font-size:12.5px;color:var(--text-faint);display:flex;align-items:center;gap:6px;}
.btn-order{
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b));
  color:#fff;border:none;padding:9px 16px;border-radius:12px;
  font-size:12.5px;font-weight:600;cursor:pointer;
  display:inline-flex;align-items:center;gap:6px;
  transition:transform 0.15s ease;
}
.btn-order:hover{transform:translateY(-1px);}

/* Empty state */
.empty-state{text-align:center;padding:80px 20px;}
.empty-state .circle{
  width:96px;height:96px;border-radius:999px;
  background:var(--card-soft);border:1px solid var(--card-border);
  display:flex;align-items:center;justify-content:center;margin:0 auto 20px;
}
.empty-state .circle i{font-size:38px;color:var(--text-faint);}
.empty-state h2{font-family:'Sora',sans-serif;font-size:20px;color:var(--text-soft);margin-bottom:6px;}
.empty-state p{color:var(--text-faint);font-size:14px;}

/* Footer */
footer{
  position:relative;z-index:2;
  border-top:1px solid var(--card-border);
  padding:28px 0;text-align:center;
}
footer p{color:var(--text-faint);font-size:13px;}

@media (max-width:1024px){.meal-grid{grid-template-columns:repeat(2,1fr);}}
@media (max-width:560px){
  .meal-grid{grid-template-columns:1fr;}
  .navbar-inner{padding:0 16px;}
  .link-ghost span, .btn-solid span{display:none;}
  .page-title h1{font-size:28px;}
}
</style>
</head>

<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<nav class="navbar">
  <div class="navbar-inner">
    <a href="#" class="brand">
      <div class="brand-mark"><i class="fas fa-utensils"></i></div>
      <span>Restoran</span>
    </a>

    <div class="nav-actions">
      <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
        <a href="../logout/" class="link-ghost"><i class="fas fa-sign-out-alt"></i><span>Chiqish</span></a>
        <a href="admin.php" class="btn-solid"><i class="fas fa-cog"></i><span>Admin</span></a>
      <?php else: ?>
        <a href="../login/" class="link-ghost"><i class="fas fa-sign-in-alt"></i><span>Admin sifatida kirish</span></a>
        <a href="../register/" class="btn-solid"><i class="fas fa-user-plus"></i><span>Ro'yxatdan o'tish</span></a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="wrap">

  <div class="page-title">
    <h1>Bizning menyu</h1>
    <p>Har bir taom mehr va sifat bilan tayyorlanadi</p>
  </div>

  <?php if(!empty($meals)): ?>
    <div class="meal-grid">
      <?php foreach($meals as $meal): ?>
        <div class="meal-card">
          <div class="meal-image">
            <i class="fas fa-utensils"></i>
            <div class="tag-chip"><i class="fas fa-tag"></i>Taom</div>
            <?php if($meal['number'] > 0): ?>
              <div class="status-chip on"><i class="fas fa-check"></i>Mavjud</div>
            <?php else: ?>
              <div class="status-chip off"><i class="fas fa-times"></i>Tugagan</div>
            <?php endif; ?>
            <div class="price-chip">
              <span class="num"><?= number_format($meal['price'], 0, ',', ' ') ?></span>
              <span class="unit"> so'm</span>
            </div>
          </div>
          <div class="meal-body">
            <h3><?= htmlspecialchars($meal['name']) ?></h3>
            <?php if(!empty($meal['description'])): ?>
              <p><?= htmlspecialchars($meal['description']) ?></p>
            <?php else: ?>
              <div style="flex:1"></div>
            <?php endif; ?>
            <div class="meal-footer">
              <span class="meal-stock"><i class="fas fa-boxes"></i><?= $meal['number'] ?> ta</span>
              <button class="btn-order"><i class="fas fa-shopping-cart"></i>Buyurtma</button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <div class="circle"><i class="fas fa-utensils"></i></div>
      <h2>Hozircha taomlar mavjud emas</h2>
      <p>Tez orada yangi taomlar qo'shiladi</p>
    </div>
  <?php endif; ?>

</div>

<footer>
  <p>&copy; <?= date('Y') ?> Restoran. Barcha huquqlar himoyalangan.</p>
</footer>

</body>
</html>