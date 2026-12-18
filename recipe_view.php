<?php
require 'config.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT r.*, c.name AS category_name, u.name AS author
     FROM recipes r
     JOIN categories c ON c.id = r.category_id
     JOIN users u ON u.id = r.user_id
     WHERE r.id = ?"
);
$stmt->execute([$id]);
$recipe = $stmt->fetch();

if (!$recipe) {
    die('Рецепт не найден.');
}

$isOwner = ((int)$recipe['user_id'] === (int)$_SESSION['user_id']);

// Удаление рецепта
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete']) && $isOwner) {
    $del = $pdo->prepare("DELETE FROM recipes WHERE id=? AND user_id=?");
    $del->execute([$id, $_SESSION['user_id']]);

    header('Location: index.php');
    exit;
}

// Разбиваем ингредиенты на строки
$lines = preg_split('/\r\n|\r|\n/', $recipe['ingredients']);

require 'header.php';
?>

<article class="recipe-detail">
    <div class="category"><?= e($recipe['category_name']) ?></div>
    <h1><?= e($recipe['title']) ?></h1>
    <p class="muted">Автор: <?= e($recipe['author']) ?></p>

    <?php if ($recipe['description']): ?>
        <p><?= nl2br(e($recipe['description'])) ?></p>
    <?php endif; ?>

    <h2>Ингредиенты</h2>
    <ul>
        <?php foreach ($lines as $line): ?>
            <?php if (trim($line) !== ''): ?>
                <li><?= e($line) ?></li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>

    <h2>Приготовление</h2>
    <p class="instructions"><?= nl2br(e($recipe['instructions'])) ?></p>

    <?php if ($isOwner): ?>
        <a class="button secondary" href="recipe_form.php?id=<?= $recipe['id'] ?>">Изменить</a>

        <form method="post" class="inline-form" onsubmit="return confirm('Удалить этот рецепт?')">
            <button class="danger" type="submit" name="delete" value="1">Удалить</button>
        </form>
    <?php endif; ?>
</article>

<?php require 'footer.php'; ?>