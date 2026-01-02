<?php
// functions.php
require_once 'db.php'; // <--- ВМИКАЄМО БАЗУ!

function saveSurvey($data) {
    global $pdo; // Доступ до бази

    // --- 1. ЗБЕРЕЖЕННЯ У ФАЙЛ JSON ---
    $folder = __DIR__ . '/survey';
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }
    
    $filename = $folder . DIRECTORY_SEPARATOR . 'response_' . date('Y-m-d_H-i-s') . '_' . rand(100,999) . '.json';
    $jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($filename, $jsonData);
    
    // --- 2. ЗБЕРЕЖЕННЯ В БАЗУ ДАНИХ ---
    $sql = "INSERT INTO responses (name, email, brand, purpose, budget, screen_size, os_preference, comment) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $data['name'], 
        $data['email'], 
        $data['brand'], 
        $data['purpose'], 
        $data['budget'],
        $data['screen_size'],
        $data['os_preference'],
        $data['comment']
    ]);
}

function getAllResponses() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM responses ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

function deleteResponse($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM responses WHERE id = ?");
    $stmt->execute([$id]);
}
?>