<?php
require_once __DIR__ . '/init.php';
require_login();
require_role(['instructor','admin']);
$pdo = getPDO();

$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$course = null;

if ($course_id) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();
    if (!$course) {
        flash('error', 'Curso não encontrado.');
        redirect('instructor_dashboard.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $level = $_POST['level'] ?? 'iniciante';
    $price = (float)($_POST['price'] ?? 0);

    if ($title === '' || $description === '') {
        flash('error', 'Título e descrição são obrigatórios.');
    } else {
        if ($course) {
            $stmt = $pdo->prepare('UPDATE courses SET title=?, description=?, category=?, level=?, price=? WHERE id=?');
            $stmt->execute([$title, $description, $category, $level, $price, $course_id]);
            flash('success', 'Curso atualizado com sucesso.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO courses (title, description, category, level, price, created_by, created_at, is_active) 
                                   VALUES (?, ?, ?, ?, ?, ?, NOW(), 1)');
            $stmt->execute([$title, $description, $category, $level, $price, current_user()['id']]);
            $course_id = $pdo->lastInsertId();
            flash('success', 'Curso criado com sucesso.');
        }
        redirect('instructor_course_edit.php?id=' . $course_id);
    }
}

// Gerenciamento de aulas
if ($course_id && isset($_POST['lesson_action'])) {
    if ($_POST['lesson_action'] === 'add') {
        $l_title = trim($_POST['lesson_title'] ?? '');
        $l_video = trim($_POST['lesson_video_url'] ?? '');
        $l_content = trim($_POST['lesson_content'] ?? '');
        if ($l_title !== '') {
            $stmt = $pdo->prepare('INSERT INTO lessons (course_id, title, video_url, content, sort_order) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$course_id, $l_title, $l_video, $l_content, (int)($_POST['lesson_sort_order'] ?? 0)]);
            flash('success', 'Aula adicionada.');
        }
    } elseif ($_POST['lesson_action'] === 'delete') {
        $lesson_id = (int)($_POST['lesson_id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM lessons WHERE id = ? AND course_id = ?');
        $stmt->execute([$lesson_id, $course_id]);
        flash('success', 'Aula removida.');
    }
    redirect('instructor_course_edit.php?id=' . $course_id);
}

$lessons = [];
if ($course_id) {
    $ls = $pdo->prepare('SELECT * FROM lessons WHERE course_id = ? ORDER BY sort_order ASC, id ASC');
    $ls->execute([$course_id]);
    $lessons = $ls->fetchAll();
}

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2><?php echo $course ? 'Editar Curso' : 'Criar Curso'; ?></h2>
    <form method="post">
        <div class="form-group">
            <label>Título</label>
            <input type="text" name="title" value="<?php echo e($course['title'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label>Descrição</label>
            <textarea name="description" rows="5" required><?php echo e($course['description'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label>Categoria</label>
            <input type="text" name="category" value="<?php echo e($course['category'] ?? 'Programação'); ?>">
        </div>
        <div class="form-group">
            <label>Nível</label>
            <select name="level">
                <?php
                $cur = $course['level'] ?? 'iniciante';
                ?>
                <option value="iniciante" <?php echo $cur==='iniciante'?'selected':''; ?>>Iniciante</option>
                <option value="intermediario" <?php echo $cur==='intermediario'?'selected':''; ?>>Intermediário</option>
                <option value="avancado" <?php echo $cur==='avancado'?'selected':''; ?>>Avançado</option>
            </select>
        </div>
        <div class="form-group">
        </div>
        <button type="submit" class="btn-primary">Salvar Curso</button>
    </form>
</div>

<?php if ($course_id): ?>
<div class="card">
    <h3>Aulas do Curso</h3>
    <form method="post" style="margin-bottom:15px;">
        <input type="hidden" name="lesson_action" value="add">
        <div class="form-group">
            <label>Título da Aula</label>
            <input type="text" name="lesson_title" required>
        </div>
        <div class="form-group">
            <label>URL do Vídeo (YouTube embed ou outro)</label>
            <input type="text" name="lesson_video_url" placeholder="https://www.youtube.com/embed/...">
        </div>
        <div class="form-group">
            <label>Conteúdo (texto, links, instruções)</label>
            <textarea name="lesson_content" rows="4"></textarea>
        </div>
        <div class="form-group">
            <label>Ordem</label>
            <input type="number" name="lesson_sort_order" value="0">
        </div>
        <button type="submit" class="btn-primary btn-small">Adicionar Aula</button>
    </form>

    <?php if (!$lessons): ?>
        <p>Nenhuma aula cadastrada.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Ordem</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($lessons as $l): ?>
                <tr>
                    <td><?php echo $l['id']; ?></td>
                    <td><?php echo e($l['title']); ?></td>
                    <td><?php echo $l['sort_order']; ?></td>
                    <td>
                        <form method="post" style="display:inline-block;">
                            <input type="hidden" name="lesson_action" value="delete">
                            <input type="hidden" name="lesson_id" value="<?php echo $l['id']; ?>">
                            <button type="submit" class="btn-small btn-danger" onclick="return confirm('Remover aula?');">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
