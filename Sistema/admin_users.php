<?php
require_once __DIR__ . '/init.php';
require_login();
require_role('admin');
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int)($_POST['user_id'] ?? 0);
    $role = $_POST['role'] ?? 'student';
    if (in_array($role, ['student','instructor','admin'], true)) {
        $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
        $stmt->execute([$role, $user_id]);
        flash('success', 'Perfil do usuário atualizado.');
    }
    redirect('admin_users.php');
}

$stmt = $pdo->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Gerenciar Usuários</h2>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Perfil</th>
                <th>Criado em</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo e($u['name']); ?></td>
                <td><?php echo e($u['email']); ?></td>
                <td><?php echo e($u['role']); ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($u['created_at'])); ?></td>
                <td>
                    <form method="post" style="display:inline-block;">
                        <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                        <select name="role">
                            <option value="student" <?php echo $u['role']==='student'?'selected':''; ?>>Aluno</option>
                            <option value="instructor" <?php echo $u['role']==='instructor'?'selected':''; ?>>Instrutor</option>
                            <option value="admin" <?php echo $u['role']==='admin'?'selected':''; ?>>Admin</option>
                        </select>
                        <button type="submit" class="btn-small btn-primary">Salvar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
