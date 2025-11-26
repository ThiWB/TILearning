<?php
require_once __DIR__ . '/init.php';
require_login();
$pdo = getPDO();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ? AND is_active = 1');
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
    flash('error', 'Curso não encontrado.');
    redirect('courses.php');
}

$enrollment = user_is_enrolled(current_user()['id'], $id);
if ($enrollment) {
    flash('success', 'Você já possui este curso liberado.');
    redirect('course.php?id=' . $id);
}

// Simulação de pagamento aprovado
$stmt = $pdo->prepare('INSERT INTO enrollments (user_id, course_id, enrolled_at, status) VALUES (?, ?, NOW(), "ativo")');
$stmt->execute([current_user()['id'], $id]);

flash('success', 'Compra registrada com sucesso! Curso liberado na sua conta.');
redirect('course.php?id=' . $id);
