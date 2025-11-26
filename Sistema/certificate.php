<?php
require_once __DIR__ . '/init.php';
require_login();
$pdo = getPDO();

$enrollment_id = (int)($_GET['enrollment_id'] ?? 0);
$stmt = $pdo->prepare('SELECT e.*, c.title, c.id AS course_id, u.name as student_name 
                       FROM enrollments e
                       INNER JOIN courses c ON c.id = e.course_id
                       INNER JOIN users u ON u.id = e.user_id
                       WHERE e.id = ? AND e.user_id = ?');
$stmt->execute([$enrollment_id, current_user()['id']]);
$enrollment = $stmt->fetch();

if (!$enrollment) {
    flash('error', 'Matrícula não encontrada.');
    redirect('my_courses.php');
}

// verifica se todas as aulas possuem progresso (simplificado)
$lessonsStmt = $pdo->prepare('SELECT id FROM lessons WHERE course_id = ?');
$lessonsStmt->execute([$enrollment['course_id']]);
$lessons = $lessonsStmt->fetchAll();

$completedAll = true;
foreach ($lessons as $l) {
    $pStmt = $pdo->prepare('SELECT completed FROM progress WHERE enrollment_id = ? AND lesson_id = ?');
    $pStmt->execute([$enrollment['id'], $l['id']]);
    $p = $pStmt->fetch();
    if (!$p || !$p['completed']) {
        $completedAll = false;
        break;
    }
}

if (!$lessons) {
    $completedAll = false; // não gera certificado se curso não tiver aulas
}

if (!$completedAll) {
    flash('error', 'Para emitir o certificado é necessário concluir todas as aulas do curso.');
    redirect('my_courses.php');
}

// gera/recupera certificado
$certStmt = $pdo->prepare('SELECT * FROM certificates WHERE enrollment_id = ?');
$certStmt->execute([$enrollment['id']]);
$cert = $certStmt->fetch();

if (!$cert) {
    $code = bin2hex(random_bytes(8));
    $insert = $pdo->prepare('INSERT INTO certificates (enrollment_id, certificate_code, issued_at) VALUES (?, ?, NOW())');
    $insert->execute([$enrollment['id'], $code]);
    $certStmt->execute([$enrollment['id']]);
    $cert = $certStmt->fetch();
}

$verifyUrl = base_url('verify_certificate.php?code=' . urlencode($cert['certificate_code']));
$qrSrc = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($verifyUrl);

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Certificado de Conclusão</h2>
    <p><strong>Aluno:</strong> <?php echo e($enrollment['student_name']); ?></p>
    <p><strong>Curso:</strong> <?php echo e($enrollment['title']); ?></p>
    <p><strong>Emitido em:</strong> <?php echo date('d/m/Y H:i', strtotime($cert['issued_at'])); ?></p>
    <p><strong>Código do Certificado:</strong> <?php echo e($cert['certificate_code']); ?></p>
    <p><strong>Validação:</strong> A autenticidade deste certificado pode ser conferida em:
        <br><a href="<?php echo e($verifyUrl); ?>"><?php echo e($verifyUrl); ?></a>
    </p>
    <p><strong>QR Code para validação:</strong></p>
    <img src="<?php echo e($qrSrc); ?>" alt="QR Code de validação do certificado">
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
