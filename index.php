<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
  header("Location: ../login/");
  exit;
}
?>

<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Food Menu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap');

    :root {
      --bg: #0B0B1D;
      --card: rgba(18, 17, 32, 0.55);
      --card-soft: rgba(255, 255, 255, 0.05);
      --card-border: rgba(255, 255, 255, 0.14);
      --text: #F3F1FA;
      --text-soft: rgba(243, 241, 250, 0.6);
      --text-faint: rgba(243, 241, 250, 0.35);
      --accent-a: #E23FD1;
      --accent-b: #4E7DFF;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      color: var(--text);
      min-height: 100vh;
      background: var(--bg);
      position: relative;
      overflow-x: hidden;
    }

    .blob {
      position: fixed;
      border-radius: 50%;
      z-index: 0;
      pointer-events: none;
    }

    .blob-1 {
      width: 600px;
      height: 600px;
      top: -260px;
      left: -200px;
      background: radial-gradient(circle at 35% 30%, #FF8FB8, #C93FE8 45%, #4E7DFF 78%, transparent 82%);
      opacity: 0.55;
      filter: blur(40px);
    }

    .blob-2 {
      width: 520px;
      height: 520px;
      bottom: -240px;
      right: -180px;
      background: radial-gradient(circle at 55% 55%, #FFFFFF, #F04FD8 30%, #B92FE0 55%, transparent 75%);
      opacity: 0.4;
      filter: blur(30px);
    }

    .wrap {
      position: relative;
      z-index: 2;
      max-width: 1180px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* Navbar */
    .navbar {
      background: var(--card-soft);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid var(--card-border);
      position: relative;
      z-index: 3;
    }

    .navbar-inner {
      max-width: 1180px;
      margin: 0 auto;
      padding: 0 24px;
      height: 80px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .brand-mark {
      width: 48px;
      height: 48px;
      border-radius: 16px;
      background: linear-gradient(135deg, var(--accent-a), var(--accent-b));
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 20px -8px rgba(226, 63, 209, 0.55);
    }

    .brand-mark i {
      color: #fff;
      font-size: 20px;
    }

    .brand h2 {
      font-family: 'Sora', sans-serif;
      font-weight: 700;
      font-size: 19px;
    }

    .brand p {
      font-size: 13px;
      color: var(--text-faint);
    }

    .btn-ghost {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid var(--card-border);
      color: var(--text);
      padding: 12px 24px;
      border-radius: 999px;
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.2s ease;
    }

    .btn-ghost:hover {
      background: rgba(255, 255, 255, 0.14);
    }

    /* Hero */
    .hero {
      margin: 48px 0;
      border-radius: 36px;
      overflow: hidden;
      background: var(--card);
      backdrop-filter: blur(24px) saturate(140%);
      border: 1px solid var(--card-border);
      box-shadow: 0 30px 60px -30px rgba(0, 0, 0, 0.6);
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      align-items: center;
    }

    .hero-left {
      padding: 56px;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid var(--card-border);
      padding: 8px 18px;
      border-radius: 999px;
      font-size: 13px;
      font-weight: 500;
      color: var(--text-soft);
    }

    .hero-badge i {
      background: linear-gradient(135deg, var(--accent-a), var(--accent-b));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .hero-left h1 {
      font-family: 'Sora', sans-serif;
      font-weight: 800;
      font-size: 44px;
      line-height: 1.1;
      margin-top: 22px;
    }

    .hero-left p {
      color: var(--text-faint);
      margin-top: 16px;
      font-size: 15px;
    }

    .hero-cta {
      margin-top: 32px;
      border: none;
      cursor: pointer;
      background: linear-gradient(135deg, var(--accent-a), var(--accent-b));
      color: #fff;
      padding: 15px 30px;
      border-radius: 999px;
      font-family: 'Inter', sans-serif;
      font-weight: 600;
      font-size: 15px;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 16px 30px -10px rgba(226, 63, 209, 0.5);
      transition: transform 0.15s ease;
    }

    .hero-cta:hover {
      transform: translateY(-2px);
    }

    .hero-right {
      padding: 40px;
      display: flex;
      justify-content: center;
    }

    .hero-right img {
      width: 100%;
      max-width: 400px;
      border-radius: 32px;
      border: 1px solid var(--card-border);
      box-shadow: 0 24px 50px -20px rgba(0, 0, 0, 0.6);
    }

    /* Food grid */
    .section-title {
      font-family: 'Sora', sans-serif;
      font-weight: 700;
      font-size: 22px;
      margin: 0 0 20px;
    }

    .food-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-bottom: 56px;
    }

    .food-item {
      background: var(--card-soft);
      border: 1px solid var(--card-border);
      border-radius: 20px;
      padding: 18px 20px;
      display: flex;
      align-items: center;
      gap: 14px;
      transition: background 0.25s ease, border-color 0.25s ease, transform 0.2s ease;
    }

    .food-item:hover {
      background: rgba(255, 255, 255, 0.09);
      border-color: rgba(226, 63, 209, 0.35);
      transform: translateY(-2px);
    }

    .food-icon {
      width: 44px;
      height: 44px;
      border-radius: 14px;
      flex-shrink: 0;
      background: linear-gradient(135deg, var(--accent-a), var(--accent-b));
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .food-icon i {
      color: #fff;
      font-size: 16px;
    }

    .food-item h4 {
      font-size: 14px;
      font-weight: 600;
    }

    .food-item p {
      font-size: 12px;
      color: var(--text-faint);
      margin-top: 2px;
    }

    @media (max-width:900px) {
      .hero-grid {
        grid-template-columns: 1fr;
      }

      .hero-left {
        padding: 40px 32px;
      }

      .hero-left h1 {
        font-size: 34px;
      }

      .food-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width:520px) {
      .navbar-inner {
        padding: 0 16px;
      }

      .food-grid {
        grid-template-columns: 1fr;
      }

      .wrap {
        padding: 0 16px;
      }
    }
  </style>
</head>

<body>

  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>

  <nav class="navbar">
    <div class="navbar-inner">
      <div class="brand">
        <div class="brand-mark"><i class="fas fa-utensils"></i></div>
        <div>
          <h2>Taomlar ro'yxati</h2>
          <p>Premium Restaurant</p>
        </div>
      </div>

      <form action="./logout/" method="post" onsubmit="return confirm('Haqiqatan ham tizimdan chiqmoqchimisiz?')">
        <button type="submit" class="btn-ghost">Chiqish</button>
      </form>
    </div>
  </nav>

  <div class="wrap">

    <section class="hero">
      <div class="hero-grid">
        <div class="hero-left">
          <span class="hero-badge"><i class="fas fa-hand-sparkles"></i>Xush kelibsiz</span>
          <h1><br><?= htmlspecialchars($_SESSION['user']['name'] ?? 'Admin') ?><br>Siz adminsiz va taom qo'shishingiz mumkin!</h1>
          <br>
          <!-- Tugma joyi -->
          <style>
            .btn-view-menu {
              display: inline-flex;
              align-items: center;
              gap: 10px;
              padding: 12px 28px;
              border: 2px solid rgba(255, 255, 255, 0.25);
              border-radius: 9999px;
              color: #ffffff;
              font-weight: 600;
              text-decoration: none;
              transition: all 0.3s ease;
              background: transparent;
            }

            .btn-view-menu:hover {
              border-color: #D4AC0D;
              color: #D4AC0D;
              transform: scale(1.05);
            }

            .btn-view-menu i {
              font-size: 16px;
            }
          </style>

          <a href="restaurant/admin.php" class="btn-view-menu">
            <i class="fas fa-utensils"></i> ➕Taom qo'shish
          </a>


        </div>
        <div class="hero-right">
          <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=900&q=80" alt="Taom">
        </div>


      </div>

    </section>

  </div>

</body>

</html>