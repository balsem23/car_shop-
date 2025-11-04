<?php
// ----- include your classes -----
require_once __DIR__ . '/Vehicule.php';
require_once __DIR__ . '/Voiture.php';
require_once __DIR__ . '/Camion.php';
require_once __DIR__ . '/Velo.php';

// ----- demo data -----
function dt(float $price): string { return number_format($price, 0, '.', ' ') . ' TND'; }

$vehicles = [
  (function(){ $v=new Voiture("Peugeot","208",2019,4,980); $v->color="Bleu";  $v->matricule="205 TU 1234"; $v->setPrice(38500); return $v; })(),
  (function(){ $v=new Voiture("Renault","Clio",2020,4,950);  $v->color="Gris";  $v->matricule="180 TU 5678"; $v->setPrice(41500); return $v; })(),
  (function(){ $v=new Camion("Mercedes","Actros",2018,6,8000); $v->color="Blanc"; $v->matricule="90 TU 2468";  $v->setPrice(220000); return $v; })(),
  (function(){ $v=new Velo("Decathlon","VTT Rockrider",2021,2,14); $v->color="Noir"; $v->matricule="—";          $v->setPrice(1200);  return $v; })(),
  (function(){ $v=new Voiture("Volkswagen","Golf 7",2019,4,1100); $v->color="Noir"; $v->matricule="165 TU 9090"; $v->setPrice(56500); return $v; })(),
  (function(){ $v=new Voiture("Kia","Picanto",2021,4,900);       $v->color="Rouge";$v->matricule="223 TU 1122"; $v->setPrice(38900); return $v; })(),
];
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Concession – BMW M1 + Catalogue</title>

<!-- model-viewer (required) -->
<script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>

