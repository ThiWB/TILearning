<?php
require_once __DIR__ . '/init.php';
require_login();
$pdo = getPDO();

$stmt = $pdo->prepare('SELECT e.*, c.title, c.level, c.category 
                       FROM enrollments e
                       INNER JOIN courses c ON c.id = e.course_id
                       WHERE e.user_id = ?
                       ORDER BY e.enrolled_at DESC');
$stmt->execute([current_user()['id']]);
$courses = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Meus Cursos</h2>
    <?php if (!$courses): ?>
        <p>Você ainda não possui cursos. <a href="<?php echo base_url('courses.php'); ?>">Ver catálogo</a>.</p>
    <?php else: ?>
        <?php foreach ($courses as $course): ?>
            <div class="card">
                <h3><?php echo e($course['title']); ?></h3>
                <p><strong>Nível:</strong> <?php echo e($course['level']); ?> |
                   <strong>Categoria:</strong> <?php echo e($course['category']); ?></p>
                <p><strong>Status:</strong> <?php echo e($course['status']); ?></p>
                <p>
                    <a href="<?php echo base_url('course.php?id=' . $course['course_id']); ?>" class="btn-primary btn-small">Ir para o curso</a>
                    <a href="<?php echo base_url('certificate.php?enrollment_id=' . $course['id']); ?>" class="btn-small">Certificado</a>
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
