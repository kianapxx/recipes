<?php
require 'config.php';
require_login();

$userId = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['new_item']) && trim($_POST['new_item']) !== '') {
        $stmt = $pdo->prepare("INSERT INTO shopping_list (user_id, item) VALUES (?, ?)");
        $stmt->execute([$userId, trim($_POST['new_item'])]);

    } elseif (isset($_POST['toggle_id'])) {
        $stmt = $pdo->prepare(
            "UPDATE shopping_list
             SET is_bought = IF(is_bought=1, 0, 1)
             WHERE id=? AND user_id=?"
        );
        $stmt->execute([(int)$_POST['toggle_id'], $userId]);

    } elseif (isset($_POST['delete_id'])) {
        $stmt = $pdo->prepare("DELETE FROM shopping_list WHERE id=? AND user_id=?");
        $stmt->execute([(int)$_POST['delete_id'], $userId]);

    } elseif (isset($_POST['clear_bought'])) {
        $stmt = $pdo->prepare("DELETE FROM shopping_list WHERE user_id=? AND is_bought=1");
        $stmt->execute([$userId]);
    }

    header('Location: shopping.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT * FROM shopping_list
     WHERE user_id=?
     ORDER BY is_bought, created_at DESC"
);
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

require 'header.php';
?>

<h1>Список покупок</h1>

<form method="post" class="add-item">
    <input name="new_item" placeholder="Например, молоко" required>
    <button type="submit">Добавить</button>
</form>

<?php if (!$items): ?>

    <div class="empty">Список пока пуст. Добавьте продукты вручную.</div>

<?php else: ?>

    <div class="shopping-list">
        <?php foreach ($items as $item): ?>
            <div class="shopping-item <?= $item['is_bought'] ? 'bought' : '' ?>">

                <form method="post">
                    <input type="hidden" name="toggle_id" value="<?= $item['id'] ?>">
                    <button class="check" title="Отметить купленным">
                        <?= $item['is_bought'] ? '✓' : '○' ?>
                    </button>
                </form>

                <span><?= e($item['item']) ?></span>

                <form method="post">
                    <input type="hidden" name="delete_id" value="<?= $item['id'] ?>">
                    <button class="delete-link" title="Удалить">Удалить</button>
                </form>

            </div>
        <?php endforeach; ?>
    </div>

    <form method="post" class="clear-form">
        <button class="button secondary" name="clear_bought" value="1">Удалить купленные</button>
    </form>

<?php endif; ?>

<?php require 'footer.php'; ?>