<?php

require_once __DIR__ . '/../app/controllers/PublicController.php';

$publicController = new PublicController($conn);
$data = $publicController->index();

$hero = $data['hero'] ?? null;
$about = $data['about'] ?? null;
$features = $data['features'] ?? [];
$pricing = $data['pricing'] ?? [];
$faq = $data['faq'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>Nutri+ - Sistema de Gestão para Nutricionistas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    :root {
      --brand: #16a34a;
      --brand-2: #22c55e;
      --brand-3: #065f46;
      --ink: #0f172a;
      --muted: #475569;
      --bg: #ffffff;
      --soft: #f6fbf7;
      --soft-2: #eef8f0;
      --ring: rgba(22, 163, 74, .25);
      --shadow: 0 10px 30px rgba(2, 6, 23, .08);
      --shadow-lg: 0 18px 50px rgba(2, 6, 23, .12);
      --radius: 16px;
    }

    html,
    body {
      height: 100%;
    }

    body {
      background: var(--bg);
      color: var(--ink);
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
      scroll-behavior: smooth;
      line-height: 1.6;
    }

    a {
      color: var(--brand);
    }

    a:hover {
      color: var(--brand-2);
      text-decoration: none;
    }

    .topbar {
      background: #ffffffcc;
      backdrop-filter: saturate(180%) blur(8px);
      box-shadow: 0 2px 12px rgba(2, 6, 23, .06);
    }

    .navbar-brand {
      font-weight: 800;
      letter-spacing: .2px;
      color: var(--brand-3) !important;
    }

    .nav-link {
      color: var(--muted) !important;
      font-weight: 500;
      padding: .75rem 1rem !important;
      border-radius: 999px;
      transition: background .2s ease, color .2s ease;
    }

    .nav-link:hover {
      background: var(--soft);
      color: var(--brand-3) !important;
    }

    section {
      padding: 80px 0;
    }

    .hero {
      position: relative;
      padding: 120px 0 100px;
      background:
        radial-gradient(1200px 500px at -10% 0%, #eaffef 0%, #ffffff 60%),
        linear-gradient(135deg, #f3fff7 0%, #ffffff 100%);
      overflow: hidden;
      text-align: center;
    }

    .hero:after {
      content: "";
      position: absolute;
      inset: auto 0 0 0;
      height: 80px;
      background: linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, #fff 100%);
      pointer-events: none;
    }

    .hero h1 {
      font-size: clamp(2rem, 4vw, 3rem);
      font-weight: 800;
      color: #0b3b2a;
      letter-spacing: .3px;
    }

    .hero p.lead {
      color: var(--muted);
      max-width: 760px;
      margin: 16px auto 0;
      font-size: clamp(1.05rem, 1.6vw, 1.25rem);
    }

    .hero .cta {
      margin-top: 26px;
      gap: 12px;
    }

    .btn-success {
      background: linear-gradient(135deg, var(--brand), var(--brand-2));
      border: none;
      box-shadow: 0 8px 20px var(--ring);
      padding: .85rem 1.25rem;
      border-radius: 14px;
      font-weight: 700;
      letter-spacing: .25px;
    }

    .btn-success:hover {
      filter: brightness(0.98);
      transform: translateY(-1px);
    }

    .btn-outline-success {
      color: var(--brand-3);
      border-color: #ccf0db;
      background: #f4fff8;
      border-radius: 14px;
      font-weight: 700;
    }

    .btn-outline-success:hover {
      background: #eaffef;
      border-color: #a8e4c3;
      color: var(--brand-3);
    }

    .img-soft {
      border-radius: 14px;
      box-shadow: var(--shadow);
    }

    .section-title {
      font-weight: 800;
      letter-spacing: .2px;
      color: #0b3b2a;
      margin-bottom: 16px;
    }

    .text-muted-2 {
      color: var(--muted);
    }

    .features {
      background: linear-gradient(180deg, #f7fdf8 0%, #ffffff 100%);
    }

    .feature-card {
      border: none;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      transition: transform .18s ease, box-shadow .18s ease;
    }

    .feature-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-lg);
    }

    .feature-icon {
      width: 48px;
      height: 48px;
      display: grid;
      place-items: center;
      border-radius: 12px;
      background: #eaffef;
      color: var(--brand);
      margin: 0 auto 12px;
      box-shadow: inset 0 0 0 1px #d6f5e2;
    }

    .pricing .card {
      border: 1px solid #e8f3ea;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .pricing .card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-lg);
      border-color: #cfead6;
    }

    .pricing .row>div:nth-child(2) .card {
      border: 2px solid #b9e6c5;
      transform: translateY(-4px);
    }

    .price {
      display: inline-block;
      padding: .35rem .75rem;
      background: #f1fff5;
      color: #0b3b2a;
      border: 1px solid #ccf0db;
      border-radius: 10px;
      font-weight: 800;
      letter-spacing: .3px;
    }

    .plan-name {
      font-weight: 800;
      color: #0b3b2a;
    }

    .faq {
      background: linear-gradient(180deg, #ffffff 0%, #f7fdf8 100%);
    }

    .faq-item {
      border: 1px solid #e8f3ea;
      background: #fff;
      border-radius: 14px;
      box-shadow: var(--shadow);
      padding: 18px 20px;
      margin-bottom: 16px;
      transition: box-shadow .18s ease, transform .18s ease;
    }

    .faq-item:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-lg);
    }

    .faq-item h5 {
      margin: 0 0 8px;
      color: #0b3b2a;
      font-weight: 800;
    }

    .faq-item p {
      color: var(--muted);
      margin: 0;
    }

    footer {
      background: #0f5132;
      color: #e6fff1;
      text-align: center;
      padding: 36px 0;
    }

    footer p {
      margin: 0;
      letter-spacing: .2px;
    }

    .max-700 {
      max-width: 700px;
      margin: 0 auto;
    }
  </style>
</head>

<body>

  <header class="topbar sticky-top">
    <nav class="navbar navbar-expand container">
      <a class="navbar-brand" href="#hero">Nutri+</a>
      <div class="ml-auto d-flex align-items-center" role="navigation">
        <a class="nav-link" href="#sobre">Sobre</a>
        <a class="nav-link" href="#funcionalidades">Funcionalidades</a>
        <a class="nav-link" href="#planos">Planos</a>
        <a class="nav-link" href="#faq">FAQ</a>
        <?php if (!empty($hero['cta_link'])): ?>
          <a class="btn btn-success ml-2" href="<?= $hero['cta_link'] ?>">
            <?= $hero['cta_text'] ?? 'Começar' ?>
          </a>
        <?php endif; ?>
      </div>
    </nav>
  </header>

  <section id="hero" class="hero">
    <div class="container">
      <h1 class="display-5 mb-2"><?= $hero['headline'] ?? 'Nutri+' ?></h1>
      <p class="lead max-700"><?= $hero['subtitle'] ?? 'Sistema de gestão para nutricionistas modernos.' ?></p>

      <div class="d-flex justify-content-center cta">
        <?php if (!empty($hero['cta_link'])): ?>
          <a href="<?= $hero['cta_link'] ?>" class="btn btn-success btn-lg">
            <?= $hero['cta_text'] ?? 'Saiba Mais' ?>
          </a>
        <?php endif; ?>
        <a href="#planos" class="btn btn-outline-success btn-lg">Ver Planos</a>
      </div>

      <?php if (!empty($hero['image'])): ?>
        <div class="mt-4">
          <img src="../admin/<?= $hero['image'] ?>" alt="Imagem destaque" class="img-fluid img-soft"
            style="max-width: 840px;">
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section id="sobre" class="bg-white">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
          <h2 class="section-title">Sobre o Nutri+</h2>
          <div class="text-muted-2">
            <?= $about['content'] ?? '<p>Um sistema desenvolvido para facilitar o dia a dia de nutricionistas.</p>' ?>
          </div>
        </div>
        <div class="col-md-6 text-center">
          <?php if (!empty($about['image'])): ?>
            <img src="../admin/<?= $about['image'] ?>" alt="Sobre" class="img-fluid img-soft">
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <section id="funcionalidades" class="features">
    <div class="container text-center">
      <h2 class="section-title mb-3">Funcionalidades e Benefícios</h2>
      <p class="text-muted-2 max-700 mb-5">Conheça os recursos pensados para otimizar o atendimento, a gestão de
        pacientes e o seu dia a dia na prática clínica.</p>
      <div class="row">
        <?php foreach ($features as $f): ?>
          <div class="col-md-4 mb-4">
            <div class="card feature-card h-100 p-4">
              <div class="feature-icon mx-auto mb-2">
                <i class="fa <?= $f['icon'] ?> fa-lg"></i>
              </div>
              <h4 class="plan-name"><?= $f['title'] ?></h4>
              <p class="text-muted-2 mb-2"><?= $f['description'] ?></p>
              <?php if (!empty($f['image'])): ?>
                <img src="../admin/<?= $f['image'] ?>" class="img-fluid mt-2 img-soft" alt="Feature">
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="planos" class="pricing bg-white">
    <div class="container text-center">
      <h2 class="section-title mb-3">Planos e Preços</h2>
      <p class="text-muted-2 max-700 mb-5">Escolha o plano ideal para sua rotina. Sem complicação, com todos os recursos
        essenciais para o seu consultório.</p>
      <div class="row">
        <?php foreach ($pricing as $p): ?>
          <div class="col-md-4 mb-4 d-flex">
            <div class="card p-4 h-100 w-100 text-left">
              <div class="text-center mb-3">
                <i class="fa <?= $p['icon'] ?> fa-2x text-success mb-2"></i>
                <h3 class="plan-name mb-1"><?= $p['plan_name'] ?></h3>
                <div class="price">R$ <?= number_format($p['price'], 2, ',', '.') ?></div>
              </div>
              <div class="text-muted-2 mb-3"><?= $p['benefits'] ?></div>
              <?php if (!empty($hero['cta_link'])): ?>
                <div class="text-center mt-3">
                  <a href="<?= $hero['cta_link'] ?>" class="btn btn-success btn-block">Assinar</a>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="faq" class="faq">
    <div class="container">
      <h2 class="section-title text-center mb-3">Perguntas Frequentes</h2>
      <p class="text-muted-2 text-center max-700 mb-4">Tire aqui as principais dúvidas sobre funcionalidades, planos e
        suporte.</p>
      <div class="row">
        <div class="col-md-10 mx-auto">
          <?php foreach ($faq as $q): ?>
            <div class="faq-item">
              <h5><i class="fa fa-question-circle text-success mr-1"></i> <?= $q['question'] ?></h5>
              <p><?= $q['answer'] ?></p>
              <?php if (!empty($q['image'])): ?>
                <img src="../admin/<?= $q['image'] ?>" class="img-fluid img-soft mt-2" alt="FAQ">
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <div class="container">
      <p>© <?= date('Y') ?> Nutri+ — Sistema de Gestão para Nutricionistas</p>
    </div>
  </footer>

</body>

</html>