<?php
header('Content-Type: application/json; charset=utf-8');

// ------------------------------
// Proxy CoinGecko - Top 10
// ------------------------------

// Orden permitido (evitamos valores no válidos)
$order = $_GET['order'] ?? 'market_cap_desc';
$allowedOrders = ['market_cap_desc', 'volume_desc'];

if (!in_array($order, $allowedOrders, true)) {
    $order = 'market_cap_desc';
}

// URL de CoinGecko (Top 10 en EUR)
$url = "https://api.coingecko.com/api/v3/coins/markets"
     . "?vs_currency=eur"
     . "&order=" . urlencode($order)
     . "&per_page=10&page=1"
     . "&sparkline=false"
     . "&price_change_percentage=24h";

// Llamada servidor → CoinGecko mediante cURL
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_USERAGENT => 'DetCoin-DAW/1.0'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Control de errores
if ($response === false || $httpCode !== 200) {
    http_response_code(502);
    echo json_encode([
        'ok' => false,
        'error' => 'No se pudieron obtener los datos de CoinGecko',
        'http_code' => $httpCode
    ]);
    exit;
}

// Devolvemos directamente el JSON de CoinGecko
echo $response;
