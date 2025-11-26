<?php
require_once __DIR__ . '/init.php';
require_login();
$pdo = getPDO();

$lesson_id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT l.*, c.title AS course_title, c.id AS course_id 
                       FROM lessons l
                       INNER JOIN courses c ON c.id = l.course_id
                       WHERE l.id = ?');
$stmt->execute([$lesson_id]);
$lesson = $stmt->fetch();

if (!$lesson) {
    flash('error', 'Aula não encontrada.');
    redirect('courses.php');
}

$enrollment = user_is_enrolled(current_user()['id'], $lesson['course_id']);
if (!$enrollment) {
    flash('error', 'Você não possui acesso a este curso.');
    redirect('course.php?id=' . $lesson['course_id']);
}

// registra progresso (marcar como concluído ao abrir)
$progressStmt = $pdo->prepare('SELECT id FROM progress WHERE enrollment_id = ? AND lesson_id = ?');
$progressStmt->execute([$enrollment['id'], $lesson_id]);
$progress = $progressStmt->fetch();

if (!$progress) {
    $insert = $pdo->prepare('INSERT INTO progress (enrollment_id, lesson_id, completed, completed_at) VALUES (?, ?, 1, NOW())');
    $insert->execute([$enrollment['id'], $lesson_id]);
}

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2><?php echo e($lesson['course_title']); ?> - Aula</h2>
    <h3><?php echo e($lesson['title']); ?></h3>

    <?php if ($lesson['video_url']): ?>
        <div style="margin-bottom:15px;">
            <p><strong>Vídeo:</strong></p>
            <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;">
                <iframe src="<?php echo e($lesson['video_url']); ?>" frameborder="0" allowfullscreen
                        style="position:absolute;top:0;left:0;width:100%;height:100%;"></iframe>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($lesson['content']): ?>
        <h4>Conteúdo</h4>
        <p><?php echo nl2br(e($lesson['content'])); ?></p>
    <?php endif; ?>

    <p style="margin-top:15px;">
        <a href="<?php echo base_url('course.php?id=' . $lesson['course_id']); ?>">Voltar para o curso</a>
    </p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
