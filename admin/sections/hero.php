<?php
require_once __DIR__ . '/controllers/HeroController.php';

$controller = new HeroController($conn);
$hero = $controller->handleRequest();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Hero - Nutri+</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
  <script>tinymce.init({ selector: 'textarea.richtext' });</script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">
    <?php include '../components/sidebar.php'; ?>
    <div class="content-wrapper p-4">
      <h2>Editar Hero</h2>
      <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>Headline</label>
          <input type="text" name="headline" class="form-control" value="<?= htmlspecialchars($hero['headline'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Subtítulo</label>
          <textarea name="subtitle" class="form-control richtext"><?= htmlspecialchars($hero['subtitle'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
          <label>Texto do CTA</label>
          <input type="text" name="cta_text" class="form-control" value="<?= htmlspecialchars($hero['cta_text'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Link do CTA</label>
          <input type="text" name="cta_link" class="form-control" value="<?= htmlspecialchars($hero['cta_link'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Imagem</label><br>
          <?php if (!empty($hero['image'])): ?>
            <img src="../<?= $hero['image'] ?>" alt="Imagem atual" style="max-width:150px"><br>
          <?php endif; ?>
          <input type="file" name="image" class="form-control">
        </div>
        <button class="btn btn-primary">Salvar</button>
      </form>
    </div>
  </div>
</body>
</html>