<style>
  :root{
    --bg:#0b0c12;
    --panel:#121320;
    --line:#1f2034;
    --text:#f2f4ff;
    --muted:#9aa0bd;

    /* neon red */
    --neon:#ff184c;
    --neon-soft: #ff184c33;
    --neon-strong:#ff184ccc;
    --radius:18px;
  }
  *{box-sizing:border-box}
  html,body{height:100%}
  body{
    margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial;
    color:var(--text);
    background:
      radial-gradient(1200px 600px at 15% -10%, #181a33 0%, transparent 55%),
      radial-gradient(1000px 500px at 85% 110%, #161835 0%, transparent 55%),
      var(--bg);
  }

  /* ---------- Reusable neon ---------- */
  .neon-text{
    color:var(--neon);
    text-shadow:
      0 0 6px var(--neon-soft),
      0 0 14px var(--neon-strong),
      0 0 28px var(--neon);
  }
  .neon-frame{
    border:1px solid var(--neon);
    box-shadow:
      0 0 10px var(--neon-soft),
      inset 0 0 10px var(--neon-soft),
      0 0 24px var(--neon-strong);
  }
  .neon-btn{
    appearance:none; border:1px solid var(--neon); background:transparent; color:var(--text);
    padding:10px 16px; border-radius:12px; font-weight:800; cursor:pointer;
    box-shadow: 0 0 8px var(--neon-soft), inset 0 0 8px var(--neon-soft);
    transition: transform .12s ease, box-shadow .15s ease, filter .2s ease;
  }
  .neon-btn:hover{ box-shadow: 0 0 14px var(--neon-strong), inset 0 0 10px var(--neon-soft); }
  .neon-btn:active{ transform: translateY(1px); }

  /* ---------- HERO ---------- */
  .hero{ position:relative; height:100svh; width:100%; overflow:hidden; }
  .hero .overlay{
    position:absolute; inset:0; pointer-events:none;
    background:
      radial-gradient(800px 400px at 50% 0%, rgba(255,24,76,.15), transparent 60%),
      linear-gradient(180deg, rgba(11,12,18,.25) 0%, rgba(11,12,18,.7) 65%, rgba(11,12,18,1) 100%);
  }
  .hero-content{
    position:relative; z-index:2; height:100%; display:grid; place-items:center; text-align:center; padding:20px;
  }
  h1{font-size:clamp(30px, 5vw, 60px); margin:0 0 10px}
  .sub{color:var(--muted); font-size:clamp(14px,1.6vw,18px); max-width:900px; margin:0 auto 22px}

  /* ---------- CATALOG ---------- */
  header.page{ padding:28px 20px 8px; max-width:1200px; margin:0 auto; }
  .grid{
    max-width:1200px; margin:16px auto 90px; padding:0 20px;
    display:grid; gap:22px;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  }
  .card{
    background: linear-gradient(180deg, #14162a 0%, var(--panel) 100%);
    border-radius: var(--radius);
    border:1px solid var(--line);
    padding:14px;
    transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    position:relative;
  }
  .card:hover{
    transform: translateY(-4px);
    border-color: var(--neon);
    box-shadow: 0 8px 24px rgba(0,0,0,.4), 0 0 16px var(--neon-soft), inset 0 0 10px #ff184c1a;
  }
  .card .title{ font-weight:900; font-size:18px; letter-spacing:.3px; margin-bottom:8px; }
  .badge{
    font-size:12px; padding:4px 10px; border-radius:999px; margin-left:8px;
    border:1px solid var(--neon); color:var(--neon); background:#ff184c10;
  }
  .specs{ margin:10px 0 12px; display:grid; grid-template-columns:1fr 1fr; gap:10px; }
  .spec{ font-size:13px; color:#cfd3ff; }
  .row{ display:flex; align-items:center; justify-content:space-between; gap:12px; }
  .price{
    font-weight:900; font-size:18px;
    color:#fff; text-shadow:0 0 8px var(--neon-soft), 0 0 12px var(--neon-soft);
  }
  .pill{
    padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700;
    border:1px solid var(--line); color:#c8cdfa; background:#171a2f;
  }
  .sep{
    height:2px; width:100%; margin:8px 0 12px;
    background: radial-gradient(6px 8px at 10% 50%, var(--neon), transparent 60%),
                radial-gradient(6px 8px at 90% 50%, var(--neon), transparent 60%),
                linear-gradient(90deg, transparent, var(--neon), transparent);
    opacity:.7;
  }
</style>
</head>
<body>

<!-- ========== HERO with local GLB (no iframe) ========== -->
<section class="hero">
  <model-viewer
  src="bmw-m1.glb"
  alt="BMW M1 3D model"
  camera-controls
  auto-rotate
  autoplay
  exposure="1"
  shadow-intensity="1"
  camera-orbit="200deg 70deg 6m"
  style="position:absolute;inset:0;width:100%;height:100%;--poster-color:transparent;">
</model-viewer>



  <div class="overlay"></div>

  <div class="hero-content">
    <div>
      <h1 class="neon-text">BMW M1 AHG Studie</h1>
      <p class="sub">Explore our collection. Faites défiler pour voir le catalogue.</p>
      <button class="neon-btn" onclick="document.querySelector('#catalog').scrollIntoView({behavior:'smooth'})">
        Voir le catalogue ↓
      </button>
    </div>
  </div>
</section>

<!-- ========== CATALOG SECTION ========== -->
<header class="page" id="catalog">
  <h2 class="neon-text" style="margin:0 0 6px;">Catalogue</h2>
  <div class="sub"><?= count($vehicles) ?> véhicules disponibles</div>
</header>

<main class="grid">
  <?php foreach($vehicles as $v): ?>
    <?php $type = (new \ReflectionClass($v))->getShortName(); ?>
    <article class="card neon-frame">
      <!-- no image; just a neon separator -->
      <div class="row" style="align-items:baseline;">
        <div class="title"><?= htmlspecialchars($v->brand.' '.$v->model) ?></div>
        <span class="badge"><?= htmlspecialchars($type) ?></span>
      </div>

      <div class="sep"></div>

      <div class="specs">
        <div class="spec">Année&nbsp;: <strong><?= (int)$v->year_of_making ?></strong></div>
        <div class="spec">Roues&nbsp;: <strong><?= (int)$v->nb_roues ?></strong></div>
        <div class="spec">Poids&nbsp;: <strong><?= (int)$v->poids ?> kg</strong></div>
        <div class="spec">Couleur&nbsp;: <strong><?= htmlspecialchars($v->color ?? "—") ?></strong></div>
      </div>

      <div class="row">
        <div class="pill">Matricule&nbsp;:&nbsp;<?= htmlspecialchars($v->matricule ?? "—") ?></div>
        <div class="price"><?= dt($v->getPrice()) ?></div>
      </div>

      <div class="row" style="margin-top:10px;">
        <button class="neon-btn">Voir la fiche</button>
      </div>
    </article>
  <?php endforeach; ?>
</main>

</body>
</html>
