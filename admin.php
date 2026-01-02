<?php
session_start(); 
require_once 'functions.php';

// Вихід
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Вхід
if (isset($_POST['login']) && isset($_POST['password'])) {
    if ($_POST['login'] === 'admin' && $_POST['password'] === '12345') {
        $_SESSION['user'] = 'admin';
    } else {
        $error = "Невірний логін або пароль!";
    }
}

// Форма входу
if (!isset($_SESSION['user'])) {
    ?>
    <!DOCTYPE html>
    <html lang="uk">
    <head>
        <title>Вхід</title>
        <style>
            body { display: flex; justify-content: center; align-items: center; height: 100vh; font-family: sans-serif; background: #eee; }
            form { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center; }
            input { margin: 10px 0; padding: 10px; width: 200px; }
            button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
        </style>
    </head>
    <body>
        <form method="POST">
            <h2>🔐 Вхід в адмін-панель</h2>
            <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
            <input type="text" name="login" placeholder="Логін" required><br>
            <input type="password" name="password" placeholder="Пароль" required><br>
            <button type="submit">Увійти</button>
            <br><br><a href="index.php">← На головну</a>
        </form>
    </body>
    </html>
    <?php
    exit;
}

// Видалення
if (isset($_GET['delete'])) {
    deleteResponse($_GET['delete']);
    header("Location: admin.php");
}

// Експорт у CSV
if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="results.csv"');
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); 
    // Заголовки CSV з новими полями
    fputcsv($output, array('ID', 'Ім\'я', 'Email', 'Бренд', 'Ціль', 'Бюджет', 'Екран', 'ОС', 'Коментар', 'Дата'));
    $rows = getAllResponses();
    foreach ($rows as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

$responses = getAllResponses();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Адмін-панель</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f4f6f9; }
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; font-size: 14px; }
        th { background-color: #343a40; color: white; white-space: nowrap; }
        tr:nth-child(even) { background-color: #f8f9fa; }
        tr:hover { background-color: #e9ecef; }
        .btn { padding: 6px 12px; text-decoration: none; color: white; border-radius: 4px; font-size: 13px; display: inline-block; }
        .btn-danger { background-color: #dc3545; }
        .btn-success { background-color: #28a745; }
        .btn-secondary { background-color: #6c757d; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 Результати опитування</h1>
        <div>
            <a href="?export=1" class="btn btn-success">📥 Скачати Excel (CSV)</a>
            <a href="index.php" class="btn btn-secondary">🏠 На сайт</a>
            <a href="?logout=1" class="btn btn-danger">Вийти</a>
        </div>
    </div>

    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>Ім'я</th>
                <th>Email</th>
                <th>Бренд</th>
                <th>Ціль</th>
                <th>Бюджет</th>
                <th>Екран</th>
                <th>ОС</th>
                <th>Коментар</th>
                <th>Дата</th>
                <th>Дія</th>
            </tr>
            <?php foreach ($responses as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['brand']) ?></td>
                <td><?= htmlspecialchars($row['purpose']) ?></td>
                <td><?= htmlspecialchars($row['budget']) ?></td>
                <td><?= htmlspecialchars($row['screen_size']) ?></td>
                <td><?= htmlspecialchars($row['os_preference']) ?></td>
                <td><?= htmlspecialchars($row['comment']) ?></td>
                <td><?= $row['created_at'] ?></td>
                <td><a href="?delete=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Видалити цей запис?')">X</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>