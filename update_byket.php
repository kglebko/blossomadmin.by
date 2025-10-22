<?php
require_once 'connect.php';
require_once 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Функция транслитерации
function translit($text) {
    $text = mb_strtolower($text, 'UTF-8');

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
    $text = preg_replace('/[^a-z0-9\-]/', '', $text);
    $text = preg_replace('/-+/', '-', $text);
    $text = trim($text, '-');

    return $text;
}

// Функция генерации уникальной ссылки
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

    $product_id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($DB, $_POST['name']);
    $price = (int)$_POST['product_price'];
    $composition = mysqli_real_escape_string($DB, $_POST['composition']);
    $product_status = (int)$_POST['product_status'];
    $visibility = isset($_POST['visibility']) ? 1 : 0;

    // Состав букета
    $composition_items = array_filter(array_map('trim', explode(',', $composition)));
    $product_text = '';
    foreach ($composition_items as $item) {
        $formatted_item = mb_strtoupper(mb_substr($item, 0, 1, 'UTF-8'), 'UTF-8') . 
                  mb_substr($item, 1, null, 'UTF-8');
        $product_text .= "<li>" . htmlspecialchars($formatted_item) . "</li>";
    }

    // Генерация новой ссылки
    $product_link = generate_product_link($DB, $name);

    // Работа с фото
    $upload_dir = 'C:\OSPanel\domains\blossomhaven.by\images\\';
    $image_update_sql = ''; // сюда добавим часть запроса про фото, если будет новое фото

    if (!is_writable($upload_dir)) {
        die("Папка для загрузки файлов недоступна для записи.");
    }

    if (!empty($_FILES['photo']['name'])) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $image_name = uniqid() . '.' . $ext;
        $upload_path = $upload_dir . $image_name;

        if ($_FILES['photo']['error'] != UPLOAD_ERR_OK) {
            die("Ошибка загрузки файла. Код ошибки: " . $_FILES['photo']['error']);
        }

        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
            die("Не удалось переместить файл.");
        }

        $image_update_sql = ", product_image = '$image_name'";
    }

    // Формируем запрос на обновление
    $update_sql = "
        UPDATE products SET 
            product_name = '$name',
            product_link = '$product_link',
            product_price = $price,
            product_text = '$product_text',
            product_status = $product_status,
            visible = $visibility
            $image_update_sql
        WHERE product_id = $product_id
    ";

    $result = mysqli_query($DB, $update_sql);
    if (!$result) {
        die('Ошибка при обновлении данных: ' . mysqli_error($DB));
    }

    // Сначала чистим старые фильтры
    mysqli_query($DB, "DELETE FROM product_filter WHERE product_id = $product_id");

    // Новые фильтры цветов
    if (!empty($_POST['flower']) && is_array($_POST['flower'])) {
        foreach ($_POST['flower'] as $filter_id) {
            $filter_id = (int)$filter_id;
            mysqli_query($DB, "INSERT INTO product_filter (product_id, filter_id) VALUES ($product_id, $filter_id)");
        }
    }

    // Новый фильтр стоимости
    if (!empty($_POST['price_filter'])) {
        $price_filter_id = (int)$_POST['price_filter'];
        mysqli_query($DB, "INSERT INTO product_filter (product_id, filter_id) VALUES ($product_id, $price_filter_id)");
    }

    // Редирект
    header('Location: http://blossomadmin.by/byketi/');
    exit;
}
?>
