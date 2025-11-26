<?php
require_once __DIR__ . '/init.php';
$pdo = getPDO();

$search = trim($_GET['q'] ?? '');
$level = trim($_GET['level'] ?? '');

$sql = 'SELECT c.*, u.name as instructor_name FROM courses c 
        LEFT JOIN users u ON u.id = c.created_by
        WHERE c.is_active = 1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (c.title LIKE ? OR c.description LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

if ($level !== '') {
    $sql .= ' AND c.level = ?';
    $params[] = $level;
}

$sql .= ' ORDER BY c.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$courses = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Catálogo de Cursos</h2>
    <form method="get" style="margin-bottom: 15px;">
        <div class="form-group">
            <label>Busca por título ou descrição</label>
            <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Ex: PHP, Segurança, DevOps...">
        </div>
        <div class="form-group">
            <label>Nível</label>
            <select name="level">
                <option value="">Todos</option>
                <option value="iniciante" <?php echo $level==='iniciante'?'selected':''; ?>>Iniciante</option>
                <option value="intermediario" <?php echo $level==='intermediario'?'selected':''; ?>>Intermediário</option>
                <option value="avancado" <?php echo $level==='avancado'?'selected':''; ?>>Avançado</option>
            </select>
        </div>
        <button type="submit" class="btn-primary">Filtrar</button>
    </form>

    <?php if (!$courses): ?>
        <p>Nenhum curso encontrado.</p>
    <?php else: ?>
        <?php foreach ($courses as $course): ?>
            <div class="card">
                <h3><?php echo e($course['title']); ?></h3>
                <p><strong>Instrutor:</strong> <?php echo e($course['instructor_name'] ?? 'N/D'); ?></p>
                <p><strong>Nível:</strong> <?php echo e($course['level']); ?> |
                   <strong>Categoria:</strong> <?php echo e($course['category']); ?></p>
                <p><?php echo nl2br(e(substr($course['description'], 0, 200))); ?>...</p>
                <p>
                    <a href="<?php echo base_url('course.php?id=' . $course['id']); ?>" class="btn-primary btn-small">Ver Detalhes</a>
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
