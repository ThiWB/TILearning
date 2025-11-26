<?php
require_once __DIR__ . '/init.php';
require_login();
require_role(['instructor','admin']);
$pdo = getPDO();

$stmt = $pdo->prepare('SELECT c.*, COUNT(e.id) as total_students 
                       FROM courses c
                       LEFT JOIN enrollments e ON e.course_id = c.id
                       WHERE c.created_by = ?
                       GROUP BY c.id
                       ORDER BY c.created_at DESC');
$stmt->execute([current_user()['id']]);
$courses = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Área do Instrutor</h2>
    <p>
        <a href="<?php echo base_url('instructor_course_edit.php'); ?>" class="btn-primary btn-small">Criar novo curso</a>
    </p>
    <?php if (!$courses): ?>
        <p>Você ainda não criou cursos.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Alunos</th>
                    <th>Ativo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($courses as $c): ?>
                <tr>
                    <td><?php echo $c['id']; ?></td>
                    <td><?php echo e($c['title']); ?></td>
                    <td><?php echo $c['total_students']; ?></td>
                    <td><?php echo $c['is_active'] ? 'Sim' : 'Não'; ?></td>
                    <td>
                        <a href="<?php echo base_url('instructor_course_edit.php?id=' . $c['id']); ?>" class="btn-small">Editar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
