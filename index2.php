<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат Завдання 3</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; font-size: 18px; }
        .result { background-color: #eef9ee; padding: 15px; border: 1px solid #ccc; width: 300px; }
    </style>
</head>
<body>

    <h2>Результати обчислень (POST)</h2>

    <?php
    // Перевіряємо, чи дані дійсно прийшли методом POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // перетворення змінні цілими числами (int)
        $c = (int)$_POST['c'];
        $d = (int)$_POST['d'];

        echo "<div class='result'>";
        echo "<b>Отримані числа:</b> c = $c, d = $d <hr>";

        
        echo "Сума ($c + $d) = " . ($c + $d) . "<br>";
        echo "Різниця ($c - $d) = " . ($c - $d) . "<br>";
        echo "Добуток ($c * $d) = " . ($c * $d) . "<br>";

       
        if ($d != 0) {
            echo "Частка ($c / $d) = " . ($c / $d) . "<br>";
        } else {
            echo "Частка ($c / $d) = <b>Помилка! Ділення на нуль.</b><br>";
        }
        
        echo "</div>";
        echo "<br><a href='index.html'>Повернутися назад</a>";

    } else {
        echo "<p>Немає даних для обчислення. Спочатку заповніть форму.</p>";
    }
    ?>

</body>
</html>