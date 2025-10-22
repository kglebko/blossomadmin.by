<?php

include('config.php');
include('connect.php');

include(PATH_INCLUDE . 'function.php');

$template = Get_Template('index.tpl');

$marker = array('{ADMINMENU}', '{MENU}');

$marker_info = array(Admin_Menu(), Menu_Cards());

//получение URL-сайта
    $url_site =$_SERVER['REQUEST_URI'];
    $URL = parse_url($url_site);
    $url_site = $URL['path'];
    $url_site .= (substr($url_site, -1) == '/' ? '' : '/');

    switch($url_site){

        //главная страница админ-панели
        case '/':
            $template = Get_Template('index.tpl');

            $marker = array('{ADMINMENU}', '{MENUCARDS}');
    
            $marker_info = array(Admin_Menu(), Menu_Cards());
            break;
      
        //БУКЕТЫ
        //список букетов
        case '/byketi/':
            $template = Get_Template('spisok_byketov.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Byketi());
            break;;

        //добавить букет
        case '/add-byket/':
            $template = Get_Template('add_byket.tpl');

            $marker = array('{ADMINMENU}', '{FLOWER_TYPE}', '{COST_TYPE}');

            $marker_info = array(Admin_Menu(), Add_Byket_Flower_Type(), Add_Byket_Cost_Type());
            break;

        //изменить букет
        case '/byketi/edit-byket/':
            $product_id = (int)$_GET['id'];
            
            // Получаем данные продукта
            $SQL = "SELECT `product_id`, `product_name`, `product_image`, `product_price`, 
                   `product_text`, `product_status`, `visible` 
                    FROM `products`
                    WHERE `product_id` = {$product_id} 
                    LIMIT 1";

            $product_result = mysqli_query($DB, $SQL);

            if (!$product_result) {
                die('Ошибка запроса: ' . mysqli_error($DB));
            }

            $product = mysqli_fetch_assoc($product_result);

            if (!$product) {
                die('Товар не найден');
            }


            // Преобразуем состав букета из HTML в строку, разделенную запятой
            $product_text = $product['product_text'];
            preg_match_all('/<li>(.*?)<\/li>/', $product_text, $matches);
            $product_composition_array = array_map('trim', $matches[1]);
            $product_composition = implode(', ', $product_composition_array);


            // Получаем фильтры продукта с их типами
            $SQL = "SELECT pf.filter_id, f.filter_type 
                    FROM product_filter pf
                    JOIN filters f ON pf.filter_id = f.filter_id
                    WHERE pf.product_id = {$product_id}";
            
            $filter_result = mysqli_query($DB, $SQL);

            $flower_filters = array();
            $price_filter = 0;

            while ($row = mysqli_fetch_assoc($filter_result)) {
                if ($row['filter_type'] === 'flower') {
                    $flower_filters[] = (int)$row['filter_id'];
                } elseif ($row['filter_type'] === 'price') {
                    $price_filter = (int)$row['filter_id'];
                }
            }

            $template = Get_Template('edit_byket.tpl');

            $marker = array(
                '{ADMINMENU}', 
                '{PRODUCT_ID}',
                '{PRODUCT_NAME}',
                '{PRODUCT_IMAGE}',
                '{PRODUCT_PRICE}',
                '{PRODUCT_COMPOSITION}',
                '{FLOWER_TYPE}', 
                '{COST_TYPE}',
                '{VISIBILITY_CHECKED}',
                '{PRODUCT_STATUS_OPTIONS}'
            );

            $marker_info = array(
                Admin_Menu(),
                $product['product_id'],
                htmlspecialchars($product['product_name']),
                htmlspecialchars($product['product_image']),
                htmlspecialchars($product['product_price']),
                htmlspecialchars($product_composition),
                Edit_Byket_Flower_Type($flower_filters),
                Edit_Byket_Cost_Type($price_filter),  
                $product['visible'] ? 'checked' : '',
                Edit_Byket_Status($product['product_status'])
            );

            $template = str_replace($marker, $marker_info, $template);
            break;


        
        //ФИЛЬТРЫ
        //список фильтров
        case '/filters/':
            $template = Get_Template('spisok_filtrov.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Filters());
            break;

        //добавить фильтр
        case '/add-filter/':
            $template = Get_Template('add_filter.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Add_Filter());
            break; 

        //изменить фильтр    
        case '/filters/edit-filter/':
            $template = Get_Template('edit_filter.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Edit_Filter());
            break;

        //МАСТЕР-КЛАССЫ
        //список мастер-классов
        case '/masterclasses/':
            $template = Get_Template('spisok_masterclassov.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Masterclasses());
            break;

        //добавить мастер-класс
        case '/add-masterclass/':
            $template = Get_Template('add_masterclass.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Add_Masterclass());
            break; 

        //изменить мастер-класс
        case '/masterclasses/edit-masterclass/':
            $template = Get_Template('edit_masterclass.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Edit_Masterclass());
            break;

        //ПОДАРКИ
        //список подарков
        case '/gifts/':
            $template = Get_Template('spisok_podarkov.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Podarki());
            break;

        //добавить подарок
        case '/add-gift/':
            $template = Get_Template('add_podarok.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Add_Podarok());
            break; 

        //изменить подарок
        case '/gifts/edit-gift/':
            $template = Get_Template('edit_podarok.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Edit_Podarok());
            break;

        //ОТЗЫВЫ
        //список отзывов
        case '/reviews/':
            $template = Get_Template('spisok_otzivov.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Otzivi());
            break;

        //добавить отзыв
        case '/add-review/':
            $template = Get_Template('add_otziv.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Add_Otziv());
            break; 

        //изменить отзыв
        case '/reviews/edit-review/':
            $template = Get_Template('edit_otziv.tpl');

            $marker = array('{ADMINMENU}', '{POINT}');
    
            $marker_info = array(Admin_Menu(), Point_Edit_Otziv());
            break;

    }

    $page = str_replace ($marker, $marker_info, $template);
    $page = str_replace('{SITE}', SITE, $page);
    $page = str_replace('{ADMIN}', ADMIN, $page);

    echo $page;

?>


