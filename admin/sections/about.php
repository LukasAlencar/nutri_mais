<?php
require_once __DIR__ . '/controllers/AboutController.php';

$controller = new AboutController($conn);
$about = $controller->handleRequest();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>Editar Sobre - Nutri+</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
  <script>tinymce.init({ selector: 'textarea.richtext' });</script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">
    <?php include '../components/sidebar.php'; ?>
    <div class="content-wrapper p-4">
      <h2>Editar Seção "Sobre"</h2>
      <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>Texto</label>
          <textarea name="content" class="form-control richtext"><?= htmlspecialchars($about['content'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
          <label>Imagem</label><br>
          <?php if (!empty($about['image'])): ?>
            <img src="../<?= $about['image'] ?>" alt="Imagem atual" style="max-width:150px"><br>
          <?php endif; ?>
          <input type="file" name="image" class="form-control">
        </div>
        <button class="btn btn-primary">Salvar</button>
      </form>
    </div>
  </div>
</body>
</html>
