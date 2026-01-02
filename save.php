<?php
// save.php
require_once 'functions.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Збираємо повні дані
    $surveyData = [
        'name'          => htmlspecialchars($_POST['name']),
        'email'         => htmlspecialchars($_POST['email']),
        'brand'         => $_POST['brand'] ?? 'Не обрано',
        'purpose'       => $_POST['purpose'] ?? 'Не обрано',
        'budget'        => $_POST['budget'] ?? 'Не обрано',
        'screen_size'   => $_POST['screen_size'] ?? 'Не обрано',
        'os_preference' => isset($_POST['os']) ? implode(", ", $_POST['os']) : 'Не обрано',
        'comment'       => htmlspecialchars($_POST['comment']),
        'date'          => date('Y-m-d H:i:s')
    ];

    try {
        saveSurvey($surveyData);
        echo "✅ Дякуємо, {$surveyData['name']}! Вашу анкету успішно збережено в файл та БД.";
    } catch (Exception $e) {
        http_response_code(500);
        echo "❌ Помилка: " . $e->getMessage();
    }
}
?>