<?php
require 'config.php';
require_login();

$categories = [];
$res = $conn->query("SELECT * FROM categories ORDER BY id");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $categories[] = $row;
    }
    $res->free();
}

$search     = trim($_GET['q'] ?? '');
$categoryId = (int)($_GET['category'] ?? 0);

$sql    = "SELECT r.*, c.name AS category_name, u.name AS author
           FROM recipes r
           JOIN categories c ON c.id = r.category_id
           JOIN users u ON u.id = r.user_id
           WHERE 1=1";
$params = [];
$types  = '';

if ($search !== '') {
    $sql .= " AND r.title LIKE ?";
    $params[] = "%$search%";
    $types   .= 's';
}

if ($categoryId > 0) {
    $sql .= " AND r.category_id = ?";
    $params[] = $categoryId;
    $types   .= 'i';
}

$sql .= " ORDER BY r.created_at DESC";

$recipes = [];
$stmt = $conn->prepare($sql);
if ($stmt) {
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $recipes[] = $row;
    }
    $stmt->close();
}

require 'header.php';
?>

<h1>Все рецепты</h1>

<form class="search-form" method="get">
    <input type="text" name="q" placeholder="Поиск по названию рецепта" value="<?= e($search) ?>">

    <select name="category">
        <option value="0">Все категории</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $categoryId === (int)$cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Найти</button>
    <a class="button secondary" href="index.php">Сбросить</a>
</form>

<?php if (!$recipes): ?>

    <div class="empty">
        Рецепты не найдены. Попробуйте изменить запрос или добавьте первый рецепт.
    </div>

<?php else: ?>

    <div class="recipe-grid">
        <?php foreach ($recipes as $recipe): ?>
            <article class="recipe-card">
                <div class="category"><?= e($recipe['category_name']) ?></div>

                <h2>
                    <a href="recipe_view.php?id=<?= $recipe['id'] ?>">
                        <?= e($recipe['title']) ?>
                    </a>
                </h2>

                <p><?= e(mb_strimwidth($recipe['description'], 0, 130, '...')) ?></p>

                <small>Автор: <?= e($recipe['author']) ?></small>

                <a class="button" href="recipe_view.php?id=<?= $recipe['id'] ?>">
                    Открыть рецепт
                </a>
            </article>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

<?php require 'footer.php'; ?>