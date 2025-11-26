<?php
require_once __DIR__ . '/init.php';
$pdo = getPDO();

$code = trim($_GET['code'] ?? '');
$cert = null;
if ($code !== '') {
    $stmt = $pdo->prepare('SELECT cert.*, u.name as student_name, c.title as course_title 
                           FROM certificates cert
                           INNER JOIN enrollments e ON e.id = cert.enrollment_id
                           INNER JOIN users u ON u.id = e.user_id
                           INNER JOIN courses c ON c.id = e.course_id
                           WHERE cert.certificate_code = ?');
    $stmt->execute([$code]);
    $cert = $stmt->fetch();
}

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Validação de Certificado</h2>
    <?php if (!$code): ?>
        <p>Código não informado.</p>
    <?php elseif (!$cert): ?>
        <p>Certificado não encontrado ou código inválido.</p>
    <?php else: ?>
        <p>Certificado <strong>VÁLIDO</strong>.</p>
        <p><strong>Aluno:</strong> <?php echo e($cert['student_name']); ?></p>
        <p><strong>Curso:</strong> <?php echo e($cert['course_title']); ?></p>
        <p><strong>Emitido em:</strong> <?php echo date('d/m/Y H:i', strtotime($cert['issued_at'])); ?></p>
        <p><strong>Código:</strong> <?php echo e($cert['certificate_code']); ?></p>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
