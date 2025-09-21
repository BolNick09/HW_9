<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./index.css">
    <title>Проверка данных книги</title>
</head>
<body>
    <div class="container">
        <h1>Добавление книги</h1>
        <!-- В value конструкция для пердотвращения зануления полей после неудачного post -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="title">Название книги:</label>
                <input type="text" id="title" name="title" required 
                       value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="isbn">ISBN (10 или 13 цифр):</label>
                <input type="text" id="isbn" name="isbn" required 
                       value="<?php echo isset($_POST['isbn']) ? htmlspecialchars($_POST['isbn']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="publication_date">Дата публикации:</label>
                <input type="date" id="publication_date" name="publication_date" required 
                       value="<?php echo isset($_POST['publication_date']) ? htmlspecialchars($_POST['publication_date']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="pages">Количество страниц:</label>
                <input type="number" id="pages" name="pages" min="1" required 
                       value="<?php echo isset($_POST['pages']) ? htmlspecialchars($_POST['pages']) : ''; ?>">
            </div>

            <button type="submit">Проверить данные</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') 
        {

            $title = trim($_POST['title']);
            $isbn = trim($_POST['isbn']);
            $publication_date = $_POST['publication_date'];
            $pages = $_POST['pages'];
            
            $errors = array();
            
            // Проверка названия книги
            if (empty($title))             
                $errors[] = "Название книги не может быть пустым"; //Работает как push_back()            
            elseif (!preg_match('/^[a-zA-Zа-яА-Я0-9\s\-.,!?"\']+$/u', $title)) //Проверяет на недопустимые символы, /u - unicodeString, работа с кириллицей        
                $errors[] = "Название книги содержит недопустимые символы";            
            
            // Проверка ISBN
            $isbn = preg_replace('/[-\s]/', '', $isbn); // Убрать дефисы и пробелы
            if (!preg_match('/^(?:\d{10}|\d{13})$/', $isbn))             
                $errors[] = "ISBN должен содержать 10 или 13 цифр";
            
            
            // Проверка даты публикации
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $publication_date)) 
            {
                $errors[] = "Неверный формат даты публикации";
            } 
            else 
            {
                $date_parts = explode('-', $publication_date);//Разбивает дату по дефисам
                if (!checkdate($date_parts[1], $date_parts[2], $date_parts[0]))        //function checkdate(int $month, int $day, int $year): bool {}         
                    $errors[] = "Неверная дата публикации";
                 elseif ($publication_date > date('Y-m-d'))                 
                    $errors[] = "Дата публикации не может быть в будущем";
                
            }
            
            // Проверка количества страниц
            if ($pages < 1) 
                $errors[] = "Количество страниц должно быть целым числом больше 0";
             elseif ($pages > 10000) 
                $errors[] = "Количество страниц не может превышать 10000";
            
            
            
            // Вывод результата
            echo '<div class="result ' . (empty($errors) ? 'success' : 'error') . '">';
            
            if (empty($errors)) 
            {
                echo "<h3>Все данные верны!</3><br>";
                echo "Название: " . htmlspecialchars($title) . "<br>";
                echo "ISBN: " . htmlspecialchars($isbn) . "<br>";
                echo "Дата публикации: " . htmlspecialchars($publication_date) . "<br>";
                echo "Страниц: " . htmlspecialchars($pages);
            } 
            else 
            {
                echo "<h3>Обнаружены ошибки:</h3>";
                echo "<ul class='error-list'>";
                foreach ($errors as $error) 
                    echo "<li>" . htmlspecialchars($error) . "</li>";
                
                echo "</ul>";
            }
            
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>