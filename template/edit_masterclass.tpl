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
        <p class="h1">Редактировать мастер-класс</p>

        <form class="form" action="update_masterclass.php" method="POST" enctype="multipart/form-data">
            {POINT}
        </form>
    </div>

</body>
<script src="{ADMIN}/JS/admin.js"></script>
</html>