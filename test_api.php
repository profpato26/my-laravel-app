<?php
$apiKey = '5b9b4d50c2156bf5bff68d3e482852b8';
$apiUrl = 'https://smmwiz.com/api/v2';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl . '?key=' . $apiKey . '&action=services');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$services = json_decode($response, true);

$searches = [
    'YouTube Views' => false,
    'Facebook Page Likes' => false,
    'Telegram Members' => false,
    'Discord' => false,
    'LinkedIn' => false,
];

echo "Final Service IDs:\n";
echo "==================\n\n";

foreach ($services as $svc) {
    foreach ($searches as $key => $found) {
        if (!$found && stripos($svc['name'], $key) !== false && $svc['rate'] < 3) {
            echo $svc['service'] . " = " . $svc['name'] . " (\$" . $svc['rate'] . ")\n";
            $searches[$key] = true;
        }
    }
}