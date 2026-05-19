<?php
session_start();

// Подключение к базе данных
$pdo = new PDO('mysql:host=localhost;dbname=books;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Получаем все книги
$stmt = $pdo->query('SELECT * FROM books');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Книжный магазин</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container py-4">

    <!-- Шапка -->
    <header class="mb-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <img src="images/logo.jpg" alt="Логотип" style="height:80px; width:auto; border-radius:50%; object-fit:cover; margin-right:10px;">
            <div>
                <h1 class="h3 mb-0">Книжный магазин</h1>
                <div class="site-subtitle">Онлайн-магазин любимых книг</div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <!-- Поиск по названию (пока без логики) -->
            <form class="d-flex me-2" method="get" action="index.php">
                <input class="form-control form-control-sm me-2" type="text" name="q" placeholder="Поиск по названию">
                <button class="btn btn-outline-secondary btn-sm" type="submit">Найти</button>
            </form>

            <a href="cart.php" class="btn btn-outline-primary">
                Корзина
                <?php
                $count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
                if ($count > 0) {
                    echo " ($count)";
                }
                ?>
            </a>
        </div>
    </header>

    <!-- Меню -->
    <nav class="mb-4">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link active" href="index.php">Все книги</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Новинки</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Популярное</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">Контакты</a>
            </li>
        </ul>
    </nav>

    <!-- Каталог книг -->
    <div class="row g-3">
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm position-relative">
                    <?php if (!empty($row['image'])): ?>
                        <img src="images/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="">
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-1"><?= htmlspecialchars($row['title']) ?></h5>
                        <p class="text-muted mb-1"><?= htmlspecialchars($row['author']) ?></p>
                        <p class="fw-bold mb-2 text-primary"><?= htmlspecialchars($row['price']) ?> сом.</p>
                        <p class="small flex-grow-1 mb-3">
                            <?= htmlspecialchars($row['description']) ?>
                        </p>
                        <form method="post" action="cart.php" class="mt-auto">
                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                            <input type="hidden" name="title" value="<?= htmlspecialchars($row['title']) ?>">
                            <input type="hidden" name="price" value="<?= htmlspecialchars($row['price']) ?>">
                            <button type="submit" class="btn btn-primary w-100">
                                В корзину
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Подвал -->
    <footer class="mt-4 pt-3 border-top text-muted small d-flex justify-content-between">
        <span>© <?= date('Y') ?> Книжный магазин</span>
        <span>Проект для практики PHP и MySQL</span>
    </footer>

</div>


</body>
</html>
