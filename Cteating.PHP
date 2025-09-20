
// Получаем данные из формы
$username = $_POST['username'];
$duration = $_POST['duration'];

// Функция для генерации случайных символов
function generate_random_string($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}

// Генерируем случайную строку длиной 10 символов
$random_part = generate_random_string();

// Формируем итоговый ключ
$final_key = "$username-$duration-$random_part";

echo "<p>Ваш новый ключ: <strong>$final_key</strong></p>";
