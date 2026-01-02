<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна 7 - AJAX (Повна)</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        label { font-weight: bold; display: block; margin-top: 15px; margin-bottom: 5px; }
        input[type="text"], input[type="email"], select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        
        /* Стилі для груп радіо і чекбоксів */
        .check-group label { display: inline-block; font-weight: normal; margin-right: 15px; cursor: pointer; }
        input[type="radio"], input[type="checkbox"] { margin-right: 5px; transform: scale(1.2); }

        button { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 18px; margin-top: 20px; transition: 0.3s; }
        button:hover { background: #0056b3; }
        
        #resultMessage { margin-top: 20px; padding: 15px; text-align: center; border-radius: 5px; display: none; font-weight: bold; }
        .admin-link { text-align: center; margin-top: 20px; }
        .admin-link a { color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>📝 Повна Анкета (AJAX)</h2>

    <form id="ajaxForm">
        <label>Ваше ім'я:</label>
        <input type="text" name="name" placeholder="Олександр" required>

        <label>Email:</label>
        <input type="email" name="email" placeholder="email@example.com" required>
        
        <label>Бренд ноутбука:</label>
        <select name="brand">
            <option value="Lenovo">Lenovo</option>
            <option value="Apple">Apple</option>
            <option value="ASUS">ASUS</option>
            <option value="HP">HP</option>
            <option value="Dell">Dell</option>
        </select>

        <label>Мета використання:</label>
        <div class="check-group">
            <label><input type="radio" name="purpose" value="Робота/Навчання" checked> Робота/Навчання</label>
            <label><input type="radio" name="purpose" value="Ігри"> Ігри</label>
            <label><input type="radio" name="purpose" value="Мультимедіа"> Мультимедіа</label>
        </div>

        <label>Бюджет:</label>
        <div class="check-group">
            <label><input type="radio" name="budget" value="До 20к"> До 20 000 ₴</label>
            <label><input type="radio" name="budget" value="Середній (20-40к)" checked> 20-40 тис. ₴</label>
            <label><input type="radio" name="budget" value="Топ (40к+)"> Більше 40 тис. ₴</label>
        </div>

        <label>Розмір екрану:</label>
        <select name="screen_size">
            <option value="13-14 дюймів">13-14 дюймів</option>
            <option value="15.6 дюймів" selected>15.6 дюймів</option>
            <option value="17 дюймів">17+ дюймів</option>
        </select>

        <label>Бажана ОС (можна кілька):</label>
        <div class="check-group">
            <label><input type="checkbox" name="os[]" value="Windows" checked> Windows</label>
            <label><input type="checkbox" name="os[]" value="Linux"> Linux</label>
            <label><input type="checkbox" name="os[]" value="macOS"> macOS</label>
            <label><input type="checkbox" name="os[]" value="DOS"> Без ОС</label>
        </div>

        <label>Коментар:</label>
        <textarea name="comment" rows="3" placeholder="Ваші побажання..."></textarea>
        
        <button type="submit">Надіслати анкету 🚀</button>
    </form>

    <div id="resultMessage"></div>
    
    <div class="admin-link">
        <a href="admin.php">🔐 Вхід для адміністратора</a>
    </div>
</div>

<script>
window.onload = function() {
    var form = document.getElementById('ajaxForm');
    var msgBox = document.getElementById('resultMessage');

    form.addEventListener('submit', function(event) {
        event.preventDefault(); // 🛑 Зупиняємо перезавантаження сторінки
        
        var formData = new FormData(form);
        var xhr = new XMLHttpRequest();
        
        // Відправляємо на save.php
        xhr.open("POST", "save.php", true);

        xhr.onreadystatechange = function() {
            if (this.readyState == 4) {
                msgBox.style.display = 'block';
                
                if (this.status == 200) {
                    // Успіх
                    msgBox.style.backgroundColor = '#d4edda';
                    msgBox.style.color = '#155724';
                    msgBox.innerHTML = this.responseText;
                    form.reset(); // Очистити форму
                } else {
                    // Помилка
                    msgBox.style.backgroundColor = '#f8d7da';
                    msgBox.style.color = '#721c24';
                    msgBox.innerHTML = "❌ Помилка сервера: " + this.status;
                }
            }
        };

        xhr.send(formData);
    });
};
</script>

</body>
</html>