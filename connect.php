<?php
$DB = mysqli_connect('localhost', 'root','', 'blossomhavenby') or die('no connect MYSQL');
//параметры: сервер, логин/пользователь, пароль, к какой базе данных соединяемся

mysqli_query($DB, "SET NAMES 'utf8'");
mysqli_query($DB, "SET CHARACTER SET 'utf8'");
mysqli_query($DB, "SET SESSION collation_connection = 'utf8_general_ci'");
mysqli_query($DB, 'SET NAMES utf8 COLLATE utf8_general_ci');

?>