<?php
require_once __DIR__ . '/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        flash('error', 'Informe e-mail e senha.');
    } else {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            flash('success', 'Login realizado com sucesso.');
            redirect('index.php');
        } else {
            flash('error', 'Credenciais inválidas.');
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h2>Entrar</h2>
    <form method="post">
        <div class="form-group">
            <label>E-mail</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Senha</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn-primary">Entrar</button>
    </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
