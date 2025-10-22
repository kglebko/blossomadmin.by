<?php

function Get_Template ($file)
{
    return @file_get_contents(PATH_TEMPLATE . $file);
}

function MyURL(){
    $url_site =$_SERVER['REQUEST_URI'];
    $URL = parse_url($url_site);
    $url_site = $URL['path'];
    $url_site .= (substr($url_site, -1) == '/' ? '' : '/');
    return $url_site;
}


function Admin_Menu()
{
    return Get_Template('adminmenu.tpl');
}

function Menu_Cards()
{
    return Get_Template('menucards.tpl');
}


//БУКЕТЫ
function Point_Byketi()
{
    global $DB; 

    $str = '';

    $shablon = Get_Template('point_byketi.tpl');

    $marker = array('{ID}', '{NAME}', '{IMAGE}', '{PRICE}', '{CATEGORIES}', '{STATUS}', '{VISIBLE}');

    $SQL = 'SELECT `product_id`, `product_name`, `product_link`, `product_image`, `product_price`, 
                   `product_notice`, `product_text`, `product_status`, `visible` 
            FROM `products`';
    
    $date = mysqli_query($DB, $SQL);

    while ($inf = mysqli_fetch_assoc($date)) {

        // Обрабатываем статус
        $status_text = '';
        switch ($inf['product_status']) {
            case 1:
                $status_text = 'Каталог';
                break;
            case 3:
                $status_text = 'Каталог, Мини-каталог';
                break;
            case 4:
                $status_text = 'Каталог, Популярные букеты';
                break;
            case 2:
                $status_text = 'Каталог, Мини-каталог, Популярные букеты';
                break;
        }

        // Обрабатываем видимость
        $visible_text = ($inf['visible'] == 1) ? 'Да' : 'Нет';

        // Получаем категории (фильтры)
        $filters = [];
        $filterSQL = "SELECT f.filter_name 
                      FROM product_filter pf
                      JOIN filters f ON pf.filter_id = f.filter_id
                      WHERE pf.product_id = " . intval($inf['product_id']);
        $filterResult = mysqli_query($DB, $filterSQL);
        while ($filter = mysqli_fetch_assoc($filterResult)) {
            $filters[] = htmlspecialchars($filter['filter_name']);
        }
        // Склеиваем категории в столбик через <br>
        $categories_text = implode('<br>', $filters);

        // Формируем массив замены
        $replace = array(
            $inf['product_id'],
            htmlspecialchars($inf['product_name']),
            htmlspecialchars($inf['product_image']),
            htmlspecialchars($inf['product_price']),
            $categories_text,
            (string) $status_text,    // <<< Здесь точно принудительно делаем строкой
            (string) $visible_text
        );

        // Заменяем маркеры
        $str .= str_replace($marker, $replace, $shablon);
    }

    return $str;
}


function Add_Byket_Flower_Type()
{
    global $DB; 

    $str ='';

    $shablon = Get_Template('add_byket_flower_type.tpl');

    $marker = array('{ID}','{FLOWER_NAME}','{FLOWER_VALUE}','{POSITION}','{VISIBLE}');

    $SQL = 'SELECT `filter_id`, `filter_name`, `filter_value`, `position`, `visible` 
    FROM `filters`
            WHERE `filter_type` = "flower" AND `visible` = 1
            ORDER BY `position` LIMIT 0, 10';
    
    $date = mysqli_query($DB, $SQL);
    $count = mysqli_affected_rows($DB); 
    for($i=0; $i<$count; $i++){ 
        $inf = mysqli_fetch_array($date, MYSQLI_NUM);
        $str .= str_replace($marker, $inf, $shablon);
    }

    return $str;
}

function Add_Byket_Cost_Type()
{
    global $DB; 

    $str ='';

    $shablon = Get_Template('edit_byket_cost_type.tpl');

    $marker = array('{ID}','{COST_NAME}','{COST_VALUE}','{POSITION}','{VISIBLE}');

    $SQL = 'SELECT `filter_id`, `filter_name`, `filter_value`, `position`, `visible` 
    FROM `filters`
    WHERE `filter_type` = "price" AND `visible` = 1
    ORDER BY `position` LIMIT 0, 10';
    
    $date = mysqli_query($DB, $SQL);
    $count = mysqli_affected_rows($DB); 
    for($i=0; $i<$count; $i++){ 
        $inf = mysqli_fetch_array($date, MYSQLI_NUM);
        $str .= str_replace($marker, $inf, $shablon);
    }

    return $str;
}

