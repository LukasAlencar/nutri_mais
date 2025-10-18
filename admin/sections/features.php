<?php
require_once __DIR__ . '/controllers/FeaturesController.php';

$controller = new FeaturesController($conn);
$features = $controller->handleRequest();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Funcionalidades - Nutri+</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
  <script>tinymce.init({ selector: 'textarea.richtext' });</script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">
    <?php include '../components/sidebar.php'; ?>
    <div class="content-wrapper p-4">
      <h2>Funcionalidades / Benefícios</h2>

      <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>Ícone (ex: fa-heart)</label>
          <input type="text" name="icon" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Título</label>
          <input type="text" name="title" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Descrição</label>
          <textarea name="description" class="form-control richtext"></textarea>
        </div>
        <div class="form-group">
          <label>Imagem de Apoio</label>
          <input type="file" name="image" class="form-control">
        </div>
        <button name="add" class="btn btn-success">Adicionar</button>
      </form>

      <hr>
      <h4>Itens Cadastrados</h4>
      <table class="table table-bordered">
        <tr>
          <th>Ícone</th>
          <th>Título</th>
          <th>Imagem</th>
          <th>Ações</th>
        </tr>
        <?php foreach ($features as $f): ?>
          <tr>
            <td><i class="fa <?= htmlspecialchars($f['icon']) ?>"></i> <?= htmlspecialchars($f['icon']) ?></td>
            <td><?= htmlspecialchars($f['title']) ?></td>
            <td><?php if ($f['image']): ?><img src="../<?= $f['image'] ?>" style="max-width:100px"><?php endif; ?></td>
            <td><a href="?delete=<?= $f['id'] ?>" class="btn btn-danger btn-sm">Excluir</a></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</body>
</html>
