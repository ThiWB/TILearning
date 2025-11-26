<?php
require_once __DIR__ . '/../init.php';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>TILearning - Plataforma de Cursos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">
</head>
<body>
<header class="topbar">
    <div class="container">
        <h1 class="logo"><a href="<?php echo base_url('index.php'); ?>">TILearning</a></h1>
        <nav class="menu">
            <a href="<?php echo base_url('courses.php'); ?>">Cursos</a>
            <?php if ($user): ?>
                <a href="<?php echo base_url('my_courses.php'); ?>">Meus Cursos</a>
                <?php if ($user['role'] === 'instructor'): ?>
                    <a href="<?php echo base_url('instructor_dashboard.php'); ?>">Área do Instrutor</a>
                <?php endif; ?>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="<?php echo base_url('admin_dashboard.php'); ?>">Admin</a>
                <?php endif; ?>
                <span class="user-info">Olá, <?php echo e($user['name']); ?> (<?php echo e($user['role']); ?>)</span>
                <a href="<?php echo base_url('logout.php'); ?>" class="btn btn-secondary">Sair</a>
            <?php else: ?>
                <a href="<?php echo base_url('login.php'); ?>">Entrar</a>
                <a href="<?php echo base_url('register.php'); ?>" class="btn">Criar Conta</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($msg = flash('success')): ?>
    <div class="alert success"><?php echo e($msg); ?></div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
    <div class="alert error"><?php echo e($msg); ?></div>
<?php endif; ?>
