<?php
require 'config.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// Значения по умолчанию для нового рецепта
$recipe = [
    'title'        => '',
    'category_id'  => '',
    'description'  => '',
    'ingredients'  => '',
    'instructions' => '',
];

// Если редактируем — загружаем существующий
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $recipe = $stmt->fetch();

    if (!$recipe) {
        die('Рецепт не найден или у вас нет прав на его изменение.');
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipe = [
        'title'        => trim($_POST['title'] ?? ''),
        'category_id'  => (int)($_POST['category_id'] ?? 0),
        'description'  => trim($_POST['description'] ?? ''),
        'ingredients'  => trim($_POST['ingredients'] ?? ''),
        'instructions' => trim($_POST['instructions'] ?? ''),
    ];

    $requiredEmpty = (
        $recipe['title'] === '' ||
        !$recipe['category_id'] ||
        $recipe['ingredients'] === '' ||
        $recipe['instructions'] === ''
    );

    if ($requiredEmpty) {
        $error = 'Заполните название, категорию, ингредиенты и приготовление.';
    } else {
        if ($id) {
            $stmt = $pdo->prepare(
                "UPDATE recipes
                 SET title=?, category_id=?, description=?, ingredients=?, instructions=?
                 WHERE id=? AND user_id=?"
            );
            $stmt->execute([
                $recipe['title'], $recipe['category_id'], $recipe['description'],
                $recipe['ingredients'], $recipe['instructions'],
                $id, $_SESSION['user_id'],
            ]);
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO recipes (user_id, category_id, title, description, ingredients, instructions)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $_SESSION['user_id'], $recipe['category_id'], $recipe['title'],
                $recipe['description'], $recipe['ingredients'], $recipe['instructions'],
            ]);
        }

        $newId = $id ?: $pdo->lastInsertId();
        header('Location: recipe_view.php?id=' . $newId);
        exit;
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY id")->fetchAll();

require 'header.php';
?>

<section class="form-box wide">
    <h1><?= $id ? 'Изменить рецепт' : 'Добавить рецепт' ?></h1>

    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Название рецепта</label>
        <input name="title" required value="<?= e($recipe['title']) ?>">

        <label>Категория</label>
        <select name="category_id" required>
            <option value="">Выберите категорию</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= (int)$recipe['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Краткое описание</label>
        <textarea name="description" rows="3"><?= e($recipe['description']) ?></textarea>

        <label>Ингредиенты (каждый с новой строки)</label>
        <textarea name="ingredients" rows="6" required><?= e($recipe['ingredients']) ?></textarea>

        <label>Приготовление</label>
        <textarea name="instructions" rows="7" required><?= e($recipe['instructions']) ?></textarea>

        <button type="submit">Сохранить</button>
        <a class="button secondary" href="index.php">Отмена</a>
    </form>
</section>

<?php require 'footer.php'; ?>