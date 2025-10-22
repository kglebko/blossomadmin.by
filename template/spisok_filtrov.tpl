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
        <p class="h1">Список фильтров</p>

        <table class="product-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Фильтр</th>
                <th>Тип фильтра</th>
                <th>Значение</th>
                <th>Позиция</th>
                <th>Видимость</th>
                <th>Действия</th>
              </tr>
            </thead>
            <tbody>
              {POINT}
            </tbody>
          </table>
      </div>
</body>
<script src="{ADMIN}/JS/admin.js"></script>
</html>