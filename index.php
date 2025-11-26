<?php
echo "PHP está funcionando correctamente";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inicio - Mini Tienda</title>
    <style>
        body{
            font-family: Arial;
            padding: 20px;
        }
        .btn{
            display: inline-block;
            padding: 12px 25px;
            margin: 10px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 16px;
        }
        .btn:hover{
            background: #0056b3;
        }
        .btn-danger{
            background: #dc3545;
        }
        .btn-danger:hover{
            background: #a71d2a;
        }
        .btn-warning{
            background: #ffc107;
            color: black;
        }
        .btn-warning:hover{
            background: #d39e00;
        }
    </style>
</head>
<body>

<h1>Bienvenido a la Mini Tienda PHP</h1>

<p>Selecciona una acción:</p>

<a class="btn" href="list.php">📦 Ver lista de productos</a><br>

<a class="btn" href="create.php">➕ Agregar nuevo producto</a><br>

<a class="btn-warning btn" href="edit.php?id=1">✏️ Editar (ejemplo id=1)</a><br>

<a class="btn-danger btn" href="delete.php?id=1">🗑️ Eliminar (ejemplo id=1)</a><br>

<a class="btn" target="_blank" href="http://localhost/phpmyadmin/">🛠 phpMyAdmin</a><br>

<a class="btn" href="index.php">🏠 Volver al inicio</a>

</body>
</html>
