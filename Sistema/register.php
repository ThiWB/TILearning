<?php
require_once __DIR__ . '/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        flash('error', 'Preencha todos os campos.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'E-mail inválido.');
    } elseif ($password !== $confirm) {
        flash('error', 'As senhas não conferem.');
    } else {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            flash('error', 'E-mail já está cadastrado.');
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())');
            $stmt->execute([$name, $email, $hash, 'student']);
            flash('success', 'Conta criada com sucesso. Faça login.');
            redirect('login.php');
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Criar Conta</h2>
    <form method="post">
        <div class="form-group">
            <label>Nome</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>E-mail</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Senha</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Confirmar Senha</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn-primary">Registrar</button>
    </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
