<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlossomHaven</title>
    <link rel="stylesheet" href="{ADMIN}/CSS/admin.css?v=123">
</head>
<body>
    <div class="sidebar">
        {ADMINMENU}
    </div>

      <div class="main-content">
        <p class="h1">Добавить букет</p>

        <form class="form" action="/add_byket.php" method="POST" enctype="multipart/form-data">
            <div class="form-row">
                <label>Наименование</label>
                <input type="text" name="name" placeholder="Название букета" required>
            </div>
        
            <div class="form-row">
                <label>Фото</label>
                <div class="file-upload">
                    <label class="custom-file-upload">
                        <input type="file" name="photo" accept="image/*">
                        Выберите файл
                    </label>
                    <span class="file-name">Файл не выбран</span>
                </div>
            </div>            
        
            <div class="form-row">
                <label>Стоимость</label>
                <input type="number" name="product_price" placeholder="Стоимость" required>
            </div>
        
            <div class="form-row">
                <label>Состав букета</label>
                <textarea name="composition" placeholder="Состав букета (через запятую)" oninput="autoResize(this)" rows="1"></textarea>
            </div>

        
            <div class="form-row">
                <label>Вид цветов</label>
                <div class="checkbox-group">
                    {FLOWER_TYPE}
                </div>
            </div>
            
            <div class="form-row">
                <label for="price_range">Фильтр стоимости</label>
                <select name="price_filter" class="form-select">
                    <option value="">Выберите стоимость</option>
                    {COST_TYPE}
                </select>
            </div>
            
            <div class="form-row">
                <label for="product_status">Статус продукта</label>
                <select name="product_status" id="product_status" class="form-select">
                    <option value="">Выберите статус</option>
                    <option value="1">Каталог</option>
                    <option value="3">Каталог и Мини-каталог</option>
                    <option value="4">Каталог и Популярные цветы</option>
                    <option value="2">Каталог, Популярные цветы, Мини-каталог</option>
                </select>
            </div>
            
        
            <div class="form-row">
                <label>Видимость</label>
                <input type="checkbox" name="visibility" value="1">
            </div>
        
            <div class="form-row flexcent">
                <button type="submit" class="btn">Добавить</button>
            </div>
        </form>
    </div>
</body>
<script src="{ADMIN}/JS/admin.js"></script>
</html>