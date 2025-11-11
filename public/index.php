<?php
// public/index.php
session_start();
require_once __DIR__ . '/../src/PessoaRepository.php';

// CSRF token (didático)
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
$csrf = $_SESSION['csrf'];

$repo = new PessoaRepository();
$action = $_GET['action'] ?? 'list';
$msg = '';

// Handle POST actions: create / update / delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // basic CSRF check
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        die('Token CSRF inválido');
    }

    if (isset($_POST['create'])) {
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if ($nome !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $repo->create(new Pessoa(null, $nome, $email));
            header('Location: index.php'); exit;
        } else {
            $msg = 'Preencha nome e e-mail válido.';
        }
    } elseif (isset($_POST['update'])) {
        $id = (int)($_POST['id'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if ($id > 0 && $nome !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $p = new Pessoa($id, $nome, $email);
            $repo->update($p);
            header('Location: index.php'); exit;
        } else {
            $msg = 'Dados inválidos para atualizar.';
        }
    } elseif (isset($_POST['delete'])) {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $repo->delete($id);
            header('Location: index.php'); exit;
        } else {
            $msg = 'ID inválido para excluir.';
        }
    }
}

// Helpers didáticos
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// UI simples com Bootstrap CDN
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>CRUD Exemplo</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
      <a class="navbar-brand" href="index.php">CRUD Exemplo</a>
      <div>
        <a class="btn btn-sm btn-light" href="index.php?action=list">Listar</a>
        <a class="btn btn-sm btn-success" href="index.php?action=create">Criar</a>
      </div>
    </div>
  </nav>

  <div class="container">
    <?php if ($msg): ?>
      <div class="alert alert-warning"><?= e($msg) ?></div>
    <?php endif; ?>

    <?php if ($action === 'list'): 
      $pessoas = $repo->all();
    ?>
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Pessoas</h5>
          <?php if (count($pessoas) === 0): ?>
            <p class="text-muted">Nenhum registro.</p>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-sm table-striped">
                <thead><tr><th>ID</th><th>Nome</th><th>Email</th><th></th></tr></thead>
                <tbody>
                  <?php foreach ($pessoas as $p): ?>
                    <tr>
                      <td><?= e($p->id) ?></td>
                      <td><?= e($p->nome) ?></td>
                      <td><?= e($p->email) ?></td>
                      <td class="text-end">
                        <a class="btn btn-sm btn-primary" href="index.php?action=edit&id=<?= e($p->id) ?>">Editar</a>
                        <form style="display:inline" method="post" onsubmit="return confirm('Excluir?');">
                          <input type="hidden" name="csrf" value="<?= $csrf ?>">
                          <input type="hidden" name="id" value="<?= e($p->id) ?>">
                          <button name="delete" class="btn btn-sm btn-outline-danger">Excluir</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>

    <?php elseif ($action === 'create'): ?>
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Criar Pessoa</h5>
          <form method="post" class="row g-3">
            <input type="hidden" name="csrf" value="<?= $csrf ?>">
            <div class="col-md-6">
              <label class="form-label">Nome</label>
              <input name="nome" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input name="email" type="email" class="form-control" required>
            </div>
            <div class="col-12">
              <button name="create" class="btn btn-success">Salvar</button>
              <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
            </div>
          </form>
        </div>
      </div>

<?php elseif ($action === 'edit'): ?>
  <?php
    $id = (int)($_GET['id'] ?? 0);
    $p = $repo->find($id);
  ?>

  <?php if (!$p): ?>
      <div class="alert alert-danger">Registro não encontrado.</div>
  <?php else: ?>

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Editar Pessoa #<?= e($p->id) ?></h5>
          <form method="post" class="row g-3">
            <input type="hidden" name="csrf" value="<?= $csrf ?>">
            <input type="hidden" name="id" value="<?= e($p->id) ?>">
            <div class="col-md-6">
              <label class="form-label">Nome</label>
              <input name="nome" class="form-control" required value="<?= e($p->nome) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input name="email" type="email" class="form-control" required value="<?= e($p->email) ?>">
            </div>
            <div class="col-12">
              <button name="update" class="btn btn-primary">Atualizar</button>
              <a class="btn btn-outline-secondary" href="index.php">Cancelar</a>
            </div>
          </form>
        </div>
      </div>

  <?php endif; ?>
<?php endif; ?>

