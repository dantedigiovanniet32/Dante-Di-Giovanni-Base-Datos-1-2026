<?php
// Archivo: conexion.php
// Función general: crear la conexión a la base de datos MySQL para que el resto del proyecto pueda hacer consultas.
// Este archivo se incluye al inicio (por ejemplo desde index.php) y deja disponible la variable $conexion.

// Crea un objeto de conexión mysqli.
// Parámetros: servidor, usuario, contraseña, nombre de la base de datos.
// "localhost": el servidor MySQL está en la misma computadora.
// "root": usuario de MySQL (por defecto en XAMPP).
// "": contraseña vacía (configuración común en XAMPP).
// "estudiar": nombre de la base de datos que usa este proyecto.
$conexion = new mysqli("localhost", "root", "", "estudiar");

// Configura el juego de caracteres de la conexión a UTF-8.
// Esto evita problemas con tildes, ñ y otros caracteres especiales.
$conexion->set_charset("utf8mb4");
