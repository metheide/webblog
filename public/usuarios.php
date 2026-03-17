<?php
session_start();
if (($_SESSION['usuario_papel'] ?? '') !== 'admin') die("Acesso negado.");
require_once '../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['id_user'] != $_SESSION['usuario_id']) {
        $pdo->prepare("UPDATE usuarios SET papel = ? WHERE id = ?")->execute([$_POST['papel'], $_POST['id_user']]);
    }
}
$users = $pdo->query("SELECT * FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);
include '../components/header.php'; include '../components/navbar.php';
?>
<div class="container">
    <h3>Gestão de Usuários</h3>
    <table class="table">
        <?php foreach($users as $u): ?>
            <tr><td><?= $u['email'] ?></td><td><?= $u['papel'] ?></td><td>
                <?php if($u['id'] != $_SESSION['usuario_id']): ?>
                    <form method="POST"><input type="hidden" name="id_user" value="<?= $u['id'] ?>">
                    <select name="papel" onchange="this.form.submit()">
                        <option value="user" <?= $u['papel']=='user'?'selected':'' ?>>User</option>
                        <option value="mod" <?= $u['papel']=='mod'?'selected':'' ?>>Mod</option>
                        <option value="admin" <?= $u['papel']=='admin'?'selected':'' ?>>Admin</option>
                    </select></form>
                <?php endif; ?>
            </td></tr>
        <?php endforeach; ?>
    </table>
</div>
<?php include '../components/footer.php'; ?>