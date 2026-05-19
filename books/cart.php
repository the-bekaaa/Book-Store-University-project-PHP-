<?php
session_start();

// Добавление товара в корзину (пришёл из index.php через POST)
if (!empty($_POST['id'])) {
    $_SESSION['cart'][] = [
        'id'    => (int)$_POST['id'],
        'title' => $_POST['title'],
        'price' => (float)$_POST['price']
    ];
}

// Текущая корзина
$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container py-4">

    <header class="mb-4 d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0">Корзина</h1>
        <a href="index.php" class="btn btn-outline-secondary">← В каталог</a>
    </header>

    <?php if (empty($cart)): ?>
        <div class="alert alert-info">
            Ваша корзина пуста.
        </div>
    <?php else: ?>
        <div class="card mb-4 cart-summary-card">
            <div class="card-body">
                <h2 class="h5 mb-3">Товары (<?= count($cart) ?> шт.)</h2>
                <ul class="list-group mb-3">
                    <?php foreach ($cart as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="cart-item-title"><?= htmlspecialchars($item['title']) ?></span>
                            <span class="cart-item-price"><?= htmlspecialchars($item['price']) ?> сом.</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="fs-5">Итого: <strong><?= $total ?> сом.</strong></p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 class="h5 mb-3">Оформление заказа</h2>
                <form method="post" action="order.php">
                    <div class="mb-3">
                        <label class="form-label">Имя</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <input type="hidden" name="total" value="<?= $total ?>">
                    <button class="btn btn-primary">Оформить заказ</button>
                </form>
            </div>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
