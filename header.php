<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipes.com</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
    <a class="brand" href="index.php">Recipes.com</a>

    <nav>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="index.php">Рецепты</a>
            <a href="recipe_form.php">Добавить рецепт</a>
            <a href="shopping.php">Список покупок</a>
            <span class="hello"><?= e($_SESSION['user_name'] ?? '') ?></span>
            <a href="logout.php">Выйти</a>
        <?php else: ?>
            <a href="login.php">Войти</a>
            <a href="register.php">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">