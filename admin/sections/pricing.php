<?php
require_once __DIR__ . '/controllers/PricingController.php';

$controller = new PricingController($conn);
$plans = $controller->handleRequest();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Planos e Preços - Nutri+</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
  <script>tinymce.init({ selector: 'textarea.richtext' });</script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">
    <?php include '../components/sidebar.php'; ?>
    <div class="content-wrapper p-4">
      <h2>Planos e Preços</h2>

      <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>Ícone</label>
          <input type="text" name="icon" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Nome do Plano</label>
          <input type="text" name="plan_name" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Preço (R$)</label>
          <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Benefícios (um por linha)</label>
          <textarea name="benefits" class="form-control richtext"></textarea>
        </div>
        <div class="form-group">
          <label>Imagem / Ilustração</label>
          <input type="file" name="image" class="form-control">
        </div>
        <button name="add" class="btn btn-success">Adicionar</button>
      </form>

      <hr>
      <h4>Planos Cadastrados</h4>
      <table class="table table-bordered">
        <tr>
          <th>Plano</th>
          <th>Preço</th>
          <th>Imagem</th>
          <th>Ações</th>
        </tr>
        <?php foreach ($plans as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['plan_name']) ?></td>
            <td>R$ <?= number_format($p['price'], 2, ',', '.') ?></td>
            <td><?php if ($p['image']): ?><img src="../<?= $p['image'] ?>" style="max-width:100px"><?php endif; ?></td>
            <td><a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm">Excluir</a></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</body>
</html>
