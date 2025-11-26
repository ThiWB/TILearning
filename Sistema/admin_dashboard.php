<?php
require_once __DIR__ . '/init.php';
require_login();
require_role('admin');
$pdo = getPDO();

$usersCount = $pdo->query('SELECT COUNT(*) AS c FROM users')->fetch()['c'];
$coursesCount = $pdo->query('SELECT COUNT(*) AS c FROM courses')->fetch()['c'];
$enrollmentsCount = $pdo->query('SELECT COUNT(*) AS c FROM enrollments')->fetch()['c'];

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Painel do Administrador</h2>
    <p>Visão geral da plataforma.</p>
    <ul>
        <li>Total de usuários: <strong><?php echo $usersCount; ?></strong></li>
        <li>Total de cursos: <strong><?php echo $coursesCount; ?></strong></li>
        <li>Total de matrículas: <strong><?php echo $enrollmentsCount; ?></strong></li>
    </ul>
    <p style="margin-top:10px;">
        <a href="<?php echo base_url('admin_users.php'); ?>" class="btn-primary btn-small">Gerenciar Usuários</a>
        <a href="<?php echo base_url('admin_courses.php'); ?>" class="btn-primary btn-small">Gerenciar Cursos</a>
    </p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
