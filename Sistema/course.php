<?php
require_once __DIR__ . '/init.php';
$pdo = getPDO();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT c.*, u.name as instructor_name FROM courses c 
                       LEFT JOIN users u ON u.id = c.created_by
                       WHERE c.id = ? AND c.is_active = 1');
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
    flash('error', 'Curso não encontrado.');
    redirect('courses.php');
}

$lessonsStmt = $pdo->prepare('SELECT * FROM lessons WHERE course_id = ? ORDER BY sort_order ASC, id ASC');
$lessonsStmt->execute([$id]);
$lessons = $lessonsStmt->fetchAll();

$enrollment = null;
if (is_logged_in()) {
    $enrollment = user_is_enrolled(current_user()['id'], $id);
}

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2><?php echo e($course['title']); ?></h2>
    <p><strong>Instrutor:</strong> <?php echo e($course['instructor_name'] ?? 'N/D'); ?></p>
    <p><strong>Nível:</strong> <?php echo e($course['level']); ?> |
       <strong>Categoria:</strong> <?php echo e($course['category']); ?></p>
    <p>
    <p><?php echo nl2br(e($course['description'])); ?></p>

    <?php if (!$enrollment): ?>
        <?php if (is_logged_in()): ?>
            <p><a href="<?php echo base_url('buy_course.php?id=' . $course['id']); ?>" class="btn-primary">Comprar Curso</a></p>
        <?php else: ?>
            <p>Você precisa estar logado para comprar este curso.
               <a href="<?php echo base_url('login.php'); ?>">Entrar</a> ou
               <a href="<?php echo base_url('register.php'); ?>">Criar Conta</a>.</p>
        <?php endif; ?>
    <?php else: ?>
        <p><span class="badge success">Curso liberado</span></p>
    <?php endif; ?>

    <h3>Conteúdo Programático</h3>
    <?php if (!$lessons): ?>
        <p>Aulas ainda não cadastradas.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($lessons as $lesson): ?>
                <li>
                    <?php echo e($lesson['title']); ?>
                    <?php if ($enrollment): ?>
                        - <a href="<?php echo base_url('lesson.php?id=' . $lesson['id']); ?>">Assistir</a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
