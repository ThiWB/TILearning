<?php
require_once __DIR__ . '/init.php';
require_login();
require_role('admin');
$pdo = getPDO();

// Ativar/desativar curso
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $pdo->prepare('UPDATE courses SET is_active = 1 - is_active WHERE id = ?')->execute([$id]);
    flash('success', 'Status do curso atualizado.');
    redirect('admin_courses.php');
}

$stmt = $pdo->prepare('SELECT c.*, u.name as instructor_name FROM courses c 
                       LEFT JOIN users u ON u.id = c.created_by
                       ORDER BY c.created_at DESC');
$stmt->execute();
$courses = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Gerenciar Cursos</h2>
    <p>
        <a href="<?php echo base_url('instructor_course_edit.php'); ?>" class="btn-primary btn-small">Criar novo curso</a>
    </p>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Instrutor</th>
                <th>Nível</th>
                <th>Ativo</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($courses as $c): ?>
            <tr>
                <td><?php echo $c['id']; ?></td>
                <td><?php echo e($c['title']); ?></td>
                <td><?php echo e($c['instructor_name']); ?></td>
                <td><?php echo e($c['level']); ?></td>
                <td><?php echo $c['is_active'] ? 'Sim' : 'Não'; ?></td>
                <td>
                    <a href="<?php echo base_url('instructor_course_edit.php?id=' . $c['id']); ?>" class="btn-small">Editar</a>
                    <a href="<?php echo base_url('admin_courses.php?toggle=' . $c['id']); ?>" class="btn-small">
                        <?php echo $c['is_active'] ? 'Desativar' : 'Ativar'; ?>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
