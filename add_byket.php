<?php

/*
 !!! СДЕЛАТЬ ДОБАВЛЕНИЕ В ТАБЛИЦУ PAGES 
*/

require_once 'connect.php';
require_once 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

function translit($text) {
    $text = mb_strtolower($text, 'UTF-8'); // в нижний регистр

    $replace = [
        'а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d',
        'е'=>'e','ё'=>'e','ж'=>'zh','з'=>'z','и'=>'i',
        'й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n',
        'о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t',
        'у'=>'u','ф'=>'f','х'=>'h','ц'=>'ts','ч'=>'ch',
        'ш'=>'sh','щ'=>'sch','ъ'=>'','ы'=>'y','ь'=>'',
        'э'=>'e','ю'=>'yu','я'=>'ya',
        ' '=>'-', ','=>'', '.'=>'', '/'=>'-', ':'=>'', ';'=>'', 
        '?'=>'', '!'=>'', '"'=>'', '\''=>'', '('=>'', ')'=>'',
        '['=>'', ']'=>'', '{'=>'', '}'=>'', '+'=>'', '*'=>'',
        '&'=>'', '%'=>'', '$'=>'', '#'=>'', '@'=>'', '^'=>'', 
        '='=>'', '`'=>'', '~'=>'', '<'=>'', '>'=>''
    ];

    $text = strtr($text, $replace);
    $text = preg_replace('/[^a-z0-9\-]/', '', $text); // убрать всё кроме латиницы, цифр и дефиса
    $text = preg_replace('/-+/', '-', $text); // заменить несколько дефисов на один
    $text = trim($text, '-'); // убрать дефисы с краев

    return $text;
}

function generate_product_link($DB, $name) {
    $slug = translit($name);
    $base_slug = $slug;
    $counter = 1;

    while (true) {
        $link = '/catalog/' . $slug . '/';
        $escaped_link = mysqli_real_escape_string($DB, $link);

        $check_sql = "SELECT COUNT(*) FROM products WHERE product_link = '$escaped_link'";
        $check_result = mysqli_query($DB, $check_sql);
        $row = mysqli_fetch_row($check_result);

        if ($row[0] == 0) {
            break;
        }
        $slug = $base_slug . '-' . $counter;
        $counter++;
    }
    return '/catalog/' . $slug . '/';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    global $DB;

    $name = mysqli_real_escape_string($DB, $_POST['name']);
    $price = (int)$_POST['product_price'];
    $composition = mysqli_real_escape_string($DB, $_POST['composition']);
    $product_status = (int)$_POST['product_status'];
    $visibility = isset($_POST['visibility']) ? 1 : 0;

    // Состав букета -> <li>...</li>
    $composition_items = array_filter(array_map('trim', explode(',', $composition)));
    $product_text = '';
    foreach ($composition_items as $item) {
        $product_text .= "<li>" . htmlspecialchars($item) . "</li>";
    }

    $product_link = generate_product_link($DB, $name);

    // Фотография
    $upload_dir = 'C:\OSPanel\domains\blossomhaven.by\images\\';
    $image_name = '';
    if (!is_writable($upload_dir)) {
        die("Папка для загрузки файлов не доступна для записи.");
    }
    if (!empty($_FILES['photo']['name'])) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $image_name = uniqid() . '.' . $ext;
        $upload_path = $upload_dir . $image_name;
        if ($_FILES['photo']['error'] != UPLOAD_ERR_OK) {
            die("Ошибка при загрузке файла. Код ошибки: " . $_FILES['photo']['error']);
        }
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
            die("Не удалось переместить файл.");
        }
    }

    // Вставка продукта
    $insert_sql = "
        INSERT INTO products 
        (product_name, product_link, product_image, product_price, product_text, product_status, visible) 
        VALUES 
        ('$name', '$product_link', '$image_name', $price, '$product_text', $product_status, $visibility)
    ";
    $result = mysqli_query($DB, $insert_sql);
    if (!$result) {
        die('Ошибка при добавлении продукта: ' . mysqli_error($DB));
    }
    $product_id = mysqli_insert_id($DB);

    // Привязка фильтров (цветы)
    if (!empty($_POST['flower']) && is_array($_POST['flower'])) {
        foreach ($_POST['flower'] as $filter_id) {
            $filter_id = (int)$filter_id;
            mysqli_query($DB, "INSERT INTO product_filter (product_id, filter_id) VALUES ($product_id, $filter_id)");
        }
    }

    // Привязка фильтра стоимости
    if (!empty($_POST['price_filter'])) {
        $price_filter_id = (int)$_POST['price_filter'];
        mysqli_query($DB, "INSERT INTO product_filter (product_id, filter_id) VALUES ($product_id, $price_filter_id)");
    }

    header('Location: http://blossomadmin.by/byketi/');
    exit;
}
?>