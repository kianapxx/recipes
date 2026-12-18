<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $fieldsEmpty = ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6);

    if ($fieldsEmpty) {
        $error = 'Заполните все поля. Пароль должен содержать не менее 6 символов.';
    } else {
        // Проверяем, занята ли почта
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'Пользователь с такой почтой уже зарегистрирован.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $password]);

            $_SESSION['user_id']   = (int)$pdo->lastInsertId();
            $_SESSION['user_name'] = $name;

            header('Location: index.php');
            exit;
        }
    }
}

require 'header.php';
?>

<section class="form-box">
    <h1>Регистрация</h1>

    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Имя</label>
        <input name="name" required value="<?= e($_POST['name'] ?? '') ?>">

        <label>Электронная почта</label>
        <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">

        <label>Пароль (не менее 6 символов)</label>
        <input type="password" name="password" required minlength="6">

        <button type="submit">Зарегистрироваться</button>
    </form>

    <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
</section>

<?php require 'footer.php'; ?>