<?php
// Подключаем конфигурацию и соединение с базой данных
require_once 'connect.php';  // подключение к базе данных
require_once 'config.php';   // если есть конфигурации для подключения

// Проверка, что запрос был методом POST и передан product_id
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    // Получаем ID товара из POST-запроса
    $product_id = (int)$_POST['product_id'];

    // Проверяем, существует ли товар с таким ID в базе
    $check_sql = 'SELECT * FROM `products` WHERE `product_id` = ' . $product_id;
    $check_result = mysqli_query($DB, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        // Сначала удаляем связанные фильтры из таблицы product_filter
        $delete_filters_sql = 'DELETE FROM `product_filter` WHERE `product_id` = ' . $product_id;
        $delete_filters_result = mysqli_query($DB, $delete_filters_sql);

        if ($delete_filters_result) {
            // После того, как фильтры удалены, удаляем товар из таблицы products
            $delete_sql = 'DELETE FROM `products` WHERE `product_id` = ' . $product_id;
            $delete_result = mysqli_query($DB, $delete_sql);

            if ($delete_result) {
                // Перенаправляем на страницу с товарами после успешного удаления
                header('Location: /byketi/');
                exit;
            } else {
                die('Ошибка при удалении товара: ' . mysqli_error($DB));
            }
        } else {
            die('Ошибка при удалении фильтров: ' . mysqli_error($DB));
        }
    } else {
        die('Продукт с таким ID не найден');
    }
} else {
    die('Некорректный запрос');
}
?>
