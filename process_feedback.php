<?php
// process_feedback.php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $rating = htmlspecialchars(trim($_POST['rating']));
    $message = htmlspecialchars(trim($_POST['message']));
    $product = htmlspecialchars(trim($_POST['product']));
    $suggestions = htmlspecialchars(trim($_POST['suggestions']));
    $visibility = htmlspecialchars(trim($_POST['visibility']));
    $subscribe = isset($_POST['subscribe']) ? 'Да' : 'Нет';
    $email = htmlspecialchars(trim($_POST['email']));
    
    // Валидация
    $errors = [];
    
    if (empty($name)) $errors[] = "Имя обязательно для заполнения";
    if (empty($rating)) $errors[] = "Пожалуйста, оцените наши товары";
    if (empty($message)) $errors[] = "Поле отзыва обязательно для заполнения";
    if (empty($product)) $errors[] = "Пожалуйста, выберите товар";
    
    if (!empty($errors)) {
        echo "<h2>Ошибки:</h2>";
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
        echo "<a href='feedback.html'>Вернуться к форме</a>";
        exit;
    }
    
    // Сохраняем в базу данных
    $sql = "INSERT INTO feedback (name, email, rating, product, message, suggestions, visibility, subscribe, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssss", $name, $email, $rating, $product, $message, $suggestions, $visibility, $subscribe);
    
    if (mysqli_stmt_execute($stmt)) {
        // Успешное сохранение
        echo "<!DOCTYPE html>
        <html lang='ru'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Спасибо за отзыв!</title>
            <link rel='stylesheet' href='./styles.css'>
        </head>
        <body>
            <div style='max-width: 900px; margin: 0 auto; padding: 20px;'>
                <h1>Спасибо за ваш отзыв!</h1>
                <div style='text-align: center; padding: 40px; background: white; border-radius: 8px; margin: 20px 0;'>
                    <h2>Ваш отзыв успешно отправлен</h2>
                    <p><strong>Имя:</strong> $name</p>
                    <p><strong>Оценка:</strong> $rating</p>
                    <p><strong>Товар:</strong> $product</p>
                    <p><strong>Подписка на новости:</strong> $subscribe</p>
                    <p><strong>Тип отзыва:</strong> $visibility</p>
                    
                    <a href='feedback.html' style='display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 4px; margin: 10px;'>Оставить еще один отзыв</a>
                    <a href='index.html' style='display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; margin: 10px;'>На главную</a>
                </div>
            </div>
        </body>
        </html>";
    } else {
        echo "Ошибка при сохранении отзыва: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>