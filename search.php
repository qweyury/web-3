<?php
// search.php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_term = trim($_POST['search_q']);
    $search_term = htmlspecialchars($search_term);
    
    if (empty($search_term)) {
        echo "<p>Пожалуйста, введите букву для поиска</p>";
        exit;
    }
    
    $first_letter = mb_strtolower(mb_substr($search_term, 0, 1, 'UTF-8'), 'UTF-8');
    
    // Поиск в базе данных
    $sql = "SELECT * FROM product WHERE name LIKE '$first_letter%'";
    $result = mysqli_query($conn, $sql);
    
    echo "<!DOCTYPE html>
    <html lang='ru'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Результаты поиска</title>
        <link rel='stylesheet' href='./styles.css'>
    </head>
    <body>
        <div style='max-width: 900px; margin: 0 auto; padding: 20px;'>
            <h1>Результаты поиска для: \"$search_term\"</h1>";
    
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "<div style='border: 1px solid #ddd; padding: 20px; margin: 20px 0; border-radius: 8px; background: white;'>
                    <h3>{$row['name']}</h3>
                    <p><strong>Краткое описание:</strong> {$row['short_description']}</p>
                    <p><strong>Цена:</strong> {$row['price']} руб.</p>
                    <p><strong>Полное описание:</strong> {$row['description']}</p>
                  </div>";
        }
    } else {
        echo "<p>Товары, начинающиеся на букву '$first_letter', не найдены.</p>";
    }
    
    echo "<a href='feedback.html' style='display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px;'>Вернуться к поиску</a>
          </div>
          </body>
          </html>";
    
    mysqli_close($conn);
}
?>