function Edit_Byket_Flower_Type($selected_filters = array())
{
    global $DB; 

    $str = '';
    $shablon = Get_Template('edit_byket_flower_type.tpl');
    $marker = array('{ID}', '{FLOWER_NAME}', '{CHECKED}');

    $SQL = 'SELECT `filter_id`, `filter_name`
            FROM `filters`
            WHERE `filter_type` = "flower" AND `visible` = 1
            ORDER BY `position` LIMIT 0, 10';
    
    $date = mysqli_query($DB, $SQL);

    while ($inf = mysqli_fetch_array($date, MYSQLI_ASSOC)) {
        $checked = in_array($inf['filter_id'], $selected_filters) ? 'checked' : '';

        $replace = array(
            $inf['filter_id'],
            $inf['filter_name'],
            $checked
        );

        // Логирование данных для проверки
        error_log("Flower Filter ID: " . $inf['filter_id'] . " Name: " . $inf['filter_name'] . " Checked: " . $checked);

        $str .= str_replace($marker, $replace, $shablon);
    }

    return $str;
}

function Edit_Byket_Cost_Type($selected_filter_id = 0) {
    global $DB; 

    $str = '';
    $shablon = Get_Template('edit_byket_cost_type.tpl');
    $marker = array('{ID}', '{COST_NAME}', '{SELECTED}');

    $SQL = 'SELECT `filter_id`, `filter_name`
            FROM `filters`
            WHERE `filter_type` = "price" AND `visible` = 1
            ORDER BY `position` LIMIT 0, 10';
    
    $date = mysqli_query($DB, $SQL);

    while ($inf = mysqli_fetch_array($date, MYSQLI_ASSOC)) {
        $selected = ($inf['filter_id'] == $selected_filter_id) ? 'selected' : '';

        $replace = array(
            $inf['filter_id'],
            $inf['filter_name'],
            $selected
        );

        // Логирование данных для проверки
        error_log("Cost Filter ID: " . $inf['filter_id'] . " Name: " . $inf['filter_name'] . " Selected: " . $selected);

        $str .= str_replace($marker, $replace, $shablon);
    }

    return $str;
}


function Edit_Byket_Status($current_status)
{
    $options = array(
        1 => 'Каталог',
        3 => 'Каталог и Мини-каталог',
        4 => 'Каталог и Популярные цветы',
        2 => 'Каталог, Популярные цветы, Мини-каталог'
    );

    $html = '';

    foreach ($options as $value => $label) {
        $selected = ($value == $current_status) ? 'selected' : '';
        $html .= "<option value=\"{$value}\" {$selected}>{$label}</option>";
    }

    return $html;
}


/*function Point_Edit_Byket()
{
    return Get_Template('point_edit_byket.tpl');
}*/


//ФИЛЬТРЫ
function Point_Filters()
{
    global $DB; 

    $str = '';

    $shablon = Get_Template('point_filters.tpl');

    $marker = array('{ID}', '{NAME}', '{TYPE}', '{VALUE}', '{POSITION}', '{VISIBLE}');

    $SQL = 'SELECT `filter_id`, `filter_name`, `filter_type`, `filter_value`, `position`, `visible` 
            FROM `filters`';
    
    $date = mysqli_query($DB, $SQL);
    while ($inf = mysqli_fetch_assoc($date)) { 
        
        // Обрабатываем тип фильтра
        $type_text = '';
        if ($inf['filter_type'] === 'flower') {
            $type_text = 'Вид цветов';
        } elseif ($inf['filter_type'] === 'price') {
            $type_text = 'Стоимость';
        } else {
            $type_text = htmlspecialchars($inf['filter_type']); // если вдруг другой тип
        }

        // Обрабатываем видимость
        $visible_text = ($inf['visible'] == 1) ? 'Да' : 'Нет';

        // Готовим массив для замены
        $replace = array(
            $inf['filter_id'],
            htmlspecialchars($inf['filter_name']),
            $type_text,
            htmlspecialchars($inf['filter_value']),
            htmlspecialchars($inf['position']),
            $visible_text
        );

        $str .= str_replace($marker, $replace, $shablon);
    }

    return $str;
}


function Point_Add_Filter()
{
    return Get_Template('point_add_filter.tpl');
}

function Point_Edit_Filter()
{
    return Get_Template('point_edit_filter.tpl');
}


//МАСТЕР-КЛАССЫ
function Point_Masterclasses()
{
    global $DB; 

    $str = '';

    $shablon = Get_Template('point_masterclasses.tpl');

    $marker = array('{ID}', '{NAME}', '{LINK}', '{IMAGE}', '{NOTICE}', '{TEXT}', '{PRICE}', '{POSITION}', '{VISIBLE}');

    $SQL = 'SELECT `mc_id`, `mc_name`, `mc_link`, `mc_image`, `mc_notice`, `mc_text`, `mc_price`, `position`, `visible` 
            FROM `masterclasses`';
    
    $date = mysqli_query($DB, $SQL);
    while ($inf = mysqli_fetch_assoc($date)) { 
        
        // Обрабатываем видимость
        $visible_text = ($inf['visible'] == 1) ? 'Да' : 'Нет';

        // Формируем массив замены
        $replace = array(
            $inf['mc_id'],
            htmlspecialchars($inf['mc_name']),
            htmlspecialchars($inf['mc_link']),
            htmlspecialchars($inf['mc_image']),
            htmlspecialchars($inf['mc_notice']),
            htmlspecialchars($inf['mc_text']),
            htmlspecialchars($inf['mc_price']),
            htmlspecialchars($inf['position']),
            $visible_text
        );

        $str .= str_replace($marker, $replace, $shablon);
    }

    return $str;
}


function Point_Add_Masterclass()
{
    return Get_Template('point_add_masterclass.tpl');
}

function Point_Edit_Masterclass()
{
    return Get_Template('point_edit_masterclass.tpl');
}


//ПОДАРКИ
function Point_Podarki()
{
    global $DB; 

    $str = '';

    $shablon = Get_Template('point_podarki.tpl');

    $marker = array('{ID}', '{NAME}', '{LINK}', '{IMAGE}', '{PRICE}', '{POSITION}', '{VISIBLE}');

    $SQL = 'SELECT `gift_id`, `gift_name`, `gift_link`, `gift_image`, `gift_price`, `position`, `visible` 
    FROM `also_buy`';
    
    $date = mysqli_query($DB, $SQL);
    while ($inf = mysqli_fetch_assoc($date)) { 
        
        // Обрабатываем видимость
        $visible_text = ($inf['visible'] == 1) ? 'Да' : 'Нет';

        // Формируем массив замены
        $replace = array(
            $inf['gift_id'],
            htmlspecialchars($inf['gift_name']),
            htmlspecialchars($inf['gift_link']),
            htmlspecialchars($inf['gift_image']),
            htmlspecialchars($inf['gift_price']),
            htmlspecialchars($inf['position']),
            $visible_text
        );

        $str .= str_replace($marker, $replace, $shablon);
    }

    return $str;
}

function Point_Add_Podarok()
{
    return Get_Template('point_add_podarok.tpl');
}

function Point_Edit_Podarok()
{
    return Get_Template('point_edit_podarok.tpl');
}


//ОТЗЫВЫ
function Point_Otzivi()
{
    global $DB; 

    $str = '';

    $shablon = Get_Template('point_otzivi.tpl');

    $marker = array('{ID}', '{NAME}', '{TEXT}', '{STATUS}', '{DATE}', '{FIO}', '{GRADE}', '{VISIBLE}');

    $SQL = 'SELECT `review_id`, `review_name`, `review_text`, `review_status`, `review_date`, `review_fio`, `review_grade`, `visible` 
            FROM `rewiews`';
    
    $date = mysqli_query($DB, $SQL);
    while ($inf = mysqli_fetch_assoc($date)) { 
        
        // Обрабатываем видимость
        $visible_text = ($inf['visible'] == 1) ? 'Да' : 'Нет';

        // Форматируем дату (из формата YYYY-MM-DD в DD.MM.YYYY)
        $formatted_date = date('d.m.Y', strtotime($inf['review_date']));

        // Формируем массив замены
        $replace = array(
            $inf['review_id'],
            htmlspecialchars($inf['review_name']),
            nl2br(htmlspecialchars($inf['review_text'])), 
            htmlspecialchars($inf['review_status']),
            $formatted_date,
            htmlspecialchars($inf['review_fio']),
            htmlspecialchars($inf['review_grade']),
            $visible_text
        );

        $str .= str_replace($marker, $replace, $shablon);
    }

    return $str;
}


function Point_Add_Otziv()
{
    return Get_Template('point_add_otziv.tpl');
}

function Point_Edit_Otziv()
{
    return Get_Template('point_edit_otziv.tpl');
}


function MC_Masterclasses()
{
    global $DB; 

    $str ='';

    $shablon = Get_Template('masterclass_kursy.tpl');

    $marker = array('{ID}','{NAME}','{LINK}','{IMAGE}','{NOTICE}','{TEXT}','{PRICE}','{POSITION}','{VISIBLE}');

    $SQL = 'SELECT `mc_id`, `mc_name`, `mc_link`, `mc_image`, `mc_notice`, `mc_text`, `mc_price`, `position`, `visible` FROM `masterclasses`
    WHERE `visible`=1 ORDER BY `position` LIMIT 0, 10';
    
    $date = mysqli_query($DB, $SQL);
    $count = mysqli_affected_rows($DB); 
    for($i=0; $i<$count; $i++){ 
        $inf = mysqli_fetch_array($date, MYSQLI_NUM);
        $str .= str_replace($marker, $inf, $shablon);
    }

    return $str;
}


?>