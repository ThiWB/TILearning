<?php
require_once __DIR__ . '/init.php';
include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Bem-vindo ao TILearning</h2>
    <p>Plataforma de cursos online focada em Tecnologia da Informação.</p>
    <p>Explore cursos, acompanhe seu progresso e emita certificados digitais.</p>
    <p>
        <a href="<?php echo base_url('courses.php'); ?>" class="btn-primary">Ver Catálogo de Cursos</a>
        <?php if (!is_logged_in()): ?>
            <a href="<?php echo base_url('register.php'); ?>" class="btn-primary">Criar Minha Conta</a>
        <?php endif; ?>
    </p>
</div>
<?php
include __DIR__ . '/includes/footer.php';
