<?php
session_start();

$message = '';

if (!empty($_POST['name']) && !empty($_POST['email'])) {
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=books;charset=utf8', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $books = isset($_SESSION['cart']) ? json_encode($_SESSION['cart'], JSON_UNESCAPED_UNICODE) : '[]';
        $total = isset($_POST['total']) ? (float)$_POST['total'] : 0;

        $stmt = $pdo->prepare("
            INSERT INTO orders (user_name, user_email, books, total)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$_POST['name'], $_POST['email'], $books, $total]);

        // здесь можно добавить mail() для отправки письма себе или клиенту

        unset($_SESSION['cart']);
        $message = 'Заказ оформлен! Спасибо за покупку.';
    } catch (PDOException $e) {
        $message = 'Ошибка при оформлении заказа: ' . $e->getMessage();
    }
} else {
    $message = 'Не заполнены имя или email.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заказ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container py-4">

    <h1 class="h3 mb-3">Результат оформления заказа</h1>

    <div class="alert alert-info">
        <?= htmlspecialchars($message) ?>
    </div>

    <a href="index.php" class="btn btn-primary">Вернуться в магазин</a>

</div>
</body>
</html>
