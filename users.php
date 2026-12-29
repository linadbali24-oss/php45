<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/layout.php';
$admin = require_admin($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
csrf_check();

$userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
 $nextActive = filter_input(INPUT_POST, 'is_active', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => 1],
    ]);

    if (!$userId || $nextActive === null || $nextActive === false) {
        flash('danger', 'Paramètres invalides.');
        redirect('/admin/users.php');
    }

    if ($userId === (int) $admin['id']) {
    flash('warning', 'Vous ne pouvez pas modifier votre propre compte.');
    redirect('/admin/users.php');
    }
    $stmt = $pdo->prepare('UPDATE users SET is_active = ? WHERE id = ?');
    $stmt->execute([$nextActive, $userId]);
    flash('success', $nextActive === 1 ? 'Compte réactivé.' : 'Compte désactivé.');
    redirect('/admin/users.php');
}

$users = $pdo->query(
'SELECT id, full_name, email, roles_json, is_active, created_at FROM users ORDER BY id ASC'
)->fetchAll();

render_header('Gestion des utilisateurs', $admin);
?>
<main class="container py-4">
  <h1 class="h4 mb-3">Gestion des comptes utilisateurs</h1>
  <div class="table-responsive">
  <table class="table table-bordered table-striped align-middle">
      <thead>
        <tr>
          <th>Nom</th>
          <th>Email</th>
          <th>Rôle</th>
          <th>Statut</th>
          <th>Créé le</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <?php
            $uid = (int) $u['id'];
            $active = (int) $u['is_active'] === 1;
            $roles = json_decode((string) $u['roles_json'], true);
            $roleLabel = is_array($roles) && $roles !== [] ? implode(', ', $roles) : (string) $u['roles_json'];
          ?>
          <tr>
            <td><?= e($u['full_name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><span class="badge bg-secondary"><?= e($roleLabel) ?></span></td>
            <td>
              <span class="badge <?= $active ? 'bg-success' : 'bg-danger' ?>">
                <?= $active ? 'Actif' : 'Désactivé' ?>
              </span>
            </td>
            <td><?= e($u['created_at']) ?></td>
            <td>
 <?php if ($uid !== (int) $admin['id']): ?>
            <form method="post" class="d-inline">
             <?= csrf_field() ?>
             <input type="hidden" name="user_id" value="<?= $uid ?>">
            <input type="hidden" name="is_active" value="<?= $active ? 0 : 1 ?>">
            <button class="btn btn-sm <?= $active ? 'btn-outline-danger' : 'btn-outline-success' ?>">
             <?= $active ? 'Désactiver' : 'Activer' ?>
        </button>
        </form>
 <?php else: ?>
<span class="text-muted small">Votre compte</span>
<?php endif; ?>
     </td>
     </tr>
<?php endforeach; ?>
    </tbody>
</table>
  </div>
</main>
<?php render_footer(); ?